<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Poli;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter
        $request->validate([
            'tanggal' => ['nullable', 'date'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'status' => [
                'nullable',
                'in:menunggu,dipanggil,dilayani,selesai,dilewati',
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        // Query seluruh antrean
        $query = Antrian::with(['user', 'poli']);

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate(
                'tanggal_antrean',
                $request->tanggal
            );
        }

        // Filter Poli
        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nama atau email pasien
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Ringkasan berdasarkan filter yang digunakan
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

        $antreanDilewati = (clone $query)
            ->where('status', 'dilewati')
            ->count();

        // Daftar antrean
        $antrians = $query
            ->orderByDesc('tanggal_antrean')
            ->orderBy('nomor_antrean')
            ->paginate(10)
            ->withQueryString();

        // Data Poli untuk dropdown filter
        $polis = Poli::orderBy('nama_poli')->get();

        return view('admin.antrian.index', compact(
            'antrians',
            'polis',
            'totalAntrean',
            'antreanMenunggu',
            'antreanDipanggil',
            'antreanDilayani',
            'antreanSelesai',
            'antreanDilewati'
        ));
    }
}
