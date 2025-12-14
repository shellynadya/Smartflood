<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\LokasiSensor;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            $totalLaporan = Laporan::count();
            $totalLokasi = LokasiSensor::count();
            $laporanTerbaru = Laporan::with(['user', 'lokasiSensor'])->latest()->take(5)->get();
            $laporanRisikoTinggi = Laporan::where('status_risiko', 'Tinggi')->count();
            
            return view('dashboard.admin', compact('totalLaporan', 'totalLokasi', 'laporanTerbaru', 'laporanRisikoTinggi'));
        } else {
            $totalLaporan = Laporan::where('user_id', $user->id)->count();
            $laporanSaya = Laporan::where('user_id', $user->id)->with('lokasiSensor')->latest()->take(5)->get();
            
            return view('dashboard.user', compact('totalLaporan', 'laporanSaya'));
        }
    }
}
