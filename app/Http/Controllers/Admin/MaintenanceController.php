<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\maintenance_profiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function index()
    {
        // Ambil semua user yang role-nya maintenance beserta profilnya
        $teknisi = User::where('role', 'maintenance')
            ->with('maintenanceProfile')
            ->latest()
            ->get();

        return view('admin.maintenance.index', compact('teknisi'));
    }

    public function create()
    {
        return view('admin.maintenance.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'level_pengalaman' => 'required|in:Junior,Middle,Senior,Expert',
            'tanggal_bergabung' => 'required|date',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Buat akun User
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'maintenance',
                ]);

                // 2. Buat profil Maintenance
                maintenance_profiles::create([
                    'user_id' => $user->id,
                    'level_pengalaman' => $request->level_pengalaman,
                    'status_ketersediaan' => 'Tersedia', // Default saat baru dibuat
                    'tanggal_bergabung' => $request->tanggal_bergabung,
                    'tiket_aktif_saat_ini' => 0,
                ]);
            });

            return redirect()->route('admin.maintenance.index')->with('success', 'Teknisi baru berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan teknisi: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $teknisi = User::where('role', 'maintenance')->with('maintenanceProfile')->findOrFail($id);
        return view('admin.maintenance.edit', compact('teknisi'));
    }

    public function update(Request $request, $id)
    {
        $teknisi = User::where('role', 'maintenance')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teknisi->id,
            'level_pengalaman' => 'required|in:Junior,Middle,Senior,Expert',
        ]);

        try {
            DB::transaction(function () use ($request, $teknisi) {
                // Update User
                $teknisi->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);

                // Jika password diisi, update password
                if ($request->filled('password')) {
                    $teknisi->update(['password' => Hash::make($request->password)]);
                }

                // Update Profile
                if ($teknisi->maintenanceProfile) {
                    $teknisi->maintenanceProfile->update([
                        'level_pengalaman' => $request->level_pengalaman,
                    ]);
                }
            });

            return redirect()->route('admin.maintenance.index')->with('success', 'Data teknisi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui teknisi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $teknisi = User::where('role', 'maintenance')->findOrFail($id);

        // Karena di migration kita pakai onDelete('cascade'), 
        // menghapus user otomatis akan menghapus maintenance_profiles-nya
        $teknisi->delete();

        return redirect()->route('admin.maintenance.index')->with('success', 'Teknisi berhasil dihapus.');
    }
}
