@extends('layouts.app')

@section('title', 'Data Akun Pelamar Terdaftar - Admin BKK')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12 pt-28">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Data Akun Pelamar Terdaftar</h1>
            <p class="text-slate-500 text-sm mt-1">Cari dan filter kandidat berdasarkan kategori atau bidang keahlian.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-slate-900 text-sm font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- BAR FORM PENCARIAN & FILTER KANDIDAT -->
    <form action="{{ route('admin.users.index') }}" method="GET" class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row gap-4 items-center">
        <!-- Search Nama / Email -->
        <div class="flex-1 w-full">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pelamar..." 
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
        </div>

        <!-- Filter Kategori -->
        <div class="w-full md:w-48">
            <select name="category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-blue-600">
                <option value="">Semua Kategori</option>
                <option value="alumni" {{ request('category') === 'alumni' ? 'selected' : '' }}>Alumni SMK</option>
                <option value="umum" {{ request('category') === 'umum' ? 'selected' : '' }}>Pelamar Umum</option>
            </select>
        </div>

        <!-- Filter Bidang Keahlian -->
        <div class="w-full md:w-56">
            <select name="bidang" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white outline-none focus:border-blue-600">
                <option value="">Semua Bidang Keahlian</option>
                <option value="Operator Produksi" {{ request('bidang') === 'Operator Produksi' ? 'selected' : '' }}>Operator Produksi</option>
                <option value="Staff Administrasi" {{ request('bidang') === 'Staff Administrasi' ? 'selected' : '' }}>Staff Administrasi</option>
                <option value="Teknisi & Maintenance" {{ request('bidang') === 'Teknisi & Maintenance' ? 'selected' : '' }}>Teknisi & Maintenance</option>
                <option value="IT & Web Developer" {{ request('bidang') === 'IT & Web Developer' ? 'selected' : '' }}>IT & Web Developer</option>
                <option value="Quality Control" {{ request('bidang') === 'Quality Control' ? 'selected' : '' }}>Quality Control</option>
                <option value="Sales & Marketing" {{ request('bidang') === 'Sales & Marketing' ? 'selected' : '' }}>Sales & Marketing</option>
                <option value="Press" {{ request('bidang') === 'Press' ? 'selected' : '' }}>Press</option>
            </select>
        </div>

        <button type="submit" class="w-full md:w-auto bg-blue-600 text-white font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow">
            Filter Kandidat
        </button>
        @if(request()->hasAny(['search', 'category', 'bidang']))
            <a href="{{ route('admin.users.index') }}" class="text-xs text-red-600 hover:underline font-semibold">Reset</a>
        @endif
    </form>

    <!-- TABEL KANDIDAT -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-100">
                <tr>
                    <th class="p-4 px-6">Nama / Email</th>
                    <th class="p-4 px-6">Kategori</th>
                    <th class="p-4 px-6">Bidang Keahlian</th>
                    <th class="p-4 px-6">No. WhatsApp</th>
                    <th class="p-4 px-6">Pengalaman Kerja</th>
                    <th class="p-4 px-6">CV PDF</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($users as $u)
                    @php
                        $waRaw = $u->alumniProfile->no_wa ?? '';
                        $waFormatted = preg_replace('/[^0-9]/', '', $waRaw);
                        if (str_starts_with($waFormatted, '0')) {
                            $waFormatted = '62' . substr($waFormatted, 1);
                        }
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="p-4 px-6 font-semibold text-slate-800">
                            {{ $u->name }}
                            <span class="block text-xs font-normal text-slate-400">{{ $u->email }}</span>
                        </td>
                        <td class="p-4 px-6">
                            @if(optional($u->alumniProfile)->status === 'umum')
                                <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-bold rounded-full">Pelamar Umum</span>
                            @else
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Alumni SMK</span>
                            @endif
                        </td>
                        <td class="p-4 px-6 text-xs text-blue-700 font-medium">
                            {{ $u->alumniProfile->bidang_keahlian ?? '-' }}
                        </td>
                        <td class="p-4 px-6">
                            @if($waFormatted)
                                <a href="https://wa.me/{{ $waFormatted }}?text=Halo%20{{ urlencode($u->name) }},%20kami%20dari%20BKK%20SMKS%20PGRI%202%20Kota%20Baru..." 
                                   target="_blank" 
                                   class="inline-flex items-center gap-1.5 bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition shadow-sm">
                                    💬 {{ $waRaw }}
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum ada WA</span>
                            @endif
                        </td>
                        <td class="p-4 px-6 text-slate-600 text-xs">
                            {{ $u->alumniProfile->pengalaman_kerja ?? 'Fresh Graduate' }}
                        </td>
                        <td class="p-4 px-6">
                            @if(optional($u->alumniProfile)->cv_path)
                                <a href="{{ asset('storage/' . $u->alumniProfile->cv_path) }}" target="_blank" 
                                   class="inline-flex items-center gap-1 text-blue-600 hover:underline text-xs font-semibold">
                                    📄 Lihat CV
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Tidak ada</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">Tidak ada kandidat pelamar yang sesuai dengan pencarian/filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection