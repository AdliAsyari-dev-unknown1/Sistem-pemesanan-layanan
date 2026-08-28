@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')

<div class="flex items-center justify-between mb-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Pelanggan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola data pelanggan
        </p>
    </div>

    <a
        href="/pelanggan/create"
        class="px-4 py-2.5 bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-800"
    >
        + Tambah Pelanggan
    </a>

</div>


<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

    <table class="w-full text-sm">

        <thead class="bg-gray-50 border-b border-gray-200">

            <tr>
                <th class="text-left px-6 py-4 font-semibold">
                    Nama
                </th>

                <th class="text-left px-6 py-4 font-semibold">
                    Email
                </th>

                <th class="text-left px-6 py-4 font-semibold">
                    Telepon
                </th>

                <th class="text-left px-6 py-4 font-semibold">
                    Alamat
                </th>

                <th class="text-left px-6 py-4 font-semibold">
                    Aksi
                </th>
            </tr>

        </thead>

        <tbody>

            @forelse ($pelanggans as $pelanggan)

                <tr class="border-b border-gray-100">

                    <td class="px-6 py-4">
                        {{ $pelanggan->nama }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $pelanggan->email ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $pelanggan->telepon ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $pelanggan->alamat ?? '-' }}
                    </td>

                   <td class="px-6 py-4">
   <div class="flex justify-end items-center gap-2">

    {{-- Detail --}}
    <a
        href="/pelanggan/{{ $pelanggan->id }}"
        class="px-3 py-1.5 rounded-lg
               border border-gray-200
               text-xs font-medium
               text-gray-700
               hover:bg-gray-100 transition"
    >
        Detail
    </a>


    {{-- Edit --}}
    <a
        href="/pelanggan/{{ $pelanggan->id }}/edit"
        class="px-3 py-1.5 rounded-lg
               border border-gray-200
               text-xs font-medium
               text-gray-700
               hover:bg-gray-100 transition"
    >
        Edit
    </a>


    {{-- Hapus --}}
    <form
        method="POST"
        action="/pelanggan/{{ $pelanggan->id }}"
        onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')"
    >

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="px-3 py-1.5 rounded-lg
                   border border-gray-200
                   text-xs font-medium
                   text-gray-600
                   hover:bg-gray-100 transition"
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
                        colspan="5"
                        class="px-6 py-10 text-center text-gray-500"
                    >
                        Belum ada data pelanggan.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection