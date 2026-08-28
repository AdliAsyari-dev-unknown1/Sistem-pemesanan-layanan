@extends('layouts.app')

@section('title', 'Layanan')

@section('content')

<div class="space-y-6">

```
{{-- Header halaman --}}
<div class="flex items-center justify-between">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Layanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola layanan yang tersedia
        </p>
    </div>

    <a
        href="/layanan/create"
        class="inline-flex items-center gap-2 px-4 py-2.5
               bg-gray-900 text-white rounded-lg
               text-sm font-medium hover:bg-gray-800 transition"
    >
        <span class="text-lg leading-none">+</span>
        Tambah Layanan
    </a>

</div>


{{-- Card tabel --}}
<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

    <div class="px-6 py-4 border-b border-gray-200">

        <h2 class="text-sm font-semibold text-gray-900">
            Daftar Layanan
        </h2>

        <p class="text-xs text-gray-500 mt-1">
            Semua layanan yang tersedia dalam sistem
        </p>

    </div>


    @if ($layanans->count() > 0)

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 border-b border-gray-200">

                    <tr>

                        <th class="px-6 py-3 text-left text-xs
                                   font-semibold text-gray-500 uppercase">
                            No
                        </th>

                        <th class="px-6 py-3 text-left text-xs
                                   font-semibold text-gray-500 uppercase">
                            Nama
                        </th>

                        <th class="px-6 py-3 text-left text-xs
                                   font-semibold text-gray-500 uppercase">
                            Deskripsi
                        </th>

                        <th class="px-6 py-3 text-left text-xs
                                   font-semibold text-gray-500 uppercase">
                            Harga
                        </th>

                        <th class="px-6 py-3 text-right text-xs
                                   font-semibold text-gray-500 uppercase">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @foreach ($layanans as $layanan)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4">

                                <p class="font-medium text-gray-900">
                                    {{ $layanan->nama }}
                                </p>

                            </td>

                            <td class="px-6 py-4 text-gray-600 max-w-sm">

                                <p class="truncate">
                                    {{ $layanan->deskripsi ?: '-' }}
                                </p>

                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">

                                Rp {{ number_format($layanan->harga, 0, ',', '.') }}

                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-end items-center gap-2">

                                    {{-- Edit --}}
                                    <a
                                        href="/layanan/{{ $layanan->id }}/edit"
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
                                        action="/layanan/{{ $layanan->id }}"
                                        onsubmit="return confirm('Yakin ingin menghapus layanan ini?')"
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

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        {{-- Jika belum ada layanan --}}
        <div class="px-6 py-12 text-center">

            <p class="text-sm font-medium text-gray-900">
                Belum ada layanan
            </p>

            <p class="text-sm text-gray-500 mt-1">
                Tambahkan layanan pertama untuk mulai menggunakan sistem.
            </p>

            <a
                href="/layanan/create"
                class="inline-block mt-4 px-4 py-2
                       bg-gray-900 text-white rounded-lg
                       text-sm font-medium hover:bg-gray-800"
            >
                Tambah Layanan
            </a>

        </div>

    @endif

</div>
```

</div>

@endsection
