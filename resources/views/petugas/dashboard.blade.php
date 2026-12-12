
@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Selamat Datang, {{ auth()->user()->name }}
    </h1>
    <p class="mt-1 text-sm text-gray-500">
        Berikut ringkasan antrean pasien hari ini.
    </p>
</div>

<!-- Poli Petugas -->
<div class="p-5 mb-6 bg-white border border-gray-200 rounded-xl">
    <h3 class="mb-3 font-semibold text-gray-800">
        Poli yang Ditugaskan
    </h3>

    <div class="flex flex-wrap gap-2">
        @forelse($daftarPoli as $poli)
            <span class="px-3 py-2 text-sm font-medium text-blue-700 bg-blue-50 rounded-lg">
                {{ $poli->nama_poli }}
            </span>
        @empty
            <p class="text-sm text-red-600">
                Anda belum mendapatkan penugasan Poli.
                Silakan hubungi Admin.
            </p>
        @endforelse
    </div>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-5">

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <p class="text-sm text-gray-500">Total Antrean</p>
        <h2 class="mt-2 text-3xl font-bold text-gray-800">
            {{ $totalAntrean }}
        </h2>
    </div>

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <p class="text-sm text-gray-500">Menunggu</p>
        <h2 class="mt-2 text-3xl font-bold text-yellow-600">
            {{ $antreanMenunggu }}
        </h2>
    </div>

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <p class="text-sm text-gray-500">Dipanggil</p>
        <h2 class="mt-2 text-3xl font-bold text-blue-600">
            {{ $antreanDipanggil }}
        </h2>
    </div>

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <p class="text-sm text-gray-500">Dilayani</p>
        <h2 class="mt-2 text-3xl font-bold text-purple-600">
            {{ $antreanDilayani }}
        </h2>
    </div>

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <p class="text-sm text-gray-500">Selesai</p>
        <h2 class="mt-2 text-3xl font-bold text-green-600">
            {{ $antreanSelesai }}
        </h2>
    </div>

</div>

<!-- Antrean Terbaru -->
<div class="overflow-hidden bg-white border border-gray-200 rounded-xl">

    <div class="flex items-center justify-between p-5 border-b border-gray-200">
        <div>
            <h3 class="font-semibold text-gray-800">
                Antrean Terbaru
            </h3>
            <p class="text-sm text-gray-500">
                Daftar antrean dari Poli yang Anda tangani.
            </p>
        </div>

        <a href="{{ route('petugas.antrian.index') }}"
           class="text-sm font-medium text-blue-700 hover:underline">
            Lihat Semua
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">Nomor</th>
                    <th class="px-6 py-3">Nama Pasien</th>
                    <th class="px-6 py-3">Poli</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($antreanTerbaru as $antrian)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-bold text-blue-700">
                            {{ $antrian->nomor_antrean }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $antrian->user->name ?? 'Pasien' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ ucfirst($antrian->status) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            Belum ada antrean hari ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
