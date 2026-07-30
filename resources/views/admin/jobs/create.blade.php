@extends('layouts.app')

@section('title', 'Tambah Lowongan Kerja - Admin BKK')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12 pt-28">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Tambah Lowongan Kerja</h1>
            <p class="text-slate-500 text-sm mt-1">Publikasikan informasi lowongan baru untuk alumni.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-slate-900 text-sm font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
        <form action="{{ route('admin.jobs.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Posisi Pekerjaan <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required value="{{ old('title') }}" placeholder="Contoh: Backend Developer"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Perusahaan / Industri <span class="text-red-500">*</span></label>
                    <input type="text" name="company_name" required value="{{ old('company_name') }}" placeholder="Contoh: PT. Tokopedia"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tipe Pekerjaan <span class="text-red-500">*</span></label>
                    <select name="type" required class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition bg-white">
                        <option value="Full-time">Full-time (Kontrak)</option>
                        <option value="Internship">Internship (Magang)</option>
                        <option value="Part-time">Part-time</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Target Jurusan (Opsional)</label>
                    <input type="text" name="department_target" value="{{ old('department_target') }}" placeholder="Contoh: RPL / TKJ / Otomotif"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Pekerjaan <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" required placeholder="Jelaskan gambaran umum pekerjaan..."
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kualifikasi & Persyaratan <span class="text-red-500">*</span></label>
                <textarea name="requirements" rows="4" required placeholder="Tuliskan syarat usia, keahlian, minimal pendidikan..."
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">{{ old('requirements') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Biaya Administrasi Tes (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="admin_fee" required value="{{ old('admin_fee', 55000) }}" placeholder="55000 atau 57000" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Rekening Tujuan Transfer BKK <span class="text-red-500">*</span></label>
                    <input type="text" name="bank_info" required value="{{ old('bank_info', 'Bank BRI: 1234-01-000000-53-0 a.n BKK SMKS PGRI 2 KOTA BARU') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Link Grup WhatsApp Loker Peserta (Opsional)</label>
                <input type="url" name="wa_group_link" value="{{ old('wa_group_link') }}" placeholder="https://chat.whatsapp.com/..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Alur Tes & Ketentuan Loker</label>
                <textarea name="test_flow" rows="3" placeholder="1. Seleksi Berkas, 2. Tes Psikotes Online, 3. Wawancara HRD..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">{{ old('test_flow') }}</textarea>
            </div>

            <div class="flex justify-end gap-4 pt-4 border-t border-slate-100">
                <button type="submit" class="bg-blue-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    Terbitkan Lowongan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection