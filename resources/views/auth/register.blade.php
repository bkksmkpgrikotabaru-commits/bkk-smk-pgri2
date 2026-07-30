<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelamar - BKK SMKS PGRI 2 KOTA BARU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-6 py-12">

    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-xl overflow-hidden border border-gray-100 p-8">
        <div class="text-center mb-8">
            <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-3 shadow-lg shadow-blue-200">B</div>
            <h2 class="text-2xl font-bold text-slate-800">Registrasi Pelamar Kerja BKK</h2>
            <p class="text-slate-500 text-sm mt-1">Daftar akun untuk Pelamar umum dan Alumni Siswa SMKS PGRI 2 Kota Baru.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm mb-6 border border-red-100">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <!-- Baris 1: Nama & Email -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ahmad Rizky" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="ahmad@gmail.com" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">
                </div>
            </div>

            <!-- Input Tempat & Tanggal Lahir -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Contoh: Kota Baru" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                <!-- Input Usia (Otomatis Terhitung), TB, BB -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- Input Usia (Otomatis Terhitung Tahun & Bulan) -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Usia Presisi (Otomatis) <span class="text-red-500">*</span></label>
                        <input type="text" id="usia" name="usia" value="{{ old('usia') }}" readonly required placeholder="Pilih tanggal lahir" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-100 text-slate-800 font-bold text-sm cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tinggi Badan (cm) <span class="text-red-500">*</span></label>
                        <input type="number" name="tinggi_badan" value="{{ old('tinggi_badan') }}" required placeholder="Contoh: 168" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Berat Badan (kg) <span class="text-red-500">*</span></label>
                        <input type="number" name="berat_badan" value="{{ old('berat_badan') }}" required placeholder="Contoh: 58" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                <!-- Input Asal Sekolah, Jurusan, Alamat -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Asal Sekolah Terakhir <span class="text-red-500">*</span></label>
                        <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required placeholder="Contoh: SMKS PGRI 2 Kota Baru" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Jurusan / Keahlian <span class="text-red-500">*</span></label>
                        <input type="text" name="jurusan" value="{{ old('jurusan') }}" required placeholder="Contoh: Teknik Pemesinan / RPL" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Lengkap Domisili <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" required placeholder="Jl. Raya Utama No. 12, RT 02/05..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">{{ old('alamat') }}</textarea>
                </div>

            <!-- Baris 2: No WA & Kategori Pelamar -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">No. WhatsApp Aktif <span class="text-red-500">*</span></label>
                    <input type="text" name="no_wa" value="{{ old('no_wa') }}" required placeholder="Contoh: 08123456789" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori Pelamar <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm bg-white">
                        <option value="mencari_kerja">Alumni SMKS PGRI 2 - Mencari Kerja</option>
                        <option value="umum">Pelamar Umum (Luar Sekolah)</option>
                        <option value="bekerja">Alumni SMKS PGRI 2 - Bekerja</option>
                        <option value="kuliah">Alumni SMKS PGRI 2 - Kuliah</option>
                        <option value="wirausaha">Alumni SMKS PGRI 2 - Wirausaha</option>
                    </select>
                </div>
            </div>

            <!-- Baris 3: NISN & Tahun Lulus (Khusus Alumni) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">NISN <span class="text-xs font-normal text-slate-400">(Khusus Alumni)</span></label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10" placeholder="Opsional untuk Umum" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun Lulus <span class="text-xs font-normal text-slate-400">(isi hanya tahun)</span></label>
                    <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus') }}" placeholder="Contoh: 2023" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">
                </div>
            </div>

            <!-- Baris 4: Pengalaman Kerja -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Pengalaman Kerja Sebelumnya <span class="text-xs font-normal text-slate-400">(Opsional / Isi "-" jika belum ada)</span>
                </label>
                <textarea name="pengalaman_kerja" rows="2" placeholder="Contoh: PT. Astra International - Staff Operator (1 Tahun) atau Fresh Graduate" 
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">{{ old('pengalaman_kerja') }}</textarea>
            </div>

            <!-- Checkbox Bidang Keahlian / Minat Posisi -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Bidang Keahlian / Minat Posisi <span class="text-xs font-normal text-slate-400">(Bisa centang lebih dari satu)</span>
                </label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs font-medium text-slate-700">
                    <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600">
                        <input type="checkbox" name="bidang_keahlian[]" value="Operator Produksi" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"> Operator Produksi
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600">
                        <input type="checkbox" name="bidang_keahlian[]" value="Staff Administrasi" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"> Staff Administrasi
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600">
                        <input type="checkbox" name="bidang_keahlian[]" value="Teknisi & Maintenance" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"> Teknisi & Maintenance
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600">
                        <input type="checkbox" name="bidang_keahlian[]" value="IT & Web Developer" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"> IT & Web Developer
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600">
                        <input type="checkbox" name="bidang_keahlian[]" value="Quality Control (QC)" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"> Quality Control (QC)
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer hover:text-blue-600">
                        <input type="checkbox" name="bidang_keahlian[]" value="Sales & Marketing" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"> Sales & Marketing
                    </label>
                </div>
            </div>

            <!-- Baris 5: Upload CV PDF -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Unggah CV (PDF, Maks 2MB)</label>
                <input type="file" name="cv" accept=".pdf" 
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm bg-white file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
            </div>

            <!-- Baris 6: Password & Konfirmasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required placeholder="••••••••" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 text-sm">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200 mt-4">
                Daftar
            </button>
        </form>

        <p class="text-center text-slate-500 text-sm mt-6">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk</a>
        </p>
    </div>

    <script>
    // Otomatis kalkulasi Usia (Tahun & Bulan) secara presisi saat Tanggal Lahir dipilih
    document.getElementById('tanggal_lahir').addEventListener('change', function() {
        const birthDate = new Date(this.value);
        if (!isNaN(birthDate)) {
            const today = new Date();
            
            let years = today.getFullYear() - birthDate.getFullYear();
            let months = today.getMonth() - birthDate.getMonth();
            
            if (today.getDate() < birthDate.getDate()) {
                months--;
            }
            
            if (months < 0) {
                years--;
                months += 12;
            }
            
            if (years >= 0 && months >= 0) {
                document.getElementById('usia').value = years + " Tahun " + months + " Bulan";
            } else {
                document.getElementById('usia').value = "Tanggal lahir tidak valid";
            }
        }
    });
</script>

</body>
</html>