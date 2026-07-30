<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Models\Job;
use App\Models\Application;
use App\Models\AlumniProfile;
use App\Models\User;

// 1. Halaman Beranda Publik
Route::get('/', function () {
    $jobs = Job::where('status', 'active')->latest()->paginate(6);
    return view('index', compact('jobs'));
})->name('home');

// 2. Auth Routes (Login, Register & Logout)
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Group Terautentikasi (User Login)
Route::middleware(['auth'])->group(function () {

    // --- ROUTE KHUSUS PELAMAR (ALUMNI & UMUM) ---
    // Melamar Pekerjaan
    Route::post('/jobs/{id}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    
    // Upload Bukti Transfer Administrasi
    Route::post('/applications/{id}/upload-payment', [ApplicationController::class, 'uploadPaymentProof'])->name('applications.uploadPayment');

    // Dashboard Riwayat Lamaran Pelamar
    Route::get('/my-applications', function () {
        $myApplications = Application::with('job')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('alumni.dashboard', compact('myApplications'));
    })->name('alumni.dashboard');

    // Cetak Kartu Peserta Tes Seleksi
    Route::get('/my-applications/{id}/exam-card', function ($id) {
        $app = Application::with(['user.alumniProfile', 'job'])
            ->where('user_id', auth()->id())
            ->where('payment_status', 'paid')
            ->findOrFail($id);

        return view('alumni.exam-card', compact('app'));
    })->name('alumni.examCard');

    // Cetak Kwitansi / Bukti Transaksi Pendaftaran Lunas
    Route::get('/my-applications/{id}/transaction-receipt', function ($id) {
        $app = Application::with(['user.alumniProfile', 'job'])
            ->where('user_id', auth()->id())
            ->where('payment_status', 'paid')
            ->findOrFail($id);

        return view('alumni.transaction-receipt', compact('app'));
    })->name('alumni.transactionReceipt');


    // --- ROUTE KHUSUS ADMIN BKK ---
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard Admin & Ringkasan Statistik
        Route::get('/dashboard', function () {
            $totalJobs = Job::count();
            $totalApplications = Application::count();
            $recentJobs = Job::latest()->take(5)->get();

            $tracerStats = [
                'bekerja'       => AlumniProfile::where('status', 'bekerja')->count(),
                'kuliah'        => AlumniProfile::where('status', 'kuliah')->count(),
                'wirausaha'     => AlumniProfile::where('status', 'wirausaha')->count(),
                'mencari_kerja' => AlumniProfile::where('status', 'mencari_kerja')->count(),
            ];

            return view('admin.dashboard', compact('totalJobs', 'totalApplications', 'recentJobs', 'tracerStats'));
        })->name('dashboard');

        // Route CRUD Lowongan Pekerjaan & Export Excel
        Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{id}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{id}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');
        Route::get('/jobs/{id}/export-excel', [JobController::class, 'exportExcel'])->name('jobs.exportExcel');

        // Route Kelola Pelamar, Verifikasi Pembayaran & Update Hasil Seleksi
        Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::patch('/applications/{id}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
        Route::patch('/applications/{id}/verify-payment', [ApplicationController::class, 'verifyPayment'])->name('applications.verifyPayment');
        Route::patch('/applications/{id}/selection', [ApplicationController::class, 'updateSelection'])->name('applications.updateSelection');

        // Route Data Seluruh Akun Terdaftar & Filter Kandidat
        Route::get('/users', function (\Illuminate\Http\Request $request) {
            $query = User::where('role', 'alumni')->with('alumniProfile');

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($request->filled('category')) {
                $category = $request->input('category');
                $query->whereHas('alumniProfile', function ($q) use ($category) {
                    if ($category === 'umum') {
                        $q->where('status', 'umum');
                    } else {
                        $q->where('status', '!=', 'umum');
                    }
                });
            }

            if ($request->filled('bidang')) {
                $bidang = $request->input('bidang');
                $query->whereHas('alumniProfile', function ($q) use ($bidang) {
                    $q->where('bidang_keahlian', 'like', "%{$bidang}%");
                });
            }

            $users = $query->latest()->paginate(10)->withQueryString();

            return view('admin.users.index', compact('users'));
        })->name('users.index');
    });
});