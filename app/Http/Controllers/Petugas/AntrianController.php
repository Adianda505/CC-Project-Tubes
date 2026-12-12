<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Mengambil Poli yang ditugaskan kepada petugas
        $daftarPoli = $user->polis()->get();

        $poliIds = $daftarPoli->pluck('id');

        // Antrean hari ini
        $query = Antrian::with(['user', 'poli'])
            ->whereIn('poli_id', $poliIds)
            ->whereDate('tanggal_antrean', now()->toDateString());

        // Filter Poli
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $antrians = $query
            ->orderBy('nomor_antrean', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.antrian.index', compact(
            'antrians',
            'daftarPoli'
        ));
    }
}
