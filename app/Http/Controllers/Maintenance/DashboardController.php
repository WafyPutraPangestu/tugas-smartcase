<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil profil maintenance
        $profile = Auth::user()->maintenanceProfile;

        // Hitung statistik tiket
        $tiketBaru = Ticket::where('maintenance_id', $userId)->where('status', 'Menunggu')->count();
        $tiketDiproses = Ticket::where('maintenance_id', $userId)->where('status', 'Diproses')->count();
        $tiketSelesai = Ticket::where('maintenance_id', $userId)->where('status', 'Selesai')->count();

        return view('maintenance.dashboard', compact('profile', 'tiketBaru', 'tiketDiproses', 'tiketSelesai'));
    }
}
