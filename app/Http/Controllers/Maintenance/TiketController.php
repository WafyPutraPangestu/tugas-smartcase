<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TiketController extends Controller
{
    public function index()
    {
        // Hanya tampilkan tiket yang di-assign ke teknisi ini
        $tickets = Ticket::where('maintenance_id', Auth::id())
            ->latest()
            ->get();

        return view('maintenance.tiket.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = Ticket::where('id', $id)
            ->where('maintenance_id', Auth::id())
            ->with(['user', 'kategoriGangguan'])
            ->firstOrFail();

        return view('maintenance.tiket.show', compact('ticket'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Diproses,Selesai'
        ]);

        $ticket = Ticket::where('id', $id)
            ->where('maintenance_id', Auth::id())
            ->firstOrFail();

        // Jika status diubah menjadi Selesai
        if ($request->status === 'Selesai' && $ticket->status !== 'Selesai') {
            $ticket->update([
                'status' => 'Selesai',
                'waktu_selesai' => now()
            ]);

            // Kurangi beban kerja teknisi (tiket_aktif_saat_ini - 1)
            $profile = Auth::user()->maintenanceProfile;
            if ($profile && $profile->tiket_aktif_saat_ini > 0) {
                $profile->decrement('tiket_aktif_saat_ini');
            }

            return back()->with('success', 'Tiket berhasil diselesaikan!');
        }

        // Jika status diubah menjadi Diproses
        if ($request->status === 'Diproses') {
            $ticket->update(['status' => 'Diproses']);
            return back()->with('success', 'Status tiket diubah menjadi Diproses.');
        }

        return back();
    }
}
