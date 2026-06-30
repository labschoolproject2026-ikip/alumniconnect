<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class CvController extends Controller
{
    public function download()
    {
        $user = auth()->user();
        if ($user->student_status !== 'graduated') {
            return redirect('/dashboard')->with('error', 'Fitur CV hanya untuk alumni.');
        }

        // Muat semua relasi yang dipakai CV
        $user->load([
            'profile',
            'class.jurusan',
            'experiences'  => fn ($q) => $q->orderByDesc('is_current')->orderByDesc('start_date'),
            'educations'   => fn ($q) => $q->orderByDesc('is_current')->orderByDesc('end_year'),
            'skills'       => fn ($q) => $q->orderBy('category')->orderBy('name'),
            'achievements' => fn ($q) => $q->orderByDesc('year'),
            'alumniStatuses' => fn ($q) => $q->where('is_active', true)->latest(),
            'alumniStatuses.status',
        ]);

        // Foto: mPDF butuh path absolut filesystem (bukan URL)
        $photoPath = null;
        if ($user->profile && $user->profile->photo) {
            $abs = storage_path('app/public/' . $user->profile->photo);
            if (is_file($abs)) {
                $photoPath = $abs;
            }
        }

        // Kelompokkan keahlian per kategori (kategori kosong → "Lainnya")
        $skillGroups = $user->skills->groupBy(fn ($s) => $s->category ?: 'Lainnya');

        // Status alumni aktif terbaru (Bekerja / Kuliah / Wirausaha / dll.)
        $activeStatus = $user->alumniStatuses->first();

        // Pastikan folder tmp mPDF ada & writable (aman untuk shared hosting)
        $tmp = storage_path('app/mpdf');
        if (! is_dir($tmp)) {
            @mkdir($tmp, 0775, true);
        }

        // Render CV (A4 penuh portrait; sidebar navy mengisi penuh tinggi halaman).
        // Bila isi melebihi satu halaman, mPDF otomatis menambah halaman.
        $html = view('cv.template', [
            'user'         => $user,
            'photoPath'    => $photoPath,
            'skillGroups'  => $skillGroups,
            'activeStatus' => $activeStatus,
        ])->render();

        // Daftarkan font Poppins (taruh file .ttf di storage/fonts/)
        $defaultConfig     = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();

        $mpdf = new Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'margin_left'   => 0,
            'margin_right'  => 0,
            'margin_top'    => 0,
            'margin_bottom' => 0,
            'tempDir'       => $tmp,
            'fontDir'       => array_merge($defaultConfig['fontDir'], [ storage_path('fonts') ]),
            'fontdata'      => $defaultFontConfig['fontdata'] + [
                'poppins' => [
                    'R' => 'Poppins-Regular.ttf',
                    'B' => 'Poppins-SemiBold.ttf',
                ],
            ],
            'default_font'  => 'poppins',
        ]);
        $mpdf->SetTitle('CV - ' . $user->name);
        $mpdf->SetAuthor($user->name);
        $mpdf->WriteHTML($html);

        // Token versi: berubah saat data CV diperbarui, agar HP tidak membuka
        // file PDF lama yang sudah terunduh sebelumnya.
        $ver = collect([
            optional($user->profile)->updated_at,
            $user->experiences->max('updated_at'),
            $user->educations->max('updated_at'),
            $user->skills->max('updated_at'),
            $user->achievements->max('updated_at'),
        ])->filter()->max();
        $verToken = $ver ? $ver->timestamp : time();

        $filename = 'CV_' . preg_replace('/[^A-Za-z0-9]+/', '_', $user->name) . '_' . $verToken . '.pdf';

        // Tampilkan inline di browser; ganti ke Destination::DOWNLOAD bila ingin langsung terunduh
        return response(
            $mpdf->Output($filename, Destination::STRING_RETURN),
            200,
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
                // Cegah browser menampilkan PDF lama dari cache
                'Cache-Control'       => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma'              => 'no-cache',
                'Expires'             => '0',
            ]
        );
    }
}
