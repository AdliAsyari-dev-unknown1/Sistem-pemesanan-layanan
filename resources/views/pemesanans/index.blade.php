@extends('layouts.app')

@section('title', 'Pemesanan')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Pemesanan
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola seluruh pemesanan layanan
            </p>
        </div>

        <a
            href="/pemesanan/create"
            class="inline-flex items-center px-4 py-2.5
                   bg-gray-900 text-white text-sm font-medium
                   rounded-lg hover:bg-gray-800 transition"
        >
            + Tambah Pemesanan
        </a>

    </div>


    {{-- SEARCH & FILTER --}}
    <div class="bg-white border border-gray-200 rounded-xl p-4">

        <form
            method="GET"
            action="/pemesanan"
            class="flex flex-col md:flex-row gap-3"
        >

            {{-- Search --}}
            <div class="flex-1">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama pelanggan..."
                    class="w-full px-4 py-2.5
                           border border-gray-200
                           rounded-lg
                           text-sm
                           focus:outline-none
                           focus:ring-2
                           focus:ring-gray-200"
                >

            </div>


            {{-- Status --}}
            <div>

                <select
                    name="status"
                    class="w-full md:w-48 px-4 py-2.5
                           border border-gray-200
                           rounded-lg
                           text-sm
                           bg-white
                           focus:outline-none
                           focus:ring-2
                           focus:ring-gray-200"
                >

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="Menunggu"
                        {{ request('status') == 'Menunggu' ? 'selected' : '' }}
                    >
                        Menunggu
                    </option>

                    <option
                        value="Diproses"
                        {{ request('status') == 'Diproses' ? 'selected' : '' }}
                    >
                        Diproses
                    </option>

                    <option
                        value="Selesai"
                        {{ request('status') == 'Selesai' ? 'selected' : '' }}
                    >
                        Selesai
                    </option>

                </select>

            </div>


            {{-- Button --}}
            <button
                type="submit"
                class="px-5 py-2.5
                       bg-gray-900
                       text-white
                       rounded-lg
                       text-sm
                       font-medium
                       hover:bg-gray-800
                       transition"
            >
                Cari
            </button>

        </form>

    </div>


    {{-- TABLE --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-200">

            <h2 class="font-semibold text-gray-900">
                Daftar Pemesanan
            </h2>

            <p class="text-xs text-gray-500 mt-1">
                Menampilkan seluruh data pemesanan
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-3 text-left font-semibold text-gray-600">
                            ID
                        </th>

                        <th class="px-6 py-3 text-left font-semibold text-gray-600">
                            Pelanggan
                        </th>

                        <th class="px-6 py-3 text-left font-semibold text-gray-600">
                            Layanan
                        </th>

                        <th class="px-6 py-3 text-left font-semibold text-gray-600">
                            Tanggal
                        </th>

                        <th class="px-6 py-3 text-left font-semibold text-gray-600">
                            Status
                        </th>

                        <th class="px-6 py-3 text-right font-semibold text-gray-600">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse ($pemesanans as $pemesanan)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- ID --}}
                            <td class="px-6 py-4 font-medium text-gray-900">
                                #{{ str_pad($pemesanan->id, 3, '0', STR_PAD_LEFT) }}
                            </td>


                            {{-- Pelanggan --}}
                            <td class="px-6 py-4 text-gray-700">
                                {{ $pemesanan->pelanggan->nama }}
                            </td>


                            {{-- Layanan --}}
                            <td class="px-6 py-4 text-gray-700">
                                {{ $pemesanan->layanan->nama }}
                            </td>


                            {{-- Tanggal --}}
                            <td class="px-6 py-4 text-gray-500">
                                {{ $pemesanan->tanggal }}
                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-4">

                                @if ($pemesanan->status === 'Menunggu')

                                    <span
                                        class="inline-flex px-2.5 py-1
                                               rounded-full
                                               bg-gray-100
                                               text-gray-700
                                               text-xs
                                               font-medium"
                                    >
                                        Menunggu
                                    </span>

                                @elseif ($pemesanan->status === 'Diproses')

                                    <span
                                        class="inline-flex px-2.5 py-1
                                               rounded-full
                                               bg-gray-200
                                               text-gray-800
                                               text-xs
                                               font-medium"
                                    >
                                        Diproses
                                    </span>

                                @else

                                    <span
                                        class="inline-flex px-2.5 py-1
                                               rounded-full
                                               bg-gray-900
                                               text-white
                                               text-xs
                                               font-medium"
                                    >
                                        Selesai
                                    </span>

                                @endif

                            </td>


                            {{-- Aksi --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- Detail --}}
                                    <a
                                        href="/pemesanan/{{ $pemesanan->id }}"
                                        class="px-3 py-1.5
                                               border border-gray-200
                                               rounded-lg
                                               text-xs
                                               font-medium
                                               text-gray-700
                                               hover:bg-gray-50"
                                    >
                                        Detail
                                    </a>


                                    {{-- Edit --}}
                                    <a
                                        href="/pemesanan/{{ $pemesanan->id }}/edit"
                                        class="px-3 py-1.5
                                               border border-gray-200
                                               rounded-lg
                                               text-xs
                                               font-medium
                                               text-gray-700
                                               hover:bg-gray-50"
                                    >
                                        Edit
                                    </a>


                                    {{-- Delete --}}
                                    <form
                                        method="POST"
                                        action="/pemesanan/{{ $pemesanan->id }}"
                                        onsubmit="return confirm('Yakin ingin menghapus pemesanan ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="px-3 py-1.5
                                                   border border-gray-200
                                                   rounded-lg
                                                   text-xs
                                                   font-medium
                                                   text-gray-600
                                                   hover:bg-gray-100"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="px-6 py-12 text-center"
                            >

                                <p class="text-sm font-medium text-gray-700">
                                    Tidak ada pemesanan
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Data pemesanan belum tersedia.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection