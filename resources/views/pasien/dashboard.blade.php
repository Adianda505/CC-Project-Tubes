
@extends('layouts.pasien')

@section('title', 'Dashboard Pasien - SmartQueue')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">
        Dashboard Pasien
    </h1>
    <p class="text-gray-500 mt-1">
        Selamat datang, {{ auth()->user()->name }}. Pantau antrean rumah sakit Anda di sini.
    </p>
</div>

<!-- Welcome -->
<div class="bg-blue-700 rounded-2xl p-6 md:p-8 text-white mb-7">
    <div class="max-w-2xl">
        <p class="text-blue-100 text-sm mb-2">SMARTQUEUE RUMAH SAKIT</p>
        <h2 class="text-2xl md:text-3xl font-bold">
            Pelayanan lebih mudah, tanpa antre panjang.
        </h2>
        <p class="text-blue-100 mt-3">
            Ambil nomor antrean secara online dan pantau status pelayanan Anda.
        </p>

        <a href="{{ route('pasien.antrian.index') }}"
           class="inline-block mt-5 px-5 py-3 bg-white text-blue-700 font-semibold rounded-lg hover:bg-blue-50">
            Ambil Nomor Antrean
        </a>
    </div>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

    <div class="bg-white p-5 rounded-xl border border-gray-200">
        <p class="text-sm text-gray-500">Total Antrean</p>
        <h3 class="text-3xl font-bold text-gray-900 mt-2">
            {{ $totalAntrean }}
        </h3>
        <p class="text-xs text-gray-400 mt-2">Seluruh riwayat antrean</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-gray-200">
        <p class="text-sm text-gray-500">Menunggu Hari Ini</p>
        <h3 class="text-3xl font-bold text-yellow-600 mt-2">
            {{ $antreanMenunggu }}
        </h3>
        <p class="text-xs text-gray-400 mt-2">Antrean belum dipanggil</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-gray-200">
        <p class="text-sm text-gray-500">Selesai Hari Ini</p>
        <h3 class="text-3xl font-bold text-green-600 mt-2">
            {{ $antreanSelesai }}
        </h3>
        <p class="text-xs text-gray-400 mt-2">Pelayanan telah selesai</p>
    </div>

</div>

<!-- Antrean hari ini -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-5 border-b">
        <div>
            <h2 class="font-bold text-gray-900">Antrean Saya Hari Ini</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>

        <a href="{{ route('pasien.antrian.riwayat') }}"
           class="text-sm text-blue-700 font-medium hover:underline">
            Lihat semua riwayat →
        </a>
    </div>

    <div class="p-5">
        @forelse($antreanHariIni as $item)
            <a href="{{ route('pasien.antrian.show', $item->id) }}"
               class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 mb-3 border border-gray-200 rounded-lg hover:bg-gray-50">

                <div>
                    <p class="font-semibold text-gray-900">
                        {{ $item->poli->nama_poli }}
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $item->tanggal_antrean->format('d-m-Y') }}
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="font-bold text-xl text-blue-700">
                        {{ $item->poli->kode_poli }}-{{ str_pad($item->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                    </span>

                    <span class="px-3 py-1 text-xs rounded-full
                        {{ $item->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' :
                        ($item->status === 'selesai' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800') }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>
            </a>
        @empty
            <div class="text-center py-10">
                <div class="text-4xl mb-3">📋</div>
                <h3 class="font-semibold text-gray-800">
                    Belum Ada Antrean
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Anda belum mengambil nomor antrean hari ini.
                </p>
                <a href="{{ route('pasien.antrian.index') }}"
                   class="inline-block mt-4 px-4 py-2.5 bg-blue-700 text-white text-sm rounded-lg hover:bg-blue-800">
                    Ambil Antrean Sekarang
                </a>
            </div>
        @endforelse
    </div>
</div>

@endsection
