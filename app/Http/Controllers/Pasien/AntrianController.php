<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\AntrianCounter;
use App\Models\Poli;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    /**
     * Menampilkan daftar poli yang dapat dipilih pasien.
     */
    public function index()
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('nama_poli')
            ->get();

        $tanggalHariIni = now()->toDateString();

        $antreanAktif = Antrian::where('user_id', auth()->id())
            ->whereDate('tanggal_antrean', $tanggalHariIni)
            ->whereIn('status', [
                'menunggu',
                'dipanggil',
                'dilayani',
            ])
            ->with('poli')
            ->get();

        $poliSudahDiambil = $antreanAktif
            ->pluck('poli_id')
            ->toArray();

        return view('pasien.antrian.index', compact(
            'polis',
            'antreanAktif',
            'poliSudahDiambil'
        ));
    }

    /**
     * Proses pengambilan nomor antrean.
     */
    public function store(Poli $poli)
    {
        abort_unless($poli->is_active, 404);

        $tanggalHariIni = now()->toDateString();

        $hasil = DB::transaction(function () use (
            $poli,
            $tanggalHariIni
        ) {
            /*
             * Buat counter jika belum tersedia.
             * Unique index poli_id + tanggal mencegah
             * terbentuknya counter ganda.
             */
            DB::table('counter_antrians')->insertOrIgnore([
                'poli_id' => $poli->id,
                'tanggal' => $tanggalHariIni,
                'nomor_terakhir' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /*
             * Kunci baris counter selama transaksi.
             * Ini mencegah nomor yang sama diberikan
             * kepada dua pasien secara bersamaan.
             */
            $counter = AntrianCounter::where('poli_id', $poli->id)
                ->whereDate('tanggal', $tanggalHariIni)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Periksa apakah pasien sudah mempunyai
             * antrean aktif pada poli dan tanggal ini.
             */
            $antreanLama = Antrian::where('user_id', auth()->id())
                ->where('poli_id', $poli->id)
                ->whereDate('tanggal_antrean', $tanggalHariIni)
                ->whereIn('status', [
                    'menunggu',
                    'dipanggil',
                    'dilayani',
                ])
                ->first();

            if ($antreanLama) {
                return [
                    'duplicate' => $antreanLama,
                    'antrian' => null,
                ];
            }

            /*
             * Tambahkan nomor antrean.
             */
            $nomorBaru = $counter->nomor_terakhir + 1;

            $counter->update([
                'nomor_terakhir' => $nomorBaru,
            ]);

            /*
             * Simpan antrean pasien.
             */
            $antrian = Antrian::create([
                'user_id' => auth()->id(),
                'poli_id' => $poli->id,
                'tanggal_antrean' => $tanggalHariIni,
                'nomor_antrean' => $nomorBaru,
                'status' => 'menunggu',
            ]);

            return [
                'duplicate' => null,
                'antrian' => $antrian,
            ];
        }, 5);

        if ($hasil['duplicate']) {
            return redirect()
                ->route('pasien.antrian.show', $hasil['duplicate']->id)
                ->with('warning', 'Anda sudah memiliki antrean aktif pada poli ini.');
        }

        return redirect()
            ->route('pasien.antrian.show', $hasil['antrian']->id)
            ->with('success', 'Nomor antrean berhasil diambil.');
    }

    /**
     * Menampilkan detail nomor antrean.
     */
    public function show(Antrian $antrian)
    {
        abort_unless($antrian->user_id === auth()->id(), 403);

        $antrian->load('poli');

        $posisi = null;

        if ($antrian->status === 'menunggu') {
            $posisi = Antrian::where('poli_id', $antrian->poli_id)
                ->whereDate('tanggal_antrean', $antrian->tanggal_antrean)
                ->where('status', 'menunggu')
                ->where('nomor_antrean', '<', $antrian->nomor_antrean)
                ->count() + 1;
        }

        return view('pasien.antrian.show', compact(
            'antrian',
            'posisi'
        ));
    }

    /**
     * Menampilkan riwayat antrean pasien.
     */
    public function riwayat()
    {
        $antrians = Antrian::with('poli')
            ->where('user_id', auth()->id())
            ->orderByDesc('tanggal_antrean')
            ->orderByDesc('nomor_antrean')
            ->paginate(10);

        return view('pasien.antrian.riwayat', compact('antrians'));
    }
}
