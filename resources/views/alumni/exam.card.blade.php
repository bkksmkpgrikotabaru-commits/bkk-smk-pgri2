<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Peserta Tes - BKK SMKS PGRI 2 KOTA BARU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 flex justify-center items-center min-h-screen">

    <div class="bg-white max-w-xl w-full p-8 rounded-3xl border-2 border-slate-900 shadow-xl relative">
        <!-- Header Kartu -->
        <div class="text-center border-b-2 border-slate-900 pb-4 mb-6">
            <h2 class="text-xl font-bold tracking-tight text-slate-900">BKK SMKS PGRI 2 KOTA BARU</h2>
            <p class="text-xs text-slate-600">KARTU TANDA PESERTA SELEKSI TES KERJA</p>
        </div>

        <!-- Detail Peserta -->
        <div class="space-y-3 text-sm text-slate-800">
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">No. Registrasi:</span>
                <span class="font-mono font-bold">REG-{{ str_pad($app->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">Nama Lengkap:</span>
                <span class="font-bold">{{ $app->user->name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">Lowongan Ditempuh:</span>
                <span class="font-bold text-blue-600">{{ $app->job->title }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">Perusahaan:</span>
                <span class="font-bold">{{ $app->job->company_name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-500">Status Pembayaran:</span>
                <span class="font-bold text-emerald-600">LUNAS (Rp {{ number_format($app->total_payment, 0, ',', '.') }})</span>
            </div>
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mt-4">
                <p class="text-xs text-slate-500 font-bold uppercase mb-1">📅 Jadwal & Lokasi Tes:</p>
                <p class="font-mono text-sm text-slate-900 font-semibold">{{ $app->test_schedule ?? 'Lihat informasi dari panitia' }}</p>
            </div>
        </div>

        <!-- Footer Kartu -->
        <div class="mt-8 pt-4 border-t border-slate-200 text-center text-[10px] text-slate-400">
            <p>Harap membawa kartu ujian ini beserta KTP/Kartu Pelajar saat tes berlangsung.</p>
        </div>

        <!-- Tombol Print -->
        <div class="mt-6 text-center no-print">
            <button onclick="window.print()" class="bg-slate-900 text-white text-xs font-bold px-6 py-3 rounded-xl hover:bg-slate-800 transition shadow">
                🖨️ Cetak / Simpan PDF
            </button>
        </div>
    </div>

</body>
</html>