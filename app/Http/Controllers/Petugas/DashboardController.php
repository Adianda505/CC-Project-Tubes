<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Antrian;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Mengambil Poli yang ditugaskan kepada petugas
        $daftarPoli = $user->polis()->get();

        $poliIds = $daftarPoli->pluck('id');

        $tanggalHariIni = now()->toDateString();

        // Query antrean berdasarkan penugasan Poli
        $query = Antrian::whereIn('poli_id', $poliIds)
            ->whereDate('tanggal_antrean', $tanggalHariIni);

        $totalAntrean = (clone $query)->count();

        $antreanMenunggu = (clone $query)
            ->where('status', 'menunggu')
            ->count();

        $antreanDipanggil = (clone $query)
            ->where('status', 'dipanggil')
            ->count();

        $antreanDilayani = (clone $query)
            ->where('status', 'dilayani')
            ->count();

        $antreanSelesai = (clone $query)
            ->where('status', 'selesai')
            ->count();

        // Mengambil lima antrean terbaru
        $antreanTerbaru = Antrian::with(['user', 'poli'])
            ->whereIn('poli_id', $poliIds)
            ->whereDate('tanggal_antrean', $tanggalHariIni)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'daftarPoli',
            'totalAntrean',
            'antreanMenunggu',
            'antreanDipanggil',
            'antreanDilayani',
            'antreanSelesai',
            'antreanTerbaru'
        ));
    }
}
