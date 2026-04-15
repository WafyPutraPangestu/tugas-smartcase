<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->maintenanceProfile;

        return view('maintenance.profile.index', compact('user', 'profile'));
    }

    public function updateKetersediaan(Request $request)
    {
        $request->validate([
            'status_ketersediaan' => 'required|in:Tersedia,Sibuk,Cuti'
        ]);

        $profile = Auth::user()->maintenanceProfile;

        if ($profile) {
            $profile->update([
                'status_ketersediaan' => $request->status_ketersediaan
            ]);

            return back()->with('success', 'Status ketersediaan berhasil diperbarui.');
        }

        return back()->with('error', 'Profil tidak ditemukan.');
    }
}
