<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\KategoriGangguan;
use App\Models\Ticket;
use App\Services\MLPredictionService;
use App\Services\MLRetrainingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TiketController extends Controller
{
    protected MLPredictionService $mlService;
    protected MLRetrainingService $retrainService;

    public function __construct(
        MLPredictionService $mlService,
        MLRetrainingService $retrainService
    ) {
        $this->mlService = $mlService;
        $this->retrainService = $retrainService;
    }

    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.tiket.index', compact('tickets'));
    }

    public function create()
    {
        $kategoriGangguan = KategoriGangguan::all();
        return view('user.tiket.create', compact('kategoriGangguan'));
    }
    /**
     * Logika Auto-Assign Teknisi berdasarkan Prioritas
     */
    private function autoAssignTeknisi(Ticket $ticket)
    {
        // 1. Tentukan target level berdasarkan prioritas ML
        $targetLevels = [];
        if ($ticket->prioritas === 'Tinggi' || $ticket->prioritas === 'Urgent') {
            $targetLevels = ['Senior', 'Expert'];
        } elseif ($ticket->prioritas === 'Sedang') {
            $targetLevels = ['Middle', 'Senior'];
        } else {
            // Prioritas Rendah atau null
            $targetLevels = ['Junior', 'Middle'];
        }

        // 2. Cari teknisi yang Tersedia, levelnya cocok, dan beban kerjanya paling sedikit
        $teknisi = \App\Models\maintenance_profiles::where('status_ketersediaan', 'Tersedia')
            ->whereIn('level_pengalaman', $targetLevels)
            ->orderBy('tiket_aktif_saat_ini', 'asc') // Cari yang kerjaannya paling sedikit
            ->first();

        // 3. Jika ada teknisi yang cocok, tugaskan!
        if ($teknisi) {
            $ticket->update([
                'maintenance_id' => $teknisi->user_id,
                'waktu_ditugaskan' => now(),
            ]);

            // Tambah beban kerja si teknisi
            $teknisi->increment('tiket_aktif_saat_ini');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_gangguan_id' => 'required|exists:kategori_gangguans,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        try {
            // Predict via ML
            $prediction = $this->mlService->predictPriority($validated, Auth::user());

            // Cek jika status ML sukses
            if (isset($prediction['success']) && $prediction['success'] === true) {

                // ML sukses → buat dengan hasil ML lengkap
                $ticket = Ticket::create([
                    'user_id' => Auth::id(),
                    'kategori_gangguan_id' => $validated['kategori_gangguan_id'],
                    'kategori_gangguan_nama' => $prediction['kategori_gangguan_nama'],
                    'kategori_pelanggan_nama' => $prediction['kategori_pelanggan_nama'],
                    'judul' => $validated['judul'],
                    'deskripsi' => $validated['deskripsi'],
                    'prioritas' => $prediction['prioritas'],
                    'ml_confidence' => $prediction['confidence'],
                    'ml_predicted_at' => $prediction['ml_predicted_at'],
                    'ml_features' => $prediction['ml_features'] ?? null,
                    'status' => 'Menunggu',
                ]);

                $this->autoAssignTeknisi($ticket);

                $message = "Tiket berhasil dibuat dengan prioritas: {$prediction['prioritas']} ";
                $message .= "(Confidence: " . round($prediction['confidence'] * 100, 1) . "%)";

                return redirect()->route('tiket.index')->with('success', $message);
            }

            // JIKA ML GAGAL (termasuk jika server ML down/offline)
            // Kembalikan user ke halaman form dengan pesan error dan input sebelumnya
            return back()
                ->withInput()
                ->with('error', 'Maaf, layanan prediksi gangguan sedang tidak aktif. Tidak dapat membuat tiket saat ini, silakan coba lagi nanti.');
        } catch (\Exception $e) {
            Log::error('Terjadi error tak terduga di TiketController', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);

            // Jika ada exception/error level sistem
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba beberapa saat lagi.');
        }
    }


    public function show($id)
    {
        $ticket = Ticket::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('kategoriGangguan')
            ->firstOrFail();

        return view('user.tiket.show', compact('ticket'));
    }

    public function edit($id)
    {
        $ticket = Ticket::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategoriGangguan = KategoriGangguan::all();

        return view('user.tiket.edit', compact('ticket', 'kategoriGangguan'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'kategori_gangguan_id' => 'required|exists:kategori_gangguans,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        // Update ticket basic info
        $ticket->update([
            'kategori_gangguan_id' => $request->kategori_gangguan_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        // ✨ Optional: Re-predict jika data berubah signifikan
        // (Uncomment jika mau auto re-predict saat edit)
        /*
        try {
            $prediction = $this->mlService->predictPriority([
                'kategori_gangguan_id' => $request->kategori_gangguan_id,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
            ], Auth::user());

            $ticket->update([
                'prioritas' => $prediction['prioritas'],
                'ml_confidence' => $prediction['confidence'],
                'ml_predicted_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Ignore ML error on update
        }
        */

        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ticket = Ticket::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $ticket->delete();
        return redirect()->route('tiket.index')->with('success', 'Tiket berhasil dihapus.');
    }
}
