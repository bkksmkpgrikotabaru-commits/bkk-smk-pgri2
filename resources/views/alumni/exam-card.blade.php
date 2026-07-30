<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Peserta Tes - BKK SMKS PGRI 2 KOTA BARU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .card-container { border: 2px solid #000 !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 flex justify-center items-center min-h-screen">

    <div class="card-container bg-white max-w-xl w-full p-8 rounded-3xl border-2 border-slate-900 shadow-2xl relative">
        
        <!-- Header Kartu Ujian -->
        <div class="text-center border-b-2 border-slate-900 pb-4 mb-6">
            <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-2 shadow-md">B</div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">BKK SMKS PGRI 2 KOTA BARU</h2>
            <p class="text-xs text-slate-500 font-semibold tracking-wider uppercase mt-0.5">Kartu Tanda Peserta Seleksi Tes Kerja</p>
        </div>

        <!-- Nomor Registrasi & Badge Lunas -->
        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-2xl border border-slate-200 mb-6 text-xs">
            <div>
                <span class="text-slate-400 block text-[10px] uppercase font-bold">No. Registrasi Peserta:</span>
                <span class="font-mono font-bold text-slate-900 text-sm">REG-{{ str_pad($app->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-extrabold rounded-full border border-emerald-200">
                ✅ PEMBAYARAN LUNAS
            </span>
        </div>

        <!-- Detail Data Peserta -->
        <div class="space-y-3 text-xs text-slate-800">
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Nama Lengkap:</span>
                <span class="font-bold text-slate-900 text-sm">{{ $app->user->name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">No. WhatsApp:</span>
                <span class="font-semibold">{{ optional($app->user->alumniProfile)->no_wa ?? '-' }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Asal Sekolah / Jurusan:</span>
                <span class="font-semibold">{{ optional($app->user->alumniProfile)->asal_sekolah ?? '-' }} ({{ optional($app->user->alumniProfile)->jurusan ?? '-' }})</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Posisi Lowongan:</span>
                <span class="font-bold text-blue-600 text-sm">{{ $app->job->title }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-slate-400">Perusahaan Mitra:</span>
                <span class="font-bold text-slate-900">{{ $app->job->company_name }}</span>
            </div>
        </div>

        <!-- Kotak Informasi Jadwal & Lokasi Tes -->
        <div class="bg-blue-50 p-4 rounded-2xl border border-blue-100 mt-6">
            <p class="text-[10px] text-blue-600 font-bold uppercase mb-1">📅 Jadwal & Lokasi Tes Seleksi Resmi:</p>
            <p class="font-mono text-xs text-slate-900 font-bold leading-relaxed whitespace-pre-line">
                {{ $app->test_schedule ?? 'Jadwal tes sedang disusun panitia. Cek berkala di sistem.' }}
            </p>
        </div>

        <!-- Footer Kartu -->
        <div class="mt-8 pt-4 border-t border-slate-200 text-center text-[10px] text-slate-400 leading-relaxed">
            <p><strong>Catatan:</strong> Harap membawa Kartu Ujian ini beserta KTP / Kartu Identitas Asli pada saat mengikuti tes seleksi.</p>
        </div>

        <!-- Tombol Print (Sembunyi saat dicetak) -->
        <div class="mt-6 text-center no-print flex justify-center gap-3">
            <button onclick="window.print()" class="bg-slate-900 text-white text-xs font-bold px-6 py-3 rounded-xl hover:bg-slate-800 transition shadow">
                🖨️ Cetak Kartu / Simpan PDF
            </button>
            <button onclick="window.close()" class="bg-slate-200 text-slate-700 text-xs font-bold px-4 py-3 rounded-xl hover:bg-slate-300 transition">
                Tutup
            </button>
        </div>
    </div>

</body>
</html>