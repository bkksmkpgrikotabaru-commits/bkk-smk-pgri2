@extends('layouts.app')

@section('title', 'Riwayat Lamaran & Pembayaran')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-12 pt-28">
    <h1 class="text-3xl font-bold text-slate-900 mb-2">Riwayat Lamaran & Pembayaran</h1>
    <p class="text-slate-500 text-sm mb-8">Pantau status lamaran, lakukan pembayaran administrasi, dan lihat hasil seleksi tes.</p>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 text-sm font-medium rounded-2xl border border-emerald-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">
        @forelse($myApplications as $app)
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-200">
                <div class="flex flex-col md:flex-row justify-between md:items-center border-b border-slate-100 pb-4 mb-4 gap-2">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">{{ $app->job->title ?? 'Lowongan Dihapus' }}</h3>
                        <p class="text-slate-500 text-sm font-medium">{{ $app->job->company_name ?? '-' }}</p>
                    </div>
                    <div>
                        @if($app->status_lamaran === 'disetujui')
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">🟢 Berkas Disetujui</span>
                        @elseif($app->status_lamaran === 'ditolak')
                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full">🔴 Berkas Belum Sesuai</span>
                        @else
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">⏳ Menunggu Verifikasi Berkas</span>
                        @endif
                    </div>
                </div>

                <!-- INSTRUKSI PEMBAYARAN JIKA BERKAS DISETUJUI -->
                @if($app->status_lamaran === 'disetujui')
                    <div class="bg-blue-50/50 rounded-2xl p-5 border border-blue-100 mb-4">
                        <h4 class="font-bold text-blue-900 mb-2 text-sm">💳 Instruksi Pembayaran Administrasi Tes</h4>
                        
                        <div class="text-xs text-slate-600 space-y-1 mb-4">
                            <p>Silakan transfer biaya tes administrasi sebesar persis nominal di bawah ini:</p>
                            <div class="bg-white p-3 rounded-xl border border-blue-200 inline-block text-slate-900 font-mono text-sm mt-1">
                                Total Bayar: <strong class="text-blue-600 text-lg">Rp {{ number_format($app->total_payment, 0, ',', '.') }}</strong>
                                <span class="block text-xs text-slate-400 font-sans mt-0.5">(Termasuk Kode Unik: {{ $app->unique_code }})</span>
                            </div>
                            <p class="pt-2"><strong>Rekening Tujuan:</strong> {{ $app->job->bank_info ?? 'Bank BRI: 1234-01-000000-53-0 a.n BKK SMKS PGRI 2 KOTA BARU' }}</p>
                        </div>

                        <!-- STATUS PEMBAYARAN & UNGGAH BUKTI -->
                        @if($app->payment_status === 'unpaid' || $app->payment_status === 'rejected')
                            @if($app->payment_status === 'rejected')
                                <p class="text-xs text-red-600 font-bold mb-2">❌ Bukti transfer sebelumnya ditolak panitia. Silakan upload ulang bukti yang valid.</p>
                            @endif
                            <form action="{{ route('applications.uploadPayment', $app->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 items-center">
                                @csrf
                                <input type="file" name="payment_proof" accept="image/*,.pdf" required class="w-full text-xs bg-white p-2 rounded-xl border border-slate-300">
                                <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white font-bold px-5 py-2.5 rounded-xl text-xs hover:bg-blue-700 transition whitespace-nowrap">
                                    Upload Bukti Transfer
                                </button>
                            </form>
                        @elseif($app->payment_status === 'pending_verification')
                            <div class="bg-amber-100 text-amber-800 text-xs p-3 rounded-xl font-semibold flex items-center gap-2">
                                ⏳ Bukti transfer telah terkirim. Menunggu konfirmasi pembayaran oleh Panitia BKK.
                            </div>
                        @elseif($app->payment_status === 'paid')
                            <div class="bg-emerald-100 text-emerald-900 p-5 rounded-2xl border border-emerald-200 space-y-3">
                                <p class="text-sm font-bold">✅ Pembayaran Lunas & Terkonfirmasi!</p>
                                <p class="text-xs"><strong>📅 Jadwal & Lokasi Tes:</strong> {{ $app->test_schedule ?? 'Jadwal tes sedang disusun panitia.' }}</p>
                                
                                <div class="flex flex-wrap gap-3 pt-2">
                                    <!-- Tombol Cetak Bukti Transaksi -->
                                    <a href="{{ route('alumni.transactionReceipt', $app->id) }}" target="_blank" class="bg-blue-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-blue-700 transition inline-flex items-center gap-1.5 shadow">
                                        📄 Cetak Bukti Transaksi
                                    </a>

                                    <!-- Tombol Cetak Kartu Ujian -->
                                    <a href="{{ route('alumni.examCard', $app->id) }}" target="_blank" class="bg-slate-900 text-white text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-slate-800 transition inline-flex items-center gap-1.5 shadow">
                                        🖨️ Cetak Kartu Peserta Tes
                                    </a>

                                    <!-- Tombol Masuk Grup WA Loker -->
                                    @if(optional($app->job)->wa_group_link)
                                        <a href="{{ $app->job->wa_group_link }}" target="_blank" class="bg-emerald-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-emerald-700 transition inline-flex items-center gap-1.5 shadow">
                                            💬 Masuk Grup WA Loker Peserta
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- TOMBOL CEK HASIL & TAHAPAN SELEKSI -->
                <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-3 justify-between items-center">
                    <div class="text-xs">
                        <span class="text-slate-400">Tahapan Saat Ini:</span>
                        <strong class="text-slate-800 ml-1">{{ $app->selection_stage ?? 'Tahap 1: Seleksi Berkas' }}</strong>
                    </div>

                    <button type="button" onclick="document.getElementById('selectionModal-{{ $app->id }}').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow flex items-center gap-1.5">
                        🏆 Cek Hasil & Tahapan Seleksi
                    </button>
                </div>

                <!-- MODAL POP-UP PENGUMUMAN HASIL SELEKSI -->
                <div id="selectionModal-{{ $app->id }}" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
                    <div class="bg-white rounded-3xl max-w-xl w-full p-8 shadow-2xl relative text-left">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold text-slate-900">Hasil & Tahapan Seleksi</h3>
                            <p class="text-slate-500 text-xs mt-1">{{ $app->job->title ?? '-' }} - {{ $app->job->company_name ?? '-' }}</p>
                        </div>

                        <!-- BADGE STATUS KELULUSAN -->
                        <div class="mb-6 text-center">
                            @if($app->selection_result === 'lulus')
                                <div class="bg-emerald-100 border border-emerald-200 text-emerald-900 p-4 rounded-2xl">
                                    <p class="text-2xl mb-1">🎉</p>
                                    <h4 class="text-lg font-bold text-emerald-800">SELAMAT! ANDA LULUS</h4>
                                    <p class="text-xs text-emerald-700 mt-0.5">Anda dinyatakan berhak melanjutkan ke tahapan tes berikutnya.</p>
                                </div>
                            @elseif($app->selection_result === 'tidak_lulus')
                                <div class="bg-red-100 border border-red-200 text-red-900 p-4 rounded-2xl">
                                    <p class="text-2xl mb-1">😔</p>
                                    <h4 class="text-lg font-bold text-red-800">MOHON MAAF, BELUM LULUS</h4>
                                    <p class="text-xs text-red-700 mt-0.5">Terima kasih atas partisipasi Anda. Jangan berkecil hati dan tetap semangat mencoba lowongan lain!</p>
                                </div>
                            @else
                                <div class="bg-amber-100 border border-amber-200 text-amber-900 p-4 rounded-2xl">
                                    <p class="text-2xl mb-1">⏳</p>
                                    <h4 class="text-lg font-bold text-amber-800">DALAM PROSES PENILAIAN</h4>
                                    <p class="text-xs text-amber-700 mt-0.5">Panitia BKK sedang memeriksa berkas/hasil tes Anda. Cek halaman ini secara berkala.</p>
                                </div>
                            @endif
                        </div>

                        <!-- INFORMASI LENGKAP TES SELANJUTNYA -->
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200 text-xs text-slate-700 space-y-3 mb-6">
                            <div>
                                <span class="text-slate-400 block mb-0.5 font-semibold uppercase">Tahapan Seleksi Saat Ini:</span>
                                <strong class="text-slate-900 text-sm font-bold">{{ $app->selection_stage }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block mb-1 font-semibold uppercase">Informasi & Petunjuk Lengkap Tes:</span>
                                <p class="text-slate-800 bg-white p-3 rounded-xl border border-slate-200 whitespace-pre-line text-xs font-mono leading-relaxed">
                                    {{ $app->selection_notes ?? 'Belum ada catatan khusus dari panitia.' }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="button" onclick="document.getElementById('selectionModal-{{ $app->id }}').classList.add('hidden')" class="bg-slate-900 text-white font-bold text-xs px-6 py-2.5 rounded-xl hover:bg-slate-800 transition">
                                Tutup Pengumuman
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="bg-white p-12 text-center rounded-3xl border border-slate-200 text-slate-400">
                Anda belum mengajukan lamaran pekerjaan.
            </div>
        @endforelse
    </div>
</div>
@endsection