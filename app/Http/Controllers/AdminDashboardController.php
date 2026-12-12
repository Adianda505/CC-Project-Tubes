<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalPasien = User::where('role', 'pasien')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalDokter = Dokter::where('is_active', true)->count();

        $totalPoli = Poli::where('is_active', true)->count();

        $totalAntrianHariIni = Antrian::whereDate(
            'tanggal_antrean',
            today()
        )->count();

        $antrianMenunggu = Antrian::whereDate('tanggal_antrean', today())
            ->where('status', 'menunggu')
            ->count();

        $antrianDipanggil = Antrian::whereDate('tanggal_antrean', today())
            ->where('status', 'dipanggil')
            ->count();

        $antrianTerbaru = Antrian::with(['user', 'poli'])
            ->whereDate('tanggal_antrean', today())
            ->latest()
            ->take(7)
            ->get();

        // Data grafik antrean tujuh hari terakhir
        $tanggalGrafik = collect(range(6, 0))->map(
            fn ($hari) => Carbon::today()->subDays($hari)->toDateString()
        );

        $dataDatabase = Antrian::selectRaw(
            'DATE(tanggal_antrean) as tanggal, COUNT(*) as total'
        )
            ->whereBetween('tanggal_antrean', [
                Carbon::today()->subDays(6)->startOfDay(),
                Carbon::today()->endOfDay(),
            ])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $labelGrafik = $tanggalGrafik->map(
            fn ($tanggal) => Carbon::parse($tanggal)->format('d/m')
        );

        $nilaiGrafik = $tanggalGrafik->map(
            fn ($tanggal) => (int) ($dataDatabase[$tanggal] ?? 0)
        );

        return view('admin.dashboard', compact(
            'totalPasien',
            'totalPetugas',
            'totalDokter',
            'totalPoli',
            'totalAntrianHariIni',
            'antrianMenunggu',
            'antrianDipanggil',
            'antrianTerbaru',
            'labelGrafik',
            'nilaiGrafik'
        ));
    }
}
