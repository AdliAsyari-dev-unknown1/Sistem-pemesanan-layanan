<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title', 'Sistem Pemesanan Layanan')</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-50 text-gray-900">

<div class="min-h-screen">

    <!-- HEADER -->
   <header class="sticky top-0 z-50 h-16 bg-white border-b border-gray-200">

        <div class="h-full flex items-center justify-between px-4 sm:px-6">

            <!-- LOGO -->
            <div class="flex items-center gap-3 min-w-0">

                <div class="w-9 h-9 shrink-0 bg-gray-900 rounded-lg flex items-center justify-center">

                    <svg
                        class="w-5 h-5 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M20 7h-4V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M8 7h8"
                        />
                    </svg>

                </div>

                <span class="font-semibold text-gray-900 truncate">
                    Sistem pemesanan layanan
                </span>

            </div>


            <!-- ADMIN -->
            <div class="flex items-center gap-2 sm:gap-4 shrink-0">

                <!-- NAMA & EMAIL -->
                <div class="text-right hidden sm:block">

                    <p class="text-sm font-semibold text-gray-900">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-gray-500">
                        {{ Auth::user()->email }}
                    </p>

                </div>


                <!-- PROFILE -->
                <a
                    href="/profil"
                    class="w-9 h-9 rounded-full bg-gray-100
                           flex items-center justify-center
                           hover:bg-gray-200 transition"
                    title="Profil Administrator"
                >

                    <svg
                        class="w-5 h-5 text-gray-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-width="1.8"
                            d="M20 21a8 8 0 00-16 0"
                        />

                        <circle
                            cx="12"
                            cy="7"
                            r="4"
                            stroke-width="1.8"
                        />

                    </svg>

                </a>


                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="text-sm text-gray-500 hover:text-gray-900 transition"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </header>


    <!-- MOBILE / TABLET NAVIGATION -->
    <div class="md:hidden bg-white border-b border-gray-200">

        <nav class="flex items-center gap-1 px-3 py-2 overflow-x-auto whitespace-nowrap">

            <!-- DASHBOARD -->
            <a
                href="/"
                class="shrink-0 flex items-center gap-2 px-3 py-2 rounded-lg
                {{ request()->is('/') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                text-sm font-medium transition"
            >

                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <rect x="4" y="4" width="6" height="6" rx="1" stroke-width="1.8" />
                    <rect x="14" y="4" width="6" height="6" rx="1" stroke-width="1.8" />
                    <rect x="4" y="14" width="6" height="6" rx="1" stroke-width="1.8" />
                    <rect x="14" y="14" width="6" height="6" rx="1" stroke-width="1.8" />
                </svg>

                Dashboard

            </a>


            <!-- LAYANAN -->
            <a
                href="/layanan"
                class="shrink-0 flex items-center gap-2 px-3 py-2 rounded-lg
                {{ request()->is('layanan*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                text-sm font-medium transition"
            >

                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M8 6h12M8 12h12M8 18h12"
                    />

                    <circle cx="4" cy="6" r="1" fill="currentColor" />
                    <circle cx="4" cy="12" r="1" fill="currentColor" />
                    <circle cx="4" cy="18" r="1" fill="currentColor" />

                </svg>

                Layanan

            </a>


            <!-- PELANGGAN -->
            <a
                href="/pelanggan"
                class="shrink-0 flex items-center gap-2 px-3 py-2 rounded-lg
                {{ request()->is('pelanggan*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                text-sm font-medium transition"
            >

                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <circle
                        cx="12"
                        cy="8"
                        r="3.5"
                        stroke-width="1.8"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-width="1.8"
                        d="M5 20a7 7 0 0114 0"
                    />

                </svg>

                Pelanggan

            </a>


            <!-- PESANAN -->
            <a
                href="/pemesanan"
                class="shrink-0 flex items-center gap-2 px-3 py-2 rounded-lg
                {{ request()->is('pemesanan*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                text-sm font-medium transition"
            >

                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <rect
                        x="4"
                        y="5"
                        width="16"
                        height="14"
                        rx="2"
                        stroke-width="1.8"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M8 9h8M8 13h5"
                    />

                </svg>

                Pesanan

            </a>


            <!-- PROFIL -->
            <a
                href="/profil"
                class="shrink-0 flex items-center gap-2 px-3 py-2 rounded-lg
                {{ request()->is('profil') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                text-sm font-medium transition"
            >

                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <circle cx="12" cy="8" r="3.5" stroke-width="1.8" />

                    <path
                        stroke-linecap="round"
                        stroke-width="1.8"
                        d="M5 20a7 7 0 0114 0"
                    />

                </svg>

                Profil

            </a>

        </nav>

    </div>


    <!-- BODY -->
    <div class="flex">


        <!-- DESKTOP SIDEBAR -->
        <aside class="hidden md:block w-44 shrink-0 min-h-[calc(100vh-4rem)] bg-white border-r border-gray-200">

            <nav class="p-4 space-y-1">

                <!-- DASHBOARD -->
                <a
                    href="/"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg
                    {{ request()->is('/') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                    text-sm font-medium transition"
                >

                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <rect x="4" y="4" width="6" height="6" rx="1" stroke-width="1.8" />
                        <rect x="14" y="4" width="6" height="6" rx="1" stroke-width="1.8" />
                        <rect x="4" y="14" width="6" height="6" rx="1" stroke-width="1.8" />
                        <rect x="14" y="14" width="6" height="6" rx="1" stroke-width="1.8" />
                    </svg>

                    Dashboard

                </a>


                <!-- LAYANAN -->
                <a
                    href="/layanan"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg
                    {{ request()->is('layanan*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                    text-sm font-medium transition"
                >

                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M8 6h12M8 12h12M8 18h12"
                        />

                        <circle cx="4" cy="6" r="1" fill="currentColor" />
                        <circle cx="4" cy="12" r="1" fill="currentColor" />
                        <circle cx="4" cy="18" r="1" fill="currentColor" />

                    </svg>

                    Layanan

                </a>


                <!-- PELANGGAN -->
                <a
                    href="/pelanggan"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg
                    {{ request()->is('pelanggan*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                    text-sm font-medium transition"
                >

                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <circle
                            cx="12"
                            cy="8"
                            r="3.5"
                            stroke-width="1.8"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-width="1.8"
                            d="M5 20a7 7 0 0114 0"
                        />

                    </svg>

                    Pelanggan

                </a>


                <!-- PESANAN -->
                <a
                    href="/pemesanan"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg
                    {{ request()->is('pemesanan*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                    text-sm font-medium transition"
                >

                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <rect
                            x="4"
                            y="5"
                            width="16"
                            height="14"
                            rx="2"
                            stroke-width="1.8"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M8 9h8M8 13h5"
                        />

                    </svg>

                    Pesanan

                </a>

            </nav>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="flex-1 min-w-0 w-full">

            <div class="p-4 sm:p-6 md:p-8">

                @yield('content')

            </div>

        </main>

    </div>

</div>

</body>

</html>
