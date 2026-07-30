<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function create()
    {
        return view('admin.jobs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'company_name'      => 'required|string|max:255',
            'type'              => 'required|in:Full-time,Internship,Part-time',
            'department_target' => 'nullable|string|max:100',
            'description'       => 'required|string',
            'requirements'      => 'required|string',
            'admin_fee'         => 'required|numeric',
            'bank_info'         => 'required|string',
            'wa_group_link'     => 'nullable|url',
            'test_flow'         => 'nullable|string',
        ]);

        Job::create([
            'title'             => $validated['title'],
            'company_name'      => $validated['company_name'],
            'type'              => $validated['type'],
            'department_target' => $validated['department_target'],
            'description'       => $validated['description'],
            'requirements'      => $validated['requirements'],
            'admin_fee'         => $validated['admin_fee'],
            'bank_info'         => $validated['bank_info'],
            'wa_group_link'     => $validated['wa_group_link'] ?? null,
            'test_flow'         => $validated['test_flow'] ?? null,
            'status'            => 'active',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Lowongan pekerjaan baru berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'company_name'      => 'required|string|max:255',
            'type'              => 'required|in:Full-time,Internship,Part-time',
            'department_target' => 'nullable|string|max:100',
            'status'            => 'required|in:active,closed',
            'description'       => 'required|string',
            'requirements'      => 'required|string',
            'admin_fee'         => 'required|numeric',
            'bank_info'         => 'required|string',
            'wa_group_link'     => 'nullable|url',
            'test_flow'         => 'nullable|string',
        ]);

        $job->update($validated);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Data lowongan pekerjaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }

    public function exportExcel($jobId)
    {
        $job = Job::findOrFail($jobId);
        $applications = \App\Models\Application::with(['user.alumniProfile'])
            ->where('job_id', $jobId)
            ->get();

        $fileName = 'Data_Pelamar_' . \Illuminate\Support\Str::slug($job->title) . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=utf-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($applications) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Nama Lengkap', 'Email', 'No WhatsApp', 'Kategori', 'Tempat Lahir', 
                'Tanggal Lahir', 'Usia (Th)', 'Tinggi (cm)', 'Berat (kg)', 'Asal Sekolah', 
                'Jurusan', 'Alamat Lengkap', 'Status Berkas', 'Status Pembayaran', 'Total Transfer'
            ]);

            foreach ($applications as $app) {
                $profile = $app->user->alumniProfile;
                fputcsv($file, [
                    $app->user->name ?? '-',
                    $app->user->email ?? '-',
                    $profile->no_wa ?? '-',
                    optional($profile)->status === 'umum' ? 'Pelamar Umum' : 'Alumni SMK',
                    optional($profile)->tempat_lahir ?? '-',
                    optional($profile)->tanggal_lahir ?? '-',
                    optional($profile)->usia ?? '-',
                    optional($profile)->tinggi_badan ?? '-',
                    optional($profile)->berat_badan ?? '-',
                    optional($profile)->asal_sekolah ?? '-',
                    optional($profile)->jurusan ?? '-',
                    optional($profile)->alamat ?? '-',
                    strtoupper($app->status_lamaran),
                    strtoupper($app->payment_status),
                    'Rp ' . number_format($app->total_payment, 0, ',', '.')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}