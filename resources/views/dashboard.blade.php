@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- Header Dashboard -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Dashboard
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Ringkasan sistem
        </p>
    </div>


    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mb-5">

        <!-- Total Layanan -->
        <div class="bg-white border border-gray-200 rounded-lg p-5 sm:p-6">

            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                Total Layanan
            </p>

            <p class="mt-3 text-3xl font-bold text-gray-900">
                {{ $totalLayanan }}
            </p>

            <p class="mt-1 text-sm text-gray-500">
                Layanan aktif saat ini
            </p>

        </div>


        <!-- Total Pelanggan -->
        <div class="bg-white border border-gray-200 rounded-lg p-5 sm:p-6">

            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                Total Pelanggan
            </p>

            <p class="mt-3 text-3xl font-bold text-gray-900">
                {{ $totalPelanggan }}
            </p>

            <p class="mt-1 text-sm text-gray-500">
                Pelanggan terdaftar
            </p>

        </div>


        <!-- Total Pemesanan -->
        <div class="bg-white border border-gray-200 rounded-lg p-5 sm:p-6">

            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                Total Pesanan
            </p>

            <p class="mt-3 text-3xl font-bold text-gray-900">
                {{ $totalPemesanan }}
            </p>

            <p class="mt-1 text-sm text-gray-500">
                Pesanan masuk
            </p>

        </div>

    </div>


    <!-- Status Pesanan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 mb-8">

        <!-- Pending -->
        <div class="bg-white border border-gray-200 rounded-lg px-5 py-4 flex items-center justify-between gap-4">

            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900">
                    Pending
                </p>

                <p class="text-xs text-gray-500 mt-1">
                    Menunggu konfirmasi
                </p>
            </div>

            <span class="shrink-0 px-3 py-1 bg-gray-100 rounded-full text-sm font-semibold text-gray-700">
                {{ $pemesananMenunggu }}
            </span>

        </div>


        <!-- Diproses -->
        <div class="bg-white border border-gray-200 rounded-lg px-5 py-4 flex items-center justify-between gap-4">

            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900">
                    Diproses
                </p>

                <p class="text-xs text-gray-500 mt-1">
                    Sedang dikerjakan
                </p>
            </div>

            <span class="shrink-0 px-3 py-1 bg-gray-100 rounded-full text-sm font-semibold text-gray-700">
                {{ $pemesananDiproses }}
            </span>

        </div>


        <!-- Selesai -->
        <div class="bg-white border border-gray-200 rounded-lg px-5 py-4 flex items-center justify-between gap-4">

            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-900">
                    Selesai
                </p>

                <p class="text-xs text-gray-500 mt-1">
                    Telah diselesaikan
                </p>
            </div>

            <span class="shrink-0 px-3 py-1 bg-gray-100 rounded-full text-sm font-semibold text-gray-700">
                {{ $pemesananSelesai }}
            </span>

        </div>

    </div>


    <!-- Pesanan Terbaru -->
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">

        <!-- Header Card -->
        <div class="px-4 sm:px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-900">
                    Pesanan terbaru
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Daftar pesanan yang baru masuk
                </p>
            </div>

            <a
                href="/pemesanan"
                class="self-start sm:self-auto shrink-0 px-4 py-2 text-sm font-medium border border-gray-300 rounded-lg hover:bg-gray-50 transition"
            >
                Lihat Semua
            </a>

        </div>


        <!-- Table -->
        <div class="w-full overflow-x-auto">

            <table class="min-w-[650px] w-full text-sm">

                <thead class="bg-gray-50">

                    <tr class="border-b border-gray-200">

                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            ID
                        </th>

                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Pelanggan
                        </th>

                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Layanan
                        </th>

                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Tanggal
                        </th>

                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($pemesananTerbaru as $pemesanan)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 sm:px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                #{{ str_pad($pemesanan->id, 3, '0', STR_PAD_LEFT) }}
                            </td>

                            <td class="px-4 sm:px-6 py-4 text-gray-700 whitespace-nowrap">
                                {{ $pemesanan->pelanggan->nama }}
                            </td>

                            <td class="px-4 sm:px-6 py-4 text-gray-700 whitespace-nowrap">
                                {{ $pemesanan->layanan->nama }}
                            </td>

                            <td class="px-4 sm:px-6 py-4 text-gray-500 whitespace-nowrap">
                                {{ $pemesanan->tanggal }}
                            </td>

                            <td class="px-4 sm:px-6 py-4 whitespace-nowrap">

                                @if ($pemesanan->status === 'Menunggu')

                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">
                                        Pending
                                    </span>

                                @elseif ($pemesanan->status === 'Diproses')

                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-gray-200 text-gray-800 text-xs font-medium">
                                        Diproses
                                    </span>

                                @elseif ($pemesanan->status === 'Selesai')

                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-gray-900 text-white text-xs font-medium">
                                        Selesai
                                    </span>

                                @else

                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">
                                        {{ $pemesanan->status }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="px-6 py-10 text-center text-sm text-gray-500"
                            >
                                Belum ada pemesanan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection