<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Antrian;

class DashboardController extends Controller
{
    public function index()
    {
        $tanggalHariIni = now()->toDateString();

        $antreanHariIni = Antrian::with('poli')
            ->where('user_id', auth()->id())
            ->whereDate('tanggal_antrean', $tanggalHariIni)
            ->latest()
            ->get();

        $totalAntrean = Antrian::where('user_id', auth()->id())
            ->count();

        $antreanMenunggu = $antreanHariIni
            ->where('status', 'menunggu')
            ->count();

        $antreanSelesai = $antreanHariIni
            ->where('status', 'selesai')
            ->count();

        return view('pasien.dashboard', compact(
            'antreanHariIni',
            'totalAntrean',
            'antreanMenunggu',
            'antreanSelesai'
        ));
    }
}
