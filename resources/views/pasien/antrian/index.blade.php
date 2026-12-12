@extends('layouts.pasien')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">
            Pengambilan Nomor Antrean
        </h1>

        <p class="text-gray-500 mt-1">
            Pilih poli tujuan untuk mendapatkan nomor antrean.
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 mb-5 text-sm text-green-800 bg-green-50 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="p-4 mb-5 text-sm text-yellow-800 bg-yellow-50 rounded-lg">
            {{ session('warning') }}
        </div>
    @endif

    @if($antreanAktif->isNotEmpty())
        <div class="mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Antrean Aktif Saya
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($antreanAktif as $item)
                    <a href="{{ route('pasien.antrian.show', $item->id) }}"
                       class="block p-5 bg-white border border-blue-200 rounded-xl hover:bg-blue-50">

                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500">
                                    {{ $item->poli->nama_poli }}
                                </p>

                                <h3 class="text-2xl font-bold text-blue-700 mt-1">
                                    {{ $item->poli->kode_poli }}-{{ str_pad($item->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                                </h3>
                            </div>

                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                {{ $item->status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>

                        <p class="text-sm text-blue-700 mt-3">
                            Lihat detail antrean →
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <h2 class="text-lg font-semibold text-gray-900 mb-4">
        Pilih Poli
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        @forelse($polis as $poli)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">

                <div class="w-12 h-12 flex items-center justify-center bg-blue-100 rounded-lg mb-4">
                    <svg class="w-6 h-6 text-blue-700"
                         fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 6v12m6-6H6"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-gray-900">
                    {{ $poli->nama_poli }}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Kode Poli: {{ $poli->kode_poli }}
                </p>

                @if(in_array($poli->id, $poliSudahDiambil))
                    <button disabled
                            class="w-full mt-5 px-4 py-2.5 text-sm font-medium text-gray-500 bg-gray-100 rounded-lg cursor-not-allowed">
                        Sudah Mengambil Antrean
                    </button>
                @else
                    <form action="{{ route('pasien.antrian.store', $poli->id) }}"
                          method="POST"
                          class="mt-5"
                          onsubmit="return confirm('Ambil nomor antrean untuk {{ $poli->nama_poli }}?')">
                        @csrf

                        <button type="submit"
                                class="w-full px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                            Ambil Nomor Antrean
                        </button>
                    </form>
                @endif

            </div>
        @empty
            <div class="col-span-full p-8 text-center bg-white border border-gray-200 rounded-lg">
                <p class="text-gray-500">
                    Belum ada poli yang tersedia.
                </p>
            </div>
        @endforelse

    </div>

    <div class="mt-8">
        <a href="{{ route('pasien.antrian.riwayat') }}"
           class="text-sm font-medium text-blue-700 hover:underline">
            Lihat Riwayat Antrean →
        </a>
    </div>

</div>
@endsection
