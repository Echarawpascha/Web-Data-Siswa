<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
</head>
<body class="antialiased bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800">SMKN 4 Bandung</h1>
            </div>
            <nav class="mt-6">
                <a href="{{ route('dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('siswa.index') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('siswa.*') ? 'bg-gray-100' : '' }}">
                    Data Siswa
                </a>
                <a href="{{ route('siswa.create') }}" class="block px-6 py-3 text-gray-700 hover:bg-gray-100 {{ request()->routeIs('siswa.create') ? 'bg-gray-100' : '' }}">
                    Tambah Siswa
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <div class="p-8">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
