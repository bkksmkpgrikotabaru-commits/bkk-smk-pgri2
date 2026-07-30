<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BKK Modern - Hubungkan Masa Depanmu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <!-- NAVIGATION -->
    <nav class="fixed w-full z-50 glass border-b border-gray-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl">B</div>
                <span class="text-xl font-bold tracking-tight">BKK<span class="text-blue-600">SMK</span></span>
            </div>
            <div class="hidden md:flex gap-8 items-center font-medium text-slate-600">
                <a href="#" class="hover:text-blue-600 transition">Beranda</a>
                <a href="#" class="hover:text-blue-600 transition">Lowongan</a>
                <a href="#" class="hover:text-blue-600 transition">Mitra</a>
                <a href="#" class="hover:text-blue-600 transition">Tracer Study</a>
            </div>
            <div class="flex gap-3 items-center">
    <!-- Tombol Masuk sekarang menjadi Link ke /login -->
                <a href="/login" class="px-5 py-2 text-blue-600 font-semibold hover:bg-blue-50 rounded-full transition">Masuk</a>
                
                <button class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 transition shadow-lg shadow-blue-200">Daftar</button>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="pt-32 pb-20 px-6">
        <div class="container mx-auto flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2">
                <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold tracking-wide uppercase">Pusat Karier & Alumni</span>
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mt-6">Raih Karier <span class="text-blue-600">Impianmu</span> Sejak Lulus.</h1>
                <p class="text-slate-500 text-lg mt-6 leading-relaxed">Platform Bursa Kerja Khusus untuk menghubungkan talenta terbaik sekolah dengan industri ternama di Indonesia.</p>
                
                <!-- Search Bar -->
                <div class="mt-10 p-2 bg-white rounded-2xl shadow-xl flex flex-col md:flex-row gap-2 border border-gray-100">
                    <input type="text" placeholder="Cari posisi pekerjaan..." class="flex-1 px-4 py-3 outline-none bg-transparent">
                    <button class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition">Cari Loker</button>
                </div>
                
                <div class="mt-8 flex items-center gap-4 text-sm text-slate-400 font-medium">
                    <p>Populer:</p>
                    <span class="px-3 py-1 bg-slate-100 rounded-md">Programmer</span>
                    <span class="px-3 py-1 bg-slate-100 rounded-md">Teknisi</span>
                    <span class="px-3 py-1 bg-slate-100 rounded-md">Admin</span>
                </div>
            </div>
            <div class="md:w-1/2 relative">
                <div class="absolute -top-10 -left-10 w-64 h-64 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=800" alt="Student Working" class="relative rounded-3xl shadow-2xl border-8 border-white">
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="bg-blue-600 py-12">
        <div class="container mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
            <div>
                <p class="text-4xl font-bold">1,200+</p>
                <p class="text-blue-100 text-sm mt-1">Alumni Terserap</p>
            </div>
            <div>
                <p class="text-4xl font-bold">85+</p>
                <p class="text-blue-100 text-sm mt-1">Mitra Industri</p>
            </div>
            <div>
                <p class="text-4xl font-bold">450+</p>
                <p class="text-blue-100 text-sm mt-1">Lowongan Aktif</p>
            </div>
            <div>
                <p class="text-4xl font-bold">98%</p>
                <p class="text-blue-100 text-sm mt-1">Kepuasan Mitra</p>
            </div>
        </div>
    </section>

    <!-- RECENT JOBS -->
    <section class="py-20 px-6 container mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold">Lowongan Terbaru</h2>
                <p class="text-slate-500 mt-2">Peluang kerja yang baru saja dipublikasikan.</p>
            </div>
            <a href="#" class="text-blue-600 font-semibold hover:underline">Lihat Semua →</a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Job Card 1 -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition group">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600 font-bold">A</div>
                    <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-bold rounded-full">Full Time</span>
                </div>
                <h3 class="text-xl font-bold group-hover:text-blue-600 transition">Frontend Developer</h3>
                <p class="text-slate-400 text-sm mt-1">PT. Astra International</p>
                <div class="mt-6 flex items-center gap-2 text-slate-500 text-sm">
                    <span>📍 Jakarta</span>
                    <span>•</span>
                    <span>IDR 5jt - 8jt</span>
                </div>
                <button class="w-full mt-6 py-3 border border-blue-600 text-blue-600 font-bold rounded-xl hover:bg-blue-600 hover:text-white transition">Lamar Sekarang</button>
            </div>

            <!-- Job Card 2 -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition group">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 font-bold">T</div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-bold rounded-full">Internship</span>
                </div>
                <h3 class="text-xl font-bold group-hover:text-blue-600 transition">Teknisi Mesin</h3>
                <p class="text-slate-400 text-sm mt-1">PT. Telkom Indonesia</p>
                <div class="mt-6 flex items-center gap-2 text-slate-500 text-sm">
                    <span>📍 Bandung</span>
                    <span>•</span>
                    <span>Uang Saku</span>
                </div>
                <button class="w-full mt-6 py-3 border border-blue-600 text-blue-600 font-bold rounded-xl hover:bg-blue-600 hover:text-white transition">Lamar Sekarang</button>
            </div>

            <!-- Job Card 3 -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition group">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-red-600 font-bold">G</div>
                    <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-bold rounded-full">Full Time</span>
                </div>
                <h3 class="text-xl font-bold group-hover:text-blue-600 transition">UI/UX Designer</h3>
                <p class="text-slate-400 text-sm mt-1">Gojek Indonesia</p>
                <div class="mt-6 flex items-center gap-2 text-slate-500 text-sm">
                    <span>📍 Remote</span>
                    <span>•</span>
                    <span>IDR 7jt - 12jt</span>
                </div>
                <button class="w-full mt-6 py-3 border border-blue-600 text-blue-600 font-bold rounded-xl hover:bg-blue-600 hover:text-white transition">Lamar Sekarang</button>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-12 px-6">
        <div class="container mx-auto flex flex-col md:flex-row justify-between gap-10">
            <div class="md:w-1/3">
                <div class="flex items-center gap-2 text-white mb-6">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-lg">B</div>
                    <span class="text-xl font-bold tracking-tight">BKK<span class="text-blue-400">SMK</span></span>
                </div>
                <p class="text-sm leading-relaxed">Membantu alumni menemukan potensi terbaik mereka dan memfasilitasi industri dalam mendapatkan talenta yang kompeten.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                <div>
                    <h4 class="text-white font-bold mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-blue-400">Lowongan Kerja</a></li>
                        <li><a href="#" class="hover:text-blue-400">Daftar Mitra</a></li>
                        <li><a href="#" class="hover:text-blue-400">Tracer Study</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li>admin@bkksmk.sch.id</li>
                        <li>(021) 1234-5678</li>
                        <li>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="container mx-auto border-t border-slate-800 mt-12 pt-8 text-sm text-center">
            <p>&copy; 2024 BKK SMK Modern. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>