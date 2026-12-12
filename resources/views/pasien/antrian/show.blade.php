@extends('layouts.pasien')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">

    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="bg-blue-700 text-white text-center p-6">
            <h1 class="text-xl font-semibold">
                Nomor Antrean Anda
            </h1>

            <p class="text-sm text-blue-100 mt-1">
                SmartQueue Rumah Sakit
            </p>
        </div>

        <div class="p-8 text-center">

            <p class="text-gray-500 text-sm">
                {{ $antrian->poli->nama_poli }}
            </p>

            <h2 class="text-5xl font-bold text-blue-700 my-5">
                {{ $antrian->poli->kode_poli }}-{{ str_pad($antrian->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
            </h2>

            <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold
                @if($antrian->status === 'menunggu')
                    bg-yellow-100 text-yellow-800
                @elseif($antrian->status === 'dipanggil')
                    bg-blue-100 text-blue-800
                @elseif($antrian->status === 'dilayani')
                    bg-indigo-100 text-indigo-800
                @elseif($antrian->status === 'selesai')
                    bg-green-100 text-green-800
                @else
                    bg-gray-100 text-gray-700
                @endif">

                {{ ucfirst($antrian->status) }}

            </div>

            <div class="grid grid-cols-2 gap-4 mt-8 text-left">

                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500">Tanggal Antrean</p>
                    <p class="font-semibold text-gray-900 mt-1">
                        {{ $antrian->tanggal_antrean->format('d-m-Y') }}
                    </p>
                </div>

                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500">Nomor Antrean</p>
                    <p class="font-semibold text-gray-900 mt-1">
                        {{ $antrian->nomor_antrean }}
                    </p>
                </div>

            </div>

            @if($antrian->status === 'menunggu')
                <div class="mt-6 p-5 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800">
                        Perkiraan posisi antrean berdasarkan nomor yang masih menunggu
                    </p>

                    <p class="text-3xl font-bold text-blue-700 mt-2">
                        {{ $posisi }}
                    </p>
                </div>
            @elseif($antrian->status === 'dipanggil')
                <div class="mt-6 p-5 bg-blue-50 rounded-lg">
                    <p class="font-semibold text-blue-800">
                        Silakan menuju loket pelayanan.
                    </p>
                </div>
            @elseif($antrian->status === 'dilayani')
                <div class="mt-6 p-5 bg-indigo-50 rounded-lg">
                    <p class="font-semibold text-indigo-800">
                        Anda sedang mendapatkan pelayanan.
                    </p>
                </div>
            @elseif($antrian->status === 'selesai')
                <div class="mt-6 p-5 bg-green-50 rounded-lg">
                    <p class="font-semibold text-green-800">
                        Pelayanan telah selesai.
                    </p>
                </div>
            @elseif($antrian->status === 'dilewati')
                <div class="mt-6 p-5 bg-gray-100 rounded-lg">
                    <p class="font-semibold text-gray-700">
                        Antrean Anda telah dilewati.
                    </p>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row justify-center gap-3 mt-8">

                <a href="{{ route('pasien.antrian.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                    Kembali ke Daftar Poli
                </a>

                <a href="{{ route('pasien.antrian.riwayat') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Riwayat Antrean
                </a>

            </div>

        </div>
    </div>
</div>
@endsection
