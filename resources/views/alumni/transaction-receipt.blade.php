<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Transaksi Pendaftaran - BKK SMKS PGRI 2 KOTA BARU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 flex justify-center items-center min-h-screen font-sans">

    <div class="bg-white max-w-xl w-full p-8 rounded-3xl border-2 border-slate-900 shadow-2xl relative">
        <!-- Header Kwitansi -->
        <div class="flex justify-between items-center border-b-2 border-slate-900 pb-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">BKK SMKS PGRI 2 KOTA BARU</h2>
                <p class="text-xs text-slate-500 font-medium">KWITANSI / BUKTI TRANSAKSI RESMI</p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-extrabold rounded-full border border-emerald-200">
                    ✅ LUNAS
                </span>
            </div>
        </div>

        <!-- Rincian Transaksi -->
        <div class="space-y-3 text-xs text-slate-700 mb-6">
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">No. Kwitansi:</span>
                <span class="font-mono font-bold text-slate-900">TRX-{{ date('Ymd', strtotime($app->updated_at)) }}-{{ str_pad($app->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Tanggal Konfirmasi:</span>
                <span class="font-semibold text-slate-800">{{ $app->updated_at->format('d F Y, H:i') }} WIB</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Nama Pelamar:</span>
                <span class="font-bold text-slate-900">{{ $app->user->name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Posisi Lowongan:</span>
                <span class="font-bold text-blue-600">{{ $app->job->title }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Perusahaan:</span>
                <span class="font-bold text-slate-800">{{ $app->job->company_name }}</span>
            </div>
        </div>

        <!-- Rincian Nominal Pembayaran -->
        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 mb-6 space-y-2 text-xs">
            <div class="flex justify-between">
                <span>Biaya Administrasi Loker:</span>
                <span class="font-semibold">Rp {{ number_format($app->admin_fee, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-slate-500">
                <span>Kode Unik Verifikasi:</span>
                <span class="font-mono">+ {{ $app->unique_code }}</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-bold text-slate-900">
                <span>Total Transfer Lunas:</span>
                <span class="text-blue-600 font-mono">Rp {{ number_format($app->total_payment, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-[10px] text-slate-400 text-center leading-relaxed">
            <p>Bukti transaksi ini diterbitkan sah oleh Panitia BKK SMKS PGRI 2 Kota Baru sebagai tanda bukti pelunasan biaya administrasi tes seleksi.</p>
        </div>

        <!-- Tombol Print -->
        <div class="mt-6 text-center no-print flex justify-center gap-3">
            <button onclick="window.print()" class="bg-slate-900 text-white text-xs font-bold px-6 py-2.5 rounded-xl hover:bg-slate-800 transition shadow">
                🖨️ Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl hover:bg-slate-300 transition">
                Tutup
            </button>
        </div>
    </div>

</body>
</html>