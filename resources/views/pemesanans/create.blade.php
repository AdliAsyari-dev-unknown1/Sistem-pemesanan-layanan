@extends('layouts.app')

@section('title', 'Tambah Pesanan')

@section('content')

<div class="max-w-2xl">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Tambah Pesanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Buat pesanan layanan baru
        </p>
    </div>


    {{-- Error --}}
    @if ($errors->any())

        <div class="mb-5 bg-red-50 border border-red-200 rounded-lg p-4">

            <p class="text-sm font-medium text-red-700 mb-2">
                Terjadi kesalahan:
            </p>

            <ul class="list-disc list-inside text-sm text-red-600">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- Form --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">

        <form method="POST" action="/pemesanan">

            @csrf

            <div class="space-y-5">

                {{-- Pelanggan --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Pelanggan
                    </label>

                    <select
                        name="pelanggan_id"
                        required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm
                               focus:outline-none focus:ring-2 focus:ring-gray-200"
                    >

                        <option value="">
                            -- Pilih Pelanggan --
                        </option>

                        @foreach ($pelanggans as $pelanggan)

                            <option
                                value="{{ $pelanggan->id }}"
                                {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}
                            >
                                {{ $pelanggan->nama }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Layanan --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Layanan
                    </label>

                    <select
                        name="layanan_id"
                        required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm
                               focus:outline-none focus:ring-2 focus:ring-gray-200"
                    >

                        <option value="">
                            -- Pilih Layanan --
                        </option>

                        @foreach ($layanans as $layanan)

                            <option
                                value="{{ $layanan->id }}"
                                {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}
                            >
                                {{ $layanan->nama }} - Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Tanggal --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Pesanan
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal') }}"
                        required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm
                               focus:outline-none focus:ring-2 focus:ring-gray-200"
                    >

                </div>


                {{-- Status --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm
                               focus:outline-none focus:ring-2 focus:ring-gray-200"
                    >

                        <option
                            value="Menunggu"
                            {{ old('status', 'Menunggu') == 'Menunggu' ? 'selected' : '' }}
                        >
                            Menunggu
                        </option>

                        <option
                            value="Diproses"
                            {{ old('status') == 'Diproses' ? 'selected' : '' }}
                        >
                            Diproses
                        </option>

                        <option
                            value="Selesai"
                            {{ old('status') == 'Selesai' ? 'selected' : '' }}
                        >
                            Selesai
                        </option>

                    </select>

                </div>


                {{-- Catatan --}}
                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan
                    </label>

                    <textarea
                        name="catatan"
                        rows="4"
                        placeholder="Tambahkan catatan pesanan..."
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm
                               focus:outline-none focus:ring-2 focus:ring-gray-200"
                    >{{ old('catatan') }}</textarea>

                </div>

            </div>


            {{-- Buttons --}}
            <div class="flex items-center justify-end gap-3 mt-6">

                <a
                    href="/pemesanan"
                    class="px-4 py-2.5 border border-gray-200 rounded-lg
                           text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-4 py-2.5 bg-gray-900 text-white rounded-lg
                           text-sm font-medium hover:bg-gray-800"
                >
                    Simpan Pesanan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection