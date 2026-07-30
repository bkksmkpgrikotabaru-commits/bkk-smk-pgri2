<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BKK SMK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-100">

    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-slate-900 text-white hidden md:block">
            <div class="p-6">
                <!-- SIDEBAR ADMIN LOGO -->
                    <div class="flex items-center gap-2 mb-10">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-white">B</div>
                        <span class="text-base font-bold tracking-tight text-white">Admin <span class="text-blue-400">BKK PGRI 2</span></span>
                    </div>
                
                <nav class="space-y-4">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 p-3 bg-blue-600 rounded-xl text-white font-medium">
                        <i class="fa-solid fa-chart-pie"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.jobs.create') }}" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition">
                        <i class="fa-solid fa-briefcase"></i> Tambah Lowongan
                    </a>
                    <a href="{{ route('admin.applications.index') }}" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition">
                        <i class="fa-solid fa-users"></i> Data Pelamar
                    </a>
                    <!-- Tambahkan menu ini di Sidebar Admin -->
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 p-3 text-slate-400 hover:text-white transition">
                        <i class="fa-solid fa-address-book"></i> Data Terdaftar
                    </a>
                    <div class="pt-10">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-3 p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition">
                                <i class="fa-solid fa-right-from-bracket"></i> Keluar
                            </button>
                        </form>
                    </div>
                </nav>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1">
            <header class="bg-white p-4 shadow-sm flex justify-between items-center px-8">
                <h2 class="text-xl font-bold text-slate-800">Ringkasan Statistik</h2>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-500 italic">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}</span>
                </div>
            </header>

            <div class="p-8">
                <!-- Grid Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-slate-500 text-sm">Lowongan Aktif</p>
                        <h3 class="text-3xl font-bold text-slate-800 mt-1">{{ $totalJobs ?? 0 }}</h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-slate-500 text-sm">Total Pelamar</p>
                        <h3 class="text-3xl font-bold text-blue-600 mt-1">{{ $totalApplications ?? 0 }}</h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-slate-500 text-sm">Perusahaan Mitra</p>
                        <h3 class="text-3xl font-bold text-slate-800 mt-1">128</h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <p class="text-slate-500 text-sm">Tracer Selesai</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-1">92%</h3>
                    </div>
                </div>

                <!-- Kartu Ringkasan Tracer Study -->
                <div class="mt-8 mb-10 bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <h3 class="font-bold text-slate-800 text-lg mb-4">📊 Statistik Tracer Study Alumni</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-center">
                            <p class="text-xs text-blue-600 font-semibold uppercase">Bekerja</p>
                            <p class="text-2xl font-bold text-blue-900 mt-1">{{ $tracerStats['bekerja'] ?? 0 }} Orang</p>
                        </div>
                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-center">
                            <p class="text-xs text-emerald-600 font-semibold uppercase">Kuliah</p>
                            <p class="text-2xl font-bold text-emerald-900 mt-1">{{ $tracerStats['kuliah'] ?? 0 }} Orang</p>
                        </div>
                        <div class="p-4 rounded-xl bg-amber-50 border border-amber-100 text-center">
                            <p class="text-xs text-amber-600 font-semibold uppercase">Wirausaha</p>
                            <p class="text-2xl font-bold text-amber-900 mt-1">{{ $tracerStats['wirausaha'] ?? 0 }} Orang</p>
                        </div>
                        <div class="p-4 rounded-xl bg-purple-50 border border-purple-100 text-center">
                            <p class="text-xs text-purple-600 font-semibold uppercase">Mencari Kerja</p>
                            <p class="text-2xl font-bold text-purple-900 mt-1">{{ $tracerStats['mencari_kerja'] ?? 0 }} Orang</p>
                        </div>
                    </div>
                </div>

                <!-- Tabel Kelola Lowongan -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 text-lg">Kelola Lowongan Terbaru</h3>
                        <a href="{{ route('admin.jobs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">+ Tambah Loker</a>
                    </div>

                    @if(session('success'))
                        <div class="p-4 bg-emerald-50 text-emerald-700 text-sm font-medium border-b border-emerald-100">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-slate-500 text-sm uppercase">
                            <tr>
                                <th class="p-4 px-6">Posisi Pekerjaan</th>
                                <th class="p-4 px-6">Perusahaan</th>
                                <th class="p-4 px-6">Tipe</th>
                                <th class="p-4 px-6">Status</th>
                                <th class="p-4 px-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentJobs as $job)
                                <tr>
                                    <td class="p-4 px-6 font-medium text-slate-800">{{ $job->title }}</td>
                                    <td class="p-4 px-6 text-slate-600 text-sm">{{ $job->company_name }}</td>
                                    <td class="p-4 px-6 text-slate-600 text-sm">{{ $job->type }}</td>
                                    <td class="p-4 px-6">
                                        @if($job->status === 'active')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Aktif</span>
                                        @else
                                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full">Ditutup</span>
                                        @endif
                                    </td>
                                    <td class="p-4 px-6 flex items-center gap-2">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('admin.jobs.edit', $job->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Lowongan">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Lowongan">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                        <!-- Tombol Download Excel Loker -->
                                            <a href="{{ route('admin.jobs.exportExcel', $job->id) }}" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition text-xs font-bold flex items-center gap-1" title="Download Data Excel">
                                                📊 Export Excel
                                            </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-slate-400">Belum ada data lowongan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>