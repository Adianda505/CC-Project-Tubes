@extends('layouts.pasien')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Riwayat Antrean
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Daftar seluruh antrean yang pernah Anda ambil.
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-xs uppercase bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-6 py-4">No.</th>
                    <th class="px-6 py-4">Nomor Antrean</th>
                    <th class="px-6 py-4">Poli</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Detail</th>
                </tr>
            </thead>

            <tbody>
                @forelse($antrians as $index => $item)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ $antrians->firstItem() + $index }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-blue-700">
                            {{ $item->poli->kode_poli }}-{{ str_pad($item->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->poli->nama_poli }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $item->tanggal_antrean->format('d-m-Y') }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                @if($item->status === 'menunggu')
                                    bg-yellow-100 text-yellow-800
                                @elseif($item->status === 'dipanggil')
                                    bg-blue-100 text-blue-800
                                @elseif($item->status === 'dilayani')
                                    bg-indigo-100 text-indigo-800
                                @elseif($item->status === 'selesai')
                                    bg-green-100 text-green-800
                                @else
                                    bg-gray-100 text-gray-700
                                @endif">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('pasien.antrian.show', $item->id) }}"
                               class="font-medium text-blue-700 hover:underline">
                                Lihat
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center">
                            Belum ada riwayat antrean.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

        <div class="p-4">
            {{ $antrians->links() }}
        </div>

    </div>
</div>
@endsection
