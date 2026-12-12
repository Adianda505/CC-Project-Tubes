@extends('layouts.admin')

@section('title', 'Data Poli')
@section('page-title', 'Data Poli')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center
    sm:justify-between gap-4 mb-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-900">
            Manajemen Poli
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Kelola data poli rumah sakit.
        </p>
    </div>

    <a href="{{ route('admin.poli.create') }}"
        class="inline-flex items-center justify-center px-5 py-2.5
        text-sm font-medium text-white bg-blue-700 rounded-lg
        hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
        + Tambah Poli
    </a>

</div>

{{-- PENCARIAN --}}
<form method="GET" action="{{ route('admin.poli.index') }}"
    class="mb-5">

    <div class="flex gap-2 max-w-lg">

        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari kode atau nama poli..."
            class="bg-white border border-gray-300 text-gray-900
            text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500
            block w-full p-2.5">

        <button type="submit"
            class="px-5 py-2.5 text-sm font-medium text-white
            bg-gray-800 rounded-lg hover:bg-gray-900">
            Cari
        </button>

    </div>
</form>

{{-- TABEL --}}
<div class="relative overflow-x-auto bg-white border
    border-gray-200 rounded-xl shadow-sm">

    <table class="w-full text-sm text-left text-gray-600">

        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-4">No.</th>
                <th class="px-6 py-4">Kode Poli</th>
                <th class="px-6 py-4">Nama Poli</th>
                <th class="px-6 py-4">Dokter</th>
                <th class="px-6 py-4">Antrean</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($polis as $index => $poli)

                <tr class="bg-white border-b hover:bg-gray-50">

                    <td class="px-6 py-4">
                        {{ $polis->firstItem() + $index }}
                    </td>

                    <td class="px-6 py-4 font-semibold text-blue-700">
                        {{ $poli->kode_poli }}
                    </td>

                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $poli->nama_poli }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $poli->dokters_count }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $poli->antrians_count }}
                    </td>

                    <td class="px-6 py-4">

                        @if($poli->is_active)
                            <span class="px-3 py-1 text-xs font-medium
                                text-green-800 bg-green-100 rounded-full">
                                Aktif
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs font-medium
                                text-red-800 bg-red-100 rounded-full">
                                Nonaktif
                            </span>
                        @endif

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex items-center gap-3">

                            <a href="{{ route('admin.poli.edit', $poli) }}"
                                class="font-medium text-blue-600 hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('admin.poli.status', $poli) }}"
                                method="POST"
                                class="js-confirm-form"
                                data-confirm-variant="warning"
                                data-confirm-title="Ubah Status Poli"
                                data-confirm-message="Yakin ingin {{ $poli->is_active ? 'menonaktifkan' : 'mengaktifkan' }} poli {{ $poli->nama_poli }}?"
                                data-confirm-label="{{ $poli->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="font-medium text-orange-600 hover:underline">
                                    {{ $poli->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>

                            </form>

                            <form action="{{ route('admin.poli.destroy', $poli) }}"
                                method="POST"
                                class="js-delete-form"
                                data-name="poli {{ $poli->nama_poli }}">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="font-medium text-red-600 hover:underline">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7"
                        class="px-6 py-10 text-center text-gray-500">
                        Data poli belum tersedia.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="p-4">
        {{ $polis->links() }}
    </div>

</div>

@endsection