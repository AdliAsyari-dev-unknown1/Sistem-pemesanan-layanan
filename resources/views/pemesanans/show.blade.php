@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')

<div class="max-w-3xl">

```
{{-- Header --}}
<div class="flex items-center justify-between mb-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Detail Pesanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Informasi lengkap pesanan
        </p>
    </div>

    <a
        href="/pemesanan/{{ $pemesanan->id }}/edit"
        class="px-4 py-2.5 bg-gray-900 text-white rounded-lg
               text-sm font-medium hover:bg-gray-800"
    >
        Edit Pesanan
    </a>

</div>


{{-- Detail Card --}}
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

    {{-- ID Pesanan --}}
    <div class="px-6 py-5 border-b border-gray-200">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs text-gray-500 uppercase tracking-wide">
                    ID Pesanan
                </p>

                <p class="text-lg font-semibold text-gray-900 mt-1">
                    #{{ str_pad($pemesanan->id, 3, '0', STR_PAD_LEFT) }}
                </p>

            </div>


            {{-- Status --}}
            <div>

                @if ($pemesanan->status == 'Menunggu')

                    <span class="inline-flex items-center px-3 py-1 rounded-full
                                 text-xs font-medium bg-gray-100 text-gray-700">
                        Menunggu
                    </span>

                @elseif ($pemesanan->status == 'Diproses')

                    <span class="inline-flex items-center px-3 py-1 rounded-full
                                 text-xs font-medium bg-gray-200 text-gray-800">
                        Diproses
                    </span>

                @elseif ($pemesanan->status == 'Selesai')

                    <span class="inline-flex items-center px-3 py-1 rounded-full
                                 text-xs font-medium bg-gray-900 text-white">
                        Selesai
                    </span>

                @else

                    <span class="inline-flex items-center px-3 py-1 rounded-full
                                 text-xs font-medium bg-gray-100 text-gray-700">
                        {{ $pemesanan->status }}
                    </span>

                @endif

            </div>

        </div>

    </div>


    {{-- Informasi Pelanggan --}}
    <div class="px-6 py-5 border-b border-gray-200">

        <h2 class="text-sm font-semibold text-gray-900 mb-4">
            Informasi Pelanggan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Nama Pelanggan
                </p>

                <p class="text-sm font-medium text-gray-900">
                    {{ $pemesanan->pelanggan->nama }}
                </p>

            </div>


            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Email
                </p>

                <p class="text-sm font-medium text-gray-900">
                    {{ $pemesanan->pelanggan->email ?? '-' }}
                </p>

            </div>


            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Telepon
                </p>

                <p class="text-sm font-medium text-gray-900">
                    {{ $pemesanan->pelanggan->telepon ?? '-' }}
                </p>

            </div>


            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Alamat
                </p>

                <p class="text-sm font-medium text-gray-900">
                    {{ $pemesanan->pelanggan->alamat ?? '-' }}
                </p>

            </div>

        </div>

    </div>


    {{-- Informasi Layanan --}}
    <div class="px-6 py-5 border-b border-gray-200">

        <h2 class="text-sm font-semibold text-gray-900 mb-4">
            Informasi Layanan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Nama Layanan
                </p>

                <p class="text-sm font-medium text-gray-900">
                    {{ $pemesanan->layanan->nama }}
                </p>

            </div>


            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Harga
                </p>

                <p class="text-sm font-medium text-gray-900">
                    Rp {{ number_format($pemesanan->layanan->harga, 0, ',', '.') }}
                </p>

            </div>


            <div class="md:col-span-2">

                <p class="text-xs text-gray-500 mb-1">
                    Deskripsi
                </p>

                <p class="text-sm text-gray-700">
                    {{ $pemesanan->layanan->deskripsi ?? '-' }}
                </p>

            </div>

        </div>

    </div>


    {{-- Informasi Pesanan --}}
    <div class="px-6 py-5">

        <h2 class="text-sm font-semibold text-gray-900 mb-4">
            Informasi Pesanan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Tanggal Pesanan
                </p>

                <p class="text-sm font-medium text-gray-900">
                    {{ $pemesanan->tanggal }}
                </p>

            </div>


            <div>

                <p class="text-xs text-gray-500 mb-1">
                    Dibuat
                </p>

                <p class="text-sm font-medium text-gray-900">
                    {{ $pemesanan->created_at->format('d/m/Y H:i') }}
                </p>

            </div>


            <div class="md:col-span-2">

                <p class="text-xs text-gray-500 mb-1">
                    Catatan
                </p>

                <p class="text-sm text-gray-700">
                    {{ $pemesanan->catatan ?: '-' }}
                </p>

            </div>

        </div>

    </div>

</div>


{{-- Back Button --}}
<div class="mt-5">

    <a
        href="/pemesanan"
        class="text-sm font-medium text-gray-600 hover:text-gray-900"
    >
        ← Kembali ke Daftar Pesanan
    </a>

</div>
```

</div>

@endsection
