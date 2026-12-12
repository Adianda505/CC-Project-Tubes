<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil akun dengan role pasien
        $query = User::where('role', 'pasien')
            ->withCount('antrians');

        // Pencarian nama atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Statistik pasien
        $totalPasien = User::where('role', 'pasien')->count();

        $pasienTerdaftarHariIni = User::where('role', 'pasien')
            ->whereDate('created_at', today())
            ->count();

        // Daftar pasien
        $pasiens = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pasien.index', compact(
            'pasiens',
            'totalPasien',
            'pasienTerdaftarHariIni'
        ));
    }

    public function show(User $pasien)
    {
        // Pastikan akun yang dibuka benar-benar pasien
        abort_unless($pasien->role === 'pasien', 404);

        // Riwayat antrean pasien
        $antrians = $pasien->antrians()
            ->with('poli')
            ->orderByDesc('tanggal_antrean')
            ->orderByDesc('nomor_antrean')
            ->paginate(10);

        $totalAntrean = $pasien->antrians()->count();

        return view('admin.pasien.show', compact(
            'pasien',
            'antrians',
            'totalAntrean'
        ));
    }
}
