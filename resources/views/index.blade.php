@extends('layouts.app')

@section('title', 'BKK SMKS PGRI 2 KOTA BARU - Hubungkan Masa Depanmu')

@section('content')
    <!-- HERO SECTION -->
    <section class="pt-32 pb-20 px-6">
        <div class="container mx-auto flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2">
                <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold tracking-wide uppercase">Pusat Karier & Alumni</span>
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mt-6">Raih Karier <span class="text-blue-600">Impianmu</span> Sejak Lulus.</h1>
                <p class="text-slate-500 text-lg mt-6 leading-relaxed">Platform Bursa Kerja Khusus untuk menghubungkan talenta terbaik sekolah dengan industri ternama di Indonesia.</p>
                
                <!-- Search Bar Form -->
                <form action="{{ route('home') }}" method="GET" class="mt-10 p-2 bg-white rounded-2xl shadow-xl flex flex-col md:flex-row gap-2 border border-gray-100">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari posisi pekerjaan..." class="flex-1 px-4 py-3 outline-none bg-transparent">
                    <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition">Cari Loker</button>
                </form>
                
                <div class="mt-8 flex items-center gap-4 text-sm text-slate-400 font-medium">
                    <p>Populer:</p>
                    <a href="?search=Programmer" class="px-3 py-1 bg-slate-100 rounded-md hover:bg-blue-50 hover:text-blue-600">Programmer</a>
                    <a href="?search=Teknisi" class="px-3 py-1 bg-slate-100 rounded-md hover:bg-blue-50 hover:text-blue-600">Teknisi</a>
                    <a href="?search=Admin" class="px-3 py-1 bg-slate-100 rounded-md hover:bg-blue-50 hover:text-blue-600">Admin</a>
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
    <section id="lowongan" class="py-20 px-6 container mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold">Lowongan Terbaru</h2>
                <p class="text-slate-500 mt-2">Peluang kerja yang baru saja dipublikasikan.</p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @forelse($jobs as $job)
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition group flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 font-bold">
                                {{ strtoupper(substr($job->company_name, 0, 1)) }}
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-bold rounded-full">
                                {{ $job->type }}
                            </span>
                        </div>
                        <h3 class="text-xl font-bold group-hover:text-blue-600 transition">{{ $job->title }}</h3>
                        <p class="text-slate-400 text-sm mt-1">{{ $job->company_name }}</p>
                        <p class="text-slate-600 text-sm mt-3 line-clamp-2">{{ $job->description }}</p>
                    </div>

                    <div class="mt-6">
                        @auth
                            @if(auth()->user()->role === 'alumni')
                                <button type="button" onclick="document.getElementById('jobModal-{{ $job->id }}').classList.remove('hidden')" class="w-full py-3 border border-blue-600 text-blue-600 font-bold rounded-xl hover:bg-blue-600 hover:text-white transition">
                                    Lamar Sekarang
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block text-center w-full py-3 border border-blue-600 text-blue-600 font-bold rounded-xl hover:bg-blue-600 hover:text-white transition">
                                Masuk untuk Lamar
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Modal Detail Loker & Ketentuan -->
                <div id="jobModal-{{ $job->id }}" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-2xl w-full p-8 max-h-[90vh] overflow-y-auto text-left">
                        <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $job->title }}</h3>
                        <p class="text-slate-500 text-sm font-semibold mb-6">{{ $job->company_name }}</p>

                        <div class="space-y-4 text-sm text-slate-600 mb-8 border-t border-b border-slate-100 py-4">
                            <div>
                                <strong class="text-slate-800 block mb-1">📋 Kualifikasi & Persyaratan:</strong>
                                <p class="whitespace-pre-line">{{ $job->requirements }}</p>
                            </div>
                            <div>
                                <strong class="text-slate-800 block mb-1">🔄 Alur Tes & Ketentuan:</strong>
                                <p class="whitespace-pre-line">{{ $job->test_flow ?? 'Peserta wajib mengikuti seluruh tahapan tes yang ditentukan BKK.' }}</p>
                            </div>
                            <div>
                                <strong class="text-slate-800 block mb-1">💰 Biaya Administrasi Tes:</strong>
                                <p class="text-blue-600 font-bold">Rp {{ number_format($job->admin_fee, 0, ',', '.') }} (+ Kode Unik Transfer)</p>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="document.getElementById('jobModal-{{ $job->id }}').classList.add('hidden')" class="px-5 py-2.5 rounded-xl border text-sm font-semibold">Batal</button>
                            
                            <form action="{{ route('applications.store', $job->id) }}" method="POST" 
                                onsubmit="return confirm('Jika anda melanjutkan untuk melamar ke loker ini, kami pihak BKK SMKS PGRI 2 Kota baru menganggap anda sudah sesuai dengan kualifikasi yang kami cantumkan dan siap menerima konsekuensi jika dikemudian hari mendapatkan hasil yang tidak sesuai harapan dikarenakan ketidaksesuaian dengan kualifikasi yang tertera');">
                                @csrf
                                <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-2.5 rounded-xl text-sm hover:bg-blue-700 transition">
                                    Setuju & Kirim Lamaran
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-dashed border-slate-300">
                    <p class="text-slate-500 font-medium">Belum ada lowongan pekerjaan yang tersedia.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Links -->
        <div class="mt-8">
            {{ $jobs->links() }}
        </div>
    </section>
@endsection