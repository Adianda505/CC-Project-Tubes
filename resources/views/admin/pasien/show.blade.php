
@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('content')

<div class="mb-6">
    <a href="{{ route('admin.pasien.index') }}"
       class="text-sm font-medium text-blue-700 hover:underline">
        &larr; Kembali ke Data Pasien
    </a>

    <h1 class="mt-3 text-2xl font-bold text-gray-800">
        Detail Pasien
    </h1>
</div>

<!-- Informasi Pasien -->
<div class="p-6 mb-6 bg-white border border-gray-200 rounded-xl">

    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">

        <div class="flex items-center justify-center w-16 h-16 text-2xl font-bold text-blue-700 bg-blue-100 rounded-full">
            {{ strtoupper(substr($pasien->name, 0, 1)) }}
        </div>

        <div>
            <h2 class="text-xl font-bold text-gray-800">
                {{ $pasien->name }}
            </h2>

            <p class="text-sm text-gray-500">
                {{ $pasien->email }}
            </p>

            <span class="inline-block px-3 py-1 mt-2 text-xs font-medium text-green-700 bg-green-100 rounded-full">
                Pasien Terdaftar
            </span>
        </div>

    </div>

    <div class="grid grid-cols-1 gap-5 pt-5 mt-6 border-t border-gray-200 sm:grid-cols-2">

        <div>
            <p class="text-sm text-gray-500">Tanggal Registrasi</p>
            <p class="mt-1 font-medium text-gray-800">
                {{ $pasien->created_at?->format('d F Y') ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Total Antrean</p>
            <p class="mt-1 font-medium text-gray-800">
                {{ $totalAntrean }} antrean
            </p>
        </div>

    </div>

</div>

<!-- Riwayat Antrean -->
<div class="overflow-hidden bg-white border border-gray-200 rounded-xl">

    <div class="p-5 border-b border-gray-200">
        <h3 class="font-semibold text-gray-800">
            Riwayat Antrean Pasien
        </h3>

        <p class="mt-1 text-sm text-gray-500">
            Seluruh riwayat pengambilan antrean pasien.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">No.</th>
                    <th class="px-6 py-3">Nomor Antrean</th>
                    <th class="px-6 py-3">Poli</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($antrians as $index => $antrian)

                    @php
                        $warnaStatus = [
                            'menunggu' => 'bg-yellow-100 text-yellow-800',
                            'dipanggil' => 'bg-blue-100 text-blue-800',
                            'dilayani' => 'bg-purple-100 text-purple-800',
                            'selesai' => 'bg-green-100 text-green-800',
                            'dilewati' => 'bg-red-100 text-red-800',
                        ];
                    @endphp

                    <tr class="border-b hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ $antrians->firstItem() + $index }}
                        </td>

                        <td class="px-6 py-4 font-bold text-blue-700">
                            {{ $antrian->nomor_antrean }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($antrian->tanggal_antrean)->format('d-m-Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                {{ $warnaStatus[$antrian->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($antrian->status) }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            Pasien belum memiliki riwayat antrean.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="p-5">
        {{ $antrians->links() }}
    </div>

</div>

@endsection
