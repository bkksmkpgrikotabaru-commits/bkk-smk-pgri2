<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BKK Modern - Hubungkan Masa Depanmu')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 flex flex-col min-h-screen">

    <!-- BAGIAN NAVBAR/HEADER -->
            <nav class="fixed w-full z-50 glass border-b border-gray-100">
                <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                    <!-- Logo & Nama Sekolah -->
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md">B</div>
                        <a href="{{ route('home') }}" class="text-base sm:text-xl font-bold tracking-tight text-slate-900">
                            BKK <span class="text-blue-600">SMKS PGRI 2 KOTA BARU</span>
                        </a>
                    </div>
                    
                    <!-- Menu Navigasi -->
                    <div class="hidden md:flex gap-8 items-center font-medium text-slate-600">
                        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
                        <a href="#lowongan" class="hover:text-blue-600 transition">Lowongan</a>
                        <a href="#" class="hover:text-blue-600 transition">Mitra</a>
                    </div>

                    <!-- Tombol Auth -->
                    <div class="flex gap-3 items-center">
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2 bg-slate-900 text-white font-semibold rounded-full hover:bg-slate-800 transition text-xs sm:text-sm shadow">Dashboard Admin</a>
                            @else
                                <a href="{{ route('alumni.dashboard') }}" class="px-4 py-2 bg-blue-50 text-blue-600 font-semibold rounded-full hover:bg-blue-100 transition text-xs sm:text-sm">Status Lamaran</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-2 text-red-600 text-xs sm:text-sm font-semibold hover:bg-red-50 rounded-full transition">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-blue-600 font-semibold hover:bg-blue-50 rounded-full transition text-sm">Masuk</a>
                            <a href="{{ route('register') }}" class="px-5 py-2 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 transition shadow-lg shadow-blue-200 text-sm">Daftar</a>
                        @endauth
                    </div>
                </div>
            </nav>

    <!-- CONTENT DINAMIS -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- BAGIAN FOOTER -->
<footer class="bg-slate-900 text-slate-400 py-12 px-6 mt-12">
    <div class="container mx-auto flex flex-col md:flex-row justify-between gap-10">
        <div class="md:w-1/3">
            <div class="flex items-center gap-2 text-white mb-6">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-lg">B</div>
                <span class="text-xl font-bold tracking-tight">BKK <span class="text-blue-400">SMKS PGRI 2 KOTA BARU</span></span>
            </div>
            <p class="text-sm leading-relaxed">Membantu alumni SMKS PGRI 2 Kota Baru menemukan potensi terbaik mereka dan memfasilitasi industri dalam mendapatkan talenta yang kompeten.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
            <div>
                <h4 class="text-white font-bold mb-4">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-blue-400">Lowongan Kerja</a></li>
                    <li><a href="#" class="hover:text-blue-400">Daftar Mitra</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Kontak BKK</h4>
                <ul class="space-y-2 text-sm">
                    <li>bkk@smkspgri2kotabaru.sch.id</li>
                    <li>Kota Baru, Indonesia</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="container mx-auto border-t border-slate-800 mt-12 pt-8 text-sm text-center">
        <p>&copy; {{ date('Y') }} BKK SMKS PGRI 2 KOTA BARU. All rights reserved.</p>
    </div>
</footer>

</body>
</html>