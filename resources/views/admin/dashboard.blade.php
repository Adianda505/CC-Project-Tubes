@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">
        Selamat Datang, {{ auth()->user()->name }}
    </h2>
    <p class="mt-1 text-sm text-gray-500">
        Berikut ringkasan aktivitas rumah sakit hari ini.
    </p>
</div>

{{-- STATISTIK UTAMA --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

    @php
        $cards = [
            [
                'label' => 'Total Pasien',
                'value' => $totalPasien,
                'icon' => '👥',
                'color' => 'blue',
            ],
            [
                'label' => 'Total Dokter',
                'value' => $totalDokter,
                'icon' => '🩺',
                'color' => 'green',
            ],
            [
                'label' => 'Poli Aktif',
                'value' => $totalPoli,
                'icon' => '🏥',
                'color' => 'purple',
            ],
            [
                'label' => 'Total Petugas',
                'value' => $totalPetugas,
                'icon' => '🧑‍💼',
                'color' => 'orange',
            ],
        ];
    @endphp

    @foreach($cards as $card)
        <div class="p-5 bg-white border border-gray-200 rounded-xl shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        {{ $card['label'] }}
                    </p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ number_format($card['value']) }}
                    </h3>
                </div>

                <div class="flex items-center justify-center w-12 h-12
                    rounded-xl bg-{{ $card['color'] }}-100 text-2xl">
                    {{ $card['icon'] }}
                </div>
            </div>
        </div>
    @endforeach

</div>

{{-- STATISTIK ANTREAN --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

    <div class="p-5 bg-blue-600 rounded-xl text-white shadow-sm">
        <p class="text-sm text-blue-100">Antrean Hari Ini</p>
        <h3 class="text-3xl font-bold mt-2">
            {{ $totalAntrianHariIni }}
        </h3>
    </div>

    <div class="p-5 bg-yellow-500 rounded-xl text-white shadow-sm">
        <p class="text-sm text-yellow-100">Antrean Menunggu</p>
        <h3 class="text-3xl font-bold mt-2">
            {{ $antrianMenunggu }}
        </h3>
    </div>

    <div class="p-5 bg-green-600 rounded-xl text-white shadow-sm">
        <p class="text-sm text-green-100">Antrean Dipanggil</p>
        <h3 class="text-3xl font-bold mt-2">
            {{ $antrianDipanggil }}
        </h3>
    </div>

</div>

{{-- GRAFIK DAN INFORMASI --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

    <div class="xl:col-span-2 bg-white border border-gray-200
        rounded-xl shadow-sm p-5">

        <div class="mb-5">
            <h3 class="text-lg font-semibold text-gray-900">
                Statistik Antrean
            </h3>
            <p class="text-sm text-gray-500">
                Jumlah antrean selama tujuh hari terakhir.
            </p>
        </div>

        <div class="relative h-72">
            <canvas id="queueChart"></canvas>
        </div>

    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">

        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            Informasi Sistem
        </h3>

        <div class="space-y-4">

            <div class="flex justify-between border-b pb-3">
                <span class="text-sm text-gray-500">Tanggal</span>
                <span class="text-sm font-semibold text-gray-800">
                    {{ now()->translatedFormat('d F Y') }}
                </span>
            </div>

            <div class="flex justify-between border-b pb-3">
                <span class="text-sm text-gray-500">Poli Aktif</span>
                <span class="text-sm font-semibold text-gray-800">
                    {{ $totalPoli }}
                </span>
            </div>

            <div class="flex justify-between border-b pb-3">
                <span class="text-sm text-gray-500">Total Antrean</span>
                <span class="text-sm font-semibold text-gray-800">
                    {{ $totalAntrianHariIni }}
                </span>
            </div>

            <div class="pt-2">
                <span class="inline-flex items-center px-3 py-1
                    text-xs font-medium text-green-700 bg-green-100 rounded-full">
                    Sistem Aktif
                </span>
            </div>

        </div>

    </div>

</div>

{{-- TABEL ANTREAN TERBARU --}}
<div class="bg-white border border-gray-200 rounded-xl shadow-sm">

    <div class="flex items-center justify-between p-5 border-b">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">
                Antrean Terbaru
            </h3>
            <p class="text-sm text-gray-500">
                Daftar antrean pasien hari ini.
            </p>
        </div>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-4">Pasien</th>
                    <th class="px-6 py-4">Poli</th>
                    <th class="px-6 py-4">Nomor Antrean</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Tanggal</th>
                </tr>
            </thead>

            <tbody>

                @forelse($antrianTerbaru as $antrian)
                    <tr class="bg-white border-b hover:bg-gray-50">

                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $antrian->user->name ?? 'Pasien tidak ditemukan' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-blue-700">
                            {{ $antrian->nomor_antrean }}
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $statusClass = match($antrian->status) {
                                    'menunggu' => 'bg-yellow-100 text-yellow-800',
                                    'dipanggil' => 'bg-blue-100 text-blue-800',
                                    'dilayani' => 'bg-purple-100 text-purple-800',
                                    'selesai' => 'bg-green-100 text-green-800',
                                    'dilewati' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp

                            <span class="px-3 py-1 text-xs font-medium
                                rounded-full {{ $statusClass }}">
                                {{ ucfirst($antrian->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            {{ $antrian->tanggal_antrean }}
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5"
                            class="px-6 py-8 text-center text-gray-500">
                            Belum ada antrean hari ini.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('queueChart');

        if (!canvas || !window.Chart) return;

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: @json($labelGrafik),
                datasets: [{
                    label: 'Jumlah Antrean',
                    data: @json($nilaiGrafik),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    });
</script>
@endpush