@extends('layouts.app')

@section('title', 'Daftar Pelamar - Admin BKK')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12 pt-28">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Verifikasi Berkas & Pembayaran Tes</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola status berkas, verifikasi pembayaran, dan update hasil seleksi pelamar.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-slate-900 text-sm font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 text-sm font-medium rounded-2xl border border-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase border-b border-slate-100">
                <tr>
                    <th class="p-4 px-6">Pelamar</th>
                    <th class="p-4 px-6">Lowongan</th>
                    <th class="p-4 px-6">Berkas Awal</th>
                    <th class="p-4 px-6">Tagihan & Bukti Transfer</th>
                    <th class="p-4 px-6">Konfirmasi Bayar & Jadwal</th>
                    <th class="p-4 px-6 border-l border-slate-200">Hasil & Tahapan Seleksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($applications as $app)
                    <tr class="hover:bg-slate-50 transition">
                        <!-- Pelamar -->
                        <td class="p-4 px-6 font-semibold text-slate-800">
                            {{ $app->user->name ?? 'N/A' }}
                            <span class="block text-xs font-normal text-slate-400">{{ $app->user->email ?? '' }}</span>
                        </td>

                        <!-- Lowongan -->
                        <td class="p-4 px-6 text-slate-700 font-medium">{{ $app->job->title ?? 'Lowongan Dihapus' }}</td>

                        <!-- Status Berkas Awal -->
                        <td class="p-4 px-6">
                            <form action="{{ route('admin.applications.updateStatus', $app->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status_lamaran" onchange="this.form.submit()" class="text-xs border border-slate-200 rounded-lg p-1.5 bg-slate-50 font-semibold cursor-pointer">
                                    <option value="pending" {{ $app->status_lamaran === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                    <option value="disetujui" {{ $app->status_lamaran === 'disetujui' ? 'selected' : '' }}>🟢 Disetujui</option>
                                    <option value="ditolak" {{ $app->status_lamaran === 'ditolak' ? 'selected' : '' }}>🔴 Ditolak</option>
                                </select>
                            </form>
                        </td>

                        <!-- Tagihan & Bukti Transfer -->
                        <td class="p-4 px-6">
                            <span class="block text-xs font-bold text-slate-800">Rp {{ number_format($app->total_payment, 0, ',', '.') }}</span>
                            <span class="block text-[10px] text-slate-400">Kode Unik: {{ $app->unique_code }}</span>
                            
                            @if($app->payment_proof)
                                <a href="{{ asset('storage/' . $app->payment_proof) }}" target="_blank" class="inline-block mt-1 text-xs text-blue-600 font-bold hover:underline">
                                    🖼️ Lihat Bukti Transfer
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum Upload</span>
                            @endif
                        </td>

                        <!-- Form Verifikasi Pembayaran -->
                        <td class="p-4 px-6">
                            @if($app->status_lamaran === 'disetujui')
                                <form action="{{ route('admin.applications.verifyPayment', $app->id) }}" method="POST" class="space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    
                                    <select name="payment_status" class="text-xs border border-slate-200 rounded-lg p-1.5 w-full font-semibold">
                                        <option value="unpaid" {{ $app->payment_status === 'unpaid' ? 'selected' : '' }}>🔴 Belum Bayar</option>
                                        <option value="pending_verification" {{ $app->payment_status === 'pending_verification' ? 'selected' : '' }}>⏳ Menunggu Verifikasi</option>
                                        <option value="paid" {{ $app->payment_status === 'paid' ? 'selected' : '' }}>✅ Pembayaran Lunas</option>
                                        <option value="rejected" {{ $app->payment_status === 'rejected' ? 'selected' : '' }}>❌ Pembayaran Ditolak</option>
                                    </select>

                                    <input type="text" name="test_schedule" value="{{ $app->test_schedule }}" placeholder="Input Jadwal & Lokasi Tes" class="text-xs border border-slate-200 rounded-lg p-1.5 w-full">

                                    <button type="submit" onclick="this.innerText='Memproses...'; this.disabled=true; this.form.submit();" class="w-full bg-slate-900 text-white text-xs py-2 rounded-xl font-bold hover:bg-slate-800 transition">
                                        Simpan Verifikasi
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400 italic">Setujui berkas awal dahulu</span>
                            @endif
                        </td>

                        <!-- Form Update Hasil Seleksi -->
                        <td class="p-4 px-6 border-l border-slate-100">
                            <form action="{{ route('admin.applications.updateSelection', $app->id) }}" method="POST" class="space-y-2">
                                @csrf
                                @method('PATCH')
                                
                                <input type="text" name="selection_stage" value="{{ $app->selection_stage ?? 'Tahap 1: Seleksi Berkas' }}" placeholder="Nama Tahap (misal: Tahap 2: Psikotes)" class="text-xs border border-slate-200 rounded-lg p-1.5 w-full font-semibold">

                                <select name="selection_result" class="text-xs border border-slate-200 rounded-lg p-1.5 w-full font-bold">
                                    <option value="proses" {{ $app->selection_result === 'proses' ? 'selected' : '' }}>⏳ Dalam Proses</option>
                                    <option value="lulus" {{ $app->selection_result === 'lulus' ? 'selected' : '' }}>🟢 LULUS</option>
                                    <option value="tidak_lulus" {{ $app->selection_result === 'tidak_lulus' ? 'selected' : '' }}>🔴 TIDAK LULUS</option>
                                </select>

                                <textarea name="selection_notes" rows="2" placeholder="Catatan/Petunjuk Tes Selanjutnya..." class="text-xs border border-slate-200 rounded-lg p-1.5 w-full">{{ $app->selection_notes }}</textarea>

                                <button type="submit" onclick="this.innerText='Memproses...'; this.disabled=true; this.form.submit();" class="w-full bg-blue-600 text-white text-xs py-1.5 rounded-lg font-bold hover:bg-blue-700 transition">
                                    Update Hasil Seleksi
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">Belum ada data pelamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4 border-t border-slate-100">
            {{ $applications->links() }}
        </div>
    </div>
</div>
@endsection