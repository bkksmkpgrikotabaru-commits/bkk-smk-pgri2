<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - BKK SMK Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-6">

    <div class="bg-white w-full max-w-md rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <div class="p-8">
            <div class="text-center mb-10">
                <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-3xl mx-auto mb-4 shadow-lg shadow-blue-200">B</div>
                <h2 class="text-2xl font-bold text-slate-800">BKK SMKS PGRI 2 KOTA BARU</h2>
                <p class="text-slate-500 text-sm mt-2">Silakan masuk ke akun BKK Anda</p>
            </div>

            <!-- Pesan Error / Validasi -->
            @if($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-xl text-sm mb-5 border border-red-100">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form Autentikasi Laravel -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@sekolah.sch.id" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>
                <div>
                    <div class="flex justify-between mb-2">
                        <label class="text-sm font-semibold text-slate-700">Password</label>
                        <a href="#" class="text-xs font-semibold text-blue-600 hover:underline">Lupa Password?</a>
                    </div>
                    <input type="password" name="password" required placeholder="••••••••" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition">
                </div>
                
                <div class="flex items-center gap-2 py-2">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="remember" class="text-sm text-slate-600">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" 
                    class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    Masuk Sekarang
                </button>
            </form>

            <p class="text-center text-slate-500 text-sm mt-8">
                Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Daftar</a>
            </p>
        </div>
        
        <div class="bg-slate-50 p-4 text-center border-t border-slate-100">
            <a href="{{ route('home') }}" class="text-slate-500 text-xs hover:text-blue-600 transition">← Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>