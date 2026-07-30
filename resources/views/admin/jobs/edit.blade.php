@extends('layouts.app')

@section('title', 'Edit Lowongan Kerja - Admin BKK')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12 pt-28">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Edit Lowongan Kerja</h1>
            <p class="text-slate-500 text-sm mt-1">Perbarui informasi lowongan atau ubah status (Aktif / Ditutup).</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-slate-900 text-sm font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-sm mb-6 border border-red-100">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
        <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT') <!-- Method HTTP PUT untuk update Laravel -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Posisi Pekerjaan <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required value="{{ old('title', $job->title) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Perusahaan <span class="text-red-500">*</span></label>
                    <input type="text" name="company_name" required value="{{ old('company_name', $job->company_name) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tipe Pekerjaan <span class="text-red-500">*</span></label>
                    <select name="type" required class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition bg-white">
                        <option value="Full-time" {{ $job->type === 'Full-time' ? 'selected' : '' }}>Full-time (Kontrak)</option>
                        <option value="Internship" {{ $job->type === 'Internship' ? 'selected' : '' }}>Internship (Magang)</option>
                        <option value="Part-time" {{ $job->type === 'Part-time' ? 'selected' : '' }}>Part-time</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Status Lowongan <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition bg-white font-semibold text-blue-600">
                        <option value="active" {{ $job->status === 'active' ? 'selected' : '' }}>🟢 Aktif (Bisa Dilamar)</option>
                        <option value="closed" {{ $job->status === 'closed' ? 'selected' : '' }}>🔴 Ditutup (Selesai)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Target Jurusan</label>
                    <input type="text" name="department_target" value="{{ old('department_target', $job->department_target) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Pekerjaan <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">{{ old('description', $job->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Persyaratan & Kualifikasi <span class="text-red-500">*</span></label>
                <textarea name="requirements" rows="4" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">{{ old('requirements', $job->requirements) }}</textarea>
            </div>

            <!-- BIAYA, REKENING, LINK WA & ALUR TES (YANG SEBELUMNYA BELUM ADA) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Biaya Administrasi Tes (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="admin_fee" required value="{{ old('admin_fee', $job->admin_fee ?? 55000) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Rekening Tujuan Transfer BKK <span class="text-red-500">*</span></label>
                    <input type="text" name="bank_info" required value="{{ old('bank_info', $job->bank_info ?? 'Bank BRI: 1234-01-000000-53-0 a.n BKK SMKS PGRI 2 KOTA BARU') }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Link Grup WhatsApp Loker Peserta (Opsional)</label>
                <input type="text" name="wa_group_link" value="{{ old('wa_group_link', $job->wa_group_link) }}" placeholder="https://chat.whatsapp.com/..."
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Alur Tes & Ketentuan Loker</label>
                <textarea name="test_flow" rows="3" placeholder="1. Seleksi Berkas, 2. Tes Psikotes Online, 3. Wawancara HRD..."
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">{{ old('test_flow', $job->test_flow) }}</textarea>
            </div>

            <div class="flex justify-end gap-4 pt-4 border-t border-slate-100">
                <button type="submit" class="bg-blue-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection