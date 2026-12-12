
@extends('layouts.admin')

@section('title', 'Data Antrean')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Data Antrean
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Pantau seluruh antrean pasien dari semua Poli.
    </p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-3">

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
        <p class="text-sm text-gray-500">Sedang Dilayani</p>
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

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <p class="text-sm text-gray-500">Dilewati</p>
        <h2 class="mt-2 text-3xl font-bold text-red-600">
            {{ $antreanDilewati }}
        </h2>
    </div>

</div>

<!-- Filter -->
<div class="p-5 mb-6 bg-white border border-gray-200 rounded-xl">

    <h3 class="mb-4 font-semibold text-gray-800">
        Filter Data Antrean
    </h3>

    <form method="GET"
          action="{{ route('admin.antrian.index') }}"
          class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

        <!-- Pencarian -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">
                Cari Pasien
            </label>

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Nama atau email pasien"
                class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Tanggal -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">
                Tanggal Antrean
            </label>

            <input
                type="date"
                name="tanggal"
                value="{{ request('tanggal') }}"
                class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Poli -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">
                Poli
            </label>

            <select
                name="poli_id"
                class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">

                <option value="">Semua Poli</option>

                @foreach($polis as $poli)
                    <option
                        value="{{ $poli->id }}"
                        {{ request('poli_id') == $poli->id ? 'selected' : '' }}>
                        {{ $poli->nama_poli }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Status -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-700">
                Status Antrean
            </label>

            <select
                name="status"
                class="w-full text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">

                <option value="">Semua Status</option>

                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="dipanggil" {{ request('status') == 'dipanggil' ? 'selected' : '' }}>
                    Dipanggil
                </option>

                <option value="dilayani" {{ request('status') == 'dilayani' ? 'selected' : '' }}>
                    Dilayani
                </option>

                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="dilewati" {{ request('status') == 'dilewati' ? 'selected' : '' }}>
                    Dilewati
                </option>

            </select>
        </div>

        <div class="flex flex-wrap gap-2 md:col-span-2 xl:col-span-4">

            <button type="submit"
                class="px-5 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                Terapkan Filter
            </button>

            <a href="{{ route('admin.antrian.index') }}"
                class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                Reset
            </a>

        </div>

    </form>
</div>

<!-- Tabel Antrean -->
<div class="overflow-hidden bg-white border border-gray-200 rounded-xl">

    <div class="p-5 border-b border-gray-200">
        <h3 class="font-semibold text-gray-800">
            Seluruh Data Antrean
        </h3>

        <p class="mt-1 text-sm text-gray-500">
            Menampilkan {{ $antrians->firstItem() ?? 0 }}
            - {{ $antrians->lastItem() ?? 0 }}
            dari {{ $antrians->total() }} data.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">No.</th>
                    <th class="px-6 py-3">Nomor Antrean</th>
                    <th class="px-6 py-3">Nama Pasien</th>
                    <th class="px-6 py-3">Poli</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Waktu Dipanggil</th>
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
                            <div class="font-medium text-gray-900">
                                {{ $antrian->user->name ?? 'Pasien tidak ditemukan' }}
                            </div>

                            <div class="text-xs text-gray-500">
                                {{ $antrian->user->email ?? '-' }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($antrian->tanggal_antrean)->format('d-m-Y') }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                {{ $warnaStatus[$antrian->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($antrian->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $antrian->waktu_dipanggil
                                ? \Carbon\Carbon::parse($antrian->waktu_dipanggil)->format('H:i')
                                : '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                            Belum ada data antrean yang ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="p-5">
        {{ $antrians->links() }}
    </div>

</div>

@endsection
