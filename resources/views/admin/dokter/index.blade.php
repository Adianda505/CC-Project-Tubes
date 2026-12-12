@extends('layouts.admin')

@section('title', 'Data Dokter')
@section('page-title', 'Data Dokter')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center
    sm:justify-between gap-4 mb-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-900">
            Manajemen Dokter
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Kelola dokter dan penempatan poli rumah sakit.
        </p>
    </div>

    <a href="{{ route('admin.dokter.create') }}"
        class="px-5 py-2.5 text-sm font-medium text-white
        bg-blue-700 rounded-lg hover:bg-blue-800">
        + Tambah Dokter
    </a>

</div>

{{-- FILTER --}}
<form method="GET"
    action="{{ route('admin.dokter.index') }}"
    class="flex flex-col sm:flex-row gap-3 mb-5">

    <input type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari nama atau Jadwal Praktek dokter..."
        class="w-full sm:max-w-md p-2.5 text-sm border
        border-gray-300 rounded-lg focus:ring-blue-500
        focus:border-blue-500">

    <select name="poli_id"
        class="w-full sm:max-w-xs p-2.5 text-sm border
        border-gray-300 rounded-lg focus:ring-blue-500
        focus:border-blue-500">

        <option value="">Semua Poli</option>

        @foreach($polis as $poli)
            <option value="{{ $poli->id }}"
                @selected(request('poli_id') == $poli->id)>
                {{ $poli->nama_poli }}
            </option>
        @endforeach

    </select>

    <button type="submit"
        class="px-5 py-2.5 text-sm text-white
        bg-gray-800 rounded-lg hover:bg-gray-900">
        Filter
    </button>

</form>

{{-- TABEL --}}
<div class="relative overflow-x-auto bg-white border
    border-gray-200 rounded-xl shadow-sm">

    <table class="w-full text-sm text-left text-gray-600">

        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th class="px-6 py-4">No.</th>
                <th class="px-6 py-4">Nama Dokter</th>
                <th class="px-6 py-4">Poli</th>
                <th class="px-6 py-4">Telepon</th>
                <th class="px-6 py-4">Jadwal Praktik</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4">Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($dokters as $index => $dokter)

                <tr class="bg-white border-b hover:bg-gray-50">

                    <td class="px-6 py-4">
                        {{ $dokters->firstItem() + $index }}
                    </td>

                    <td class="px-6 py-4 font-semibold text-gray-900">
                        {{ $dokter->nama_dokter }}
                    </td>
                    
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-medium
                            text-blue-800 bg-blue-100 rounded-full">
                            {{ $dokter->poli->nama_poli ?? '-' }}
                        </span>
                    </td>
                    
                    <td class="px-6 py-4">
                        {{ $dokter->nomor_telepon ?? '-' }}
                    </td>
                    
                    <td class="px-6 py-4">
                        {{ $dokter->jadwal_praktik ?? '-' }}
                    </td>



                    <td class="px-6 py-4">

                        @if($dokter->is_active)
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

                            <a href="{{ route('admin.dokter.edit', $dokter) }}"
                                class="font-medium text-blue-600 hover:underline">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.dokter.status', $dokter) }}"
                                method="POST"
                                class="js-confirm-form"
                                data-confirm-variant="warning"
                                data-confirm-title="Ubah Status Dokter"
                                data-confirm-message="Yakin ingin {{ $dokter->is_active ? 'menonaktifkan' : 'mengaktifkan' }} dokter {{ $dokter->nama_dokter }}?"
                                data-confirm-label="{{ $dokter->is_active ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="font-medium text-orange-600 hover:underline">
                                    {{ $dokter->is_active
                                        ? 'Nonaktifkan'
                                        : 'Aktifkan' }}
                                </button>

                            </form>

                            <form action="{{ route('admin.dokter.destroy', $dokter) }}"
                                method="POST"
                                class="js-delete-form"
                                data-name="dokter {{ $dokter->nama_dokter }}">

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
                        Data dokter belum tersedia.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="p-4">
        {{ $dokters->links() }}
    </div>

</div>

@endsection