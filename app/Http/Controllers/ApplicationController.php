<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * Alumni/Umum Melamar Loker & Membuat Kode Unik Pembayaran
     */
    public function store(Request $request, $jobId)
{
    $user = Auth::user();
    $job = Job::findOrFail($jobId);

    $exists = Application::where('job_id', $jobId)->where('user_id', $user->id)->exists();
    if ($exists) {
        return back()->with('error', 'Anda sudah melamar pekerjaan ini.');
    }

    $uniqueCode = rand(100, 999);
    $baseFee = $job->admin_fee ?? 55000; // Membaca biaya dari settingan loker
    $totalPayment = $baseFee + $uniqueCode;

    Application::create([
        'job_id'         => $jobId,
        'user_id'        => $user->id,
        'status_lamaran' => 'pending',
        'admin_fee'      => $baseFee,
        'unique_code'    => $uniqueCode,
        'total_payment'  => $totalPayment,
        'payment_status' => 'unpaid',
    ]);

    return back()->with('success', 'Lamaran berhasil dikirim! Silakan pantau status di menu Status Lamaran Saya.');
}

    public function index()
    {
        $applications = Application::with(['user.alumniProfile', 'job'])->latest()->paginate(10);
        return view('admin.applications.index', compact('applications'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status_lamaran' => 'required|in:pending,disetujui,ditolak']);
        $app = Application::findOrFail($id);
        $app->update(['status_lamaran' => $request->status_lamaran]);

        return back()->with('success', 'Status lamaran berhasil diperbarui!');
    }

    /**
     * Pelamar Mengunggah Bukti Transfer
     */
    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $app = Application::where('user_id', Auth::id())->findOrFail($id);
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $app->update([
            'payment_proof'  => $path,
            'payment_status' => 'pending_verification',
        ]);

        return back()->with('success', 'Bukti transfer berhasil diunggah! Menunggu verifikasi Panitia BKK.');
    }

    /**
     * Admin Konfirmasi Pembayaran & Input Jadwal Tes
     */
    public function verifyPayment(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,pending_verification,paid,rejected',
            'test_schedule'  => 'nullable|string',
        ]);

        $app = Application::findOrFail($id);
        $app->update([
            'payment_status' => $request->payment_status,
            'test_schedule'  => $request->test_schedule,
        ]);

        return back()->with('success', 'Status pembayaran & Jadwal Tes berhasil diperbarui!');
    }

/**
 * Admin Mengupdate Hasil Seleksi & Petunjuk Tahap Selanjutnya
 */
public function updateSelection(Request $request, $id)
{
    $request->validate([
        'selection_stage'  => 'required|string',
        'selection_result' => 'required|in:proses,lulus,tidak_lulus',
        'selection_notes'  => 'nullable|string',
    ]);

    $app = Application::findOrFail($id);
    $app->update([
        'selection_stage'  => $request->selection_stage,
        'selection_result' => $request->selection_result,
        'selection_notes'  => $request->selection_notes,
    ]);

    return back()->with('success', 'Hasil seleksi & petunjuk tes selanjutnya berhasil diperbarui!');
}

}