<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Jurusan;
use App\Models\Angkatan;
use App\Models\Classes;
use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
    // ════════════════════════════════════════════════
    // XLSX BUILDER — Native PHP, no package needed
    // ════════════════════════════════════════════════

    private function buildXlsx(string $sheetName, array $headers, array $rows, array $colWidths = []): string
    {
        // ── Escape XML ──
        $x = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_XML1, 'UTF-8');

        // ── Auto column widths ──
        $widths = [];
        foreach ($headers as $i => $h) {
            $widths[$i] = $colWidths[$i] ?? max(12, mb_strlen($h) + 4);
        }

        // ── Build cols XML ──
        $colsXml = '<cols>';
        foreach ($widths as $i => $w) {
            $col = $i + 1;
            $colsXml .= "<col min=\"{$col}\" max=\"{$col}\" width=\"{$w}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        // ── Build rows XML ──
        $rowsXml  = '';
        $rowNum   = 1;

        // Header row (style 1 = bold dark blue)
        $rowsXml .= "<row r=\"{$rowNum}\" ht=\"20\" customHeight=\"1\">";
        foreach ($headers as $ci => $h) {
            $col    = $this->colLetter($ci);
            $cellRef= "{$col}{$rowNum}";
            $rowsXml .= "<c r=\"{$cellRef}\" t=\"inlineStr\" s=\"1\"><is><t>{$x($h)}</t></is></c>";
        }
        $rowsXml .= '</row>';
        $rowNum++;

        // Data rows
        foreach ($rows as $ri => $row) {
            $style   = ($ri % 2 === 0) ? '2' : '3'; // alternating rows
            $rowsXml .= "<row r=\"{$rowNum}\">";
            foreach ($row as $ci => $val) {
                $col     = $this->colLetter($ci);
                $cellRef = "{$col}{$rowNum}";
                // Number cell (No column = index 0)
                if ($ci === 0 && is_numeric($val)) {
                    $rowsXml .= "<c r=\"{$cellRef}\" s=\"{$style}\"><v>{$x($val)}</v></c>";
                } else {
                    $rowsXml .= "<c r=\"{$cellRef}\" t=\"inlineStr\" s=\"{$style}\"><is><t>{$x($val)}</t></is></c>";
                }
            }
            $rowsXml .= '</row>';
            $rowNum++;
        }

        // ── Styles ──
        $styles = $this->xlsxStyles();

        // ── Full XLSX XML ──
        $sheetXml = <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
           xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheetViews><sheetView tabSelected="1" workbookViewId="0">
    <pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>
  </sheetView></sheetViews>
  {$colsXml}
  <sheetData>{$rowsXml}</sheetData>
  <autoFilter ref="A1:{$this->colLetter(count($headers)-1)}1"/>
</worksheet>
XML;

        // ── Build ZIP (XLSX = ZIP) ──
        $tmpFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new \ZipArchive();
        $zip->open($tmpFile, \ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', $this->contentTypes());
        $zip->addFromString('_rels/.rels', $this->rootRels());
        $zip->addFromString('xl/workbook.xml', $this->workbook($sheetName));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRels());
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0" encoding="UTF-8"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="0" uniqueCount="0"/>');
        $zip->close();

        $content = file_get_contents($tmpFile);
        unlink($tmpFile);
        return $content;
    }

    private function colLetter(int $idx): string
    {
        $letter = '';
        $idx++;
        while ($idx > 0) {
            $idx--;
            $letter = chr(65 + ($idx % 26)) . $letter;
            $idx    = intdiv($idx, 26);
        }
        return $letter;
    }

    private function xlsxResponse(string $filename, string $content): Response
    {
        return response($content, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Content-Length'      => strlen($content),
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    private function xlsxStyles(): string
    {
        return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="3">
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
    <font><sz val="11"/><name val="Calibri"/></font>
  </fonts>
  <fills count="4">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF1E3A5F"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFEEF2F7"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color rgb="FFCDD5DF"/></left>
      <right style="thin"><color rgb="FFCDD5DF"/></right>
      <top style="thin"><color rgb="FFCDD5DF"/></top>
      <bottom style="thin"><color rgb="FFCDD5DF"/></bottom>
    </border>
  </borders>
  <cellStyleXfs count="1">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
  </cellStyleXfs>
  <cellXfs count="4">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1">
      <alignment vertical="center" wrapText="0"/>
    </xf>
    <xf numFmtId="0" fontId="2" fillId="0" borderId="1" xfId="0" applyBorder="1">
      <alignment vertical="center" wrapText="1"/>
    </xf>
    <xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1">
      <alignment vertical="center" wrapText="1"/>
    </xf>
  </cellXfs>
</styleSheet>
XML;
    }

    private function contentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
  <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
</Types>';
    }

    private function rootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
    }

    private function workbook(string $sheetName): string
    {
        $n = htmlspecialchars($sheetName, ENT_XML1, 'UTF-8');
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
          xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets><sheet name="'.$n.'" sheetId="1" r:id="rId1"/></sheets>
</workbook>';
    }

    private function workbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>
</Relationships>';
    }

    // ════════════════════════════════════════════════
    // HALAMAN EKSPOR
    // ════════════════════════════════════════════════

    public function index(Request $r)
    {
        $totalSiswa  = User::where('role','student')->where('student_status','active')->count();
        $totalAlumni = User::where('role','student')->where('student_status','graduated')->count();

        $jurusanList  = Jurusan::orderBy('name')->get();
        $angkatanList = Angkatan::orderByDesc('tahun')->get();
        $classesList  = Classes::orderBy('name')->get();

        $kuesioners = Questionnaire::withCount('questions')
            ->addSelect(DB::raw('(
                SELECT COUNT(DISTINCT qa.user_id)
                FROM questionnaire_answers qa
                INNER JOIN questionnaire_questions qq ON qa.question_id = qq.id
                WHERE qq.questionnaire_id = questionnaires.id
            ) as responden_count'))
            ->orderByDesc('created_at')
            ->get();

        return view('admin.export', compact(
            'totalSiswa','totalAlumni','kuesioners',
            'jurusanList','angkatanList','classesList'
        ));
    }

    /**
     * Kembalikan array label filter yang dipakai untuk nama file & tampilan.
     * Semua opsional: kosong = semua data.
     */
    private function exportFilterLabels(Request $r): array
    {
        $jurusanId = $r->filled('jurusan_id') ? (int) $r->jurusan_id : null;
        $kelasId   = $r->filled('classes_id') ? (int) $r->classes_id : null;
        $angkatanId = $r->filled('angkatan_id') ? (int) $r->angkatan_id : null;

        return [
            'jurusan'  => $jurusanId ? optional(Jurusan::find($jurusanId))->name : null,
            'kelas'    => $kelasId   ? optional(Classes::find($kelasId))->name : null,
            'angkatan' => $angkatanId ? optional(Angkatan::find($angkatanId))->tahun : null,
        ];
    }

    private function exportFilename(string $prefix, array $filter): string
    {
        $parts = [$prefix];
        foreach ($filter as $v) {
            if ($v) {
                $parts[] = preg_replace('/[^A-Za-z0-9]+/', '_', (string) $v);
            }
        }
        $parts[] = date('Ymd');
        return implode('_', $parts).'.xlsx';
    }

    /**
     * Jika ada filter yang diisi tapi hasil query 0 baris, redirect balik
     * dengan pesan error. Jika tidak ada filter (unduh semua), lanjut
     * meski kosong — ekspor tetap sah.
     */
    private function assertFilterHasResults(int $count, Request $r): void
    {
        if ($count === 0 && ($r->filled('jurusan_id') || $r->filled('classes_id') || $r->filled('angkatan_id'))) {
            $filterDesc = [];
            if ($r->filled('classes_id')) {
                $filterDesc[] = 'kelas: ' . optional(Classes::find($r->classes_id))->name;
            }
            if (! $r->filled('classes_id')) {
                if ($r->filled('jurusan_id'))  $filterDesc[] = 'jurusan: ' . optional(Jurusan::find($r->jurusan_id))->name;
                if ($r->filled('angkatan_id')) $filterDesc[] = 'angkatan: ' . optional(Angkatan::find($r->angkatan_id))->tahun;
            }
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                back()->with('error', 'Tidak ada data untuk filter ' . implode(', ', $filterDesc) . '. Coba pilih filter lain atau unduh tanpa filter.')
            );
        }
    }

    // ════════════════════════════════════════════════
    // EKSPOR SISWA AKTIF
    // ════════════════════════════════════════════════

    public function exportSiswa(Request $r): Response
    {
        $headers   = ['No','Nama Lengkap','Email','Jurusan','Angkatan','Kelas','Tanggal Daftar'];
        $colWidths = [5, 30, 32, 28, 12, 15, 18];

        $filter = $this->exportFilterLabels($r);

        $rows = User::with('class.jurusan','class.angkatan')
            ->where('role','student')
            ->where('student_status','active')
            ->when($r->filled('classes_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('id', $r->classes_id)))
            ->when(! $r->filled('classes_id') && $r->filled('jurusan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('jurusan_id', $r->jurusan_id)))
            ->when(! $r->filled('classes_id') && $r->filled('angkatan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('angkatan_id', $r->angkatan_id)))
            ->orderBy('name')
            ->get();

        $this->assertFilterHasResults($rows->count(), $r);

        $exportRows = [];
        $no = 1;
        $rows->each(function($u) use (&$exportRows, &$no) {
            $exportRows[] = [
                $no++,
                $u->name,
                $u->email,
                $u->class->jurusan->name ?? '-',
                $u->class->angkatan->tahun ?? '-',
                $u->class->name ?? '-',
                $u->created_at->format('d/m/Y'),
            ];
        });

        return $this->xlsxResponse(
            $this->exportFilename('Data_Siswa_Aktif', $filter),
            $this->buildXlsx('Siswa Aktif', $headers, $exportRows, $colWidths)
        );
    }

    // ════════════════════════════════════════════════
    // EKSPOR ALUMNI
    // ════════════════════════════════════════════════

    public function exportAlumni(Request $r): Response
    {
        $headers = [
            'No','Nama Lengkap','Email','Jurusan','Angkatan','Kelas',
            'Status Alumni','Tanggal Lulus',
            'Pengalaman Kerja','Pendidikan Lanjutan',
        ];
        $colWidths = [5, 30, 32, 28, 12, 15, 20, 16, 40, 40];

        $filter = $this->exportFilterLabels($r);

        $users = User::with([
            'class.jurusan','class.angkatan',
            'alumniStatuses' => fn($q) => $q->where('is_active',true),
            'alumniStatuses.status',
            'experiences',
            'educations',
        ])
        ->where('role','student')
        ->where('student_status','graduated')
        ->when($r->filled('classes_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('id', $r->classes_id)))
        ->when(! $r->filled('classes_id') && $r->filled('jurusan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('jurusan_id', $r->jurusan_id)))
        ->when(! $r->filled('classes_id') && $r->filled('angkatan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('angkatan_id', $r->angkatan_id)))
        ->orderBy('name')
        ->get();

        $this->assertFilterHasResults($users->count(), $r);

        $exportRows = [];
        $no = 1;
        $users->each(function($u) use (&$exportRows, &$no) {
            $statuses = $u->alumniStatuses->map(function($as) {
                return $as->status->name === 'Lainnya' && $as->custom_status
                    ? $as->custom_status : $as->status->name;
            })->join(', ');

            $exp = $u->experiences->map(fn($e) =>
                $e->title.' di '.$e->company.($e->is_current ? ' (sekarang)':'')
            )->join(' | ');

            $edu = $u->educations->map(fn($e) =>
                $e->degree.' '.$e->major.' - '.$e->institution
            )->join(' | ');

            $exportRows[] = [
                $no++, $u->name, $u->email,
                $u->class->jurusan->name ?? '-',
                $u->class->angkatan->tahun ?? '-',
                $u->class->name ?? '-',
                $statuses ?: '-',
                $u->graduated_at ? date('d/m/Y', strtotime($u->graduated_at)) : '-',
                $exp ?: '-',
                $edu ?: '-',
            ];
        });

        return $this->xlsxResponse(
            $this->exportFilename('Data_Alumni', $filter),
            $this->buildXlsx('Data Alumni', $headers, $exportRows, $colWidths)
        );
    }

    // ════════════════════════════════════════════════
    // EKSPOR HASIL KUESIONER
    // ════════════════════════════════════════════════

    // ═════════════════════════════════════════════════
    // COUNT DATA UNTUK FILTER (AJAX)
    // ═════════════════════════════════════════════════

    public function countSiswa(Request $r): \Illuminate\Http\JsonResponse
    {
        $count = User::where('role','student')
            ->where('student_status','active')
            ->when($r->filled('classes_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('id', $r->classes_id)))
            ->when(! $r->filled('classes_id') && $r->filled('jurusan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('jurusan_id', $r->jurusan_id)))
            ->when(! $r->filled('classes_id') && $r->filled('angkatan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('angkatan_id', $r->angkatan_id)))
            ->count();
        return response()->json(['count' => $count]);
    }

    public function countAlumni(Request $r): \Illuminate\Http\JsonResponse
    {
        $count = User::where('role','student')
            ->where('student_status','graduated')
            ->when($r->filled('classes_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('id', $r->classes_id)))
            ->when(! $r->filled('classes_id') && $r->filled('jurusan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('jurusan_id', $r->jurusan_id)))
            ->when(! $r->filled('classes_id') && $r->filled('angkatan_id'), fn($q) => $q->whereHas('class', fn($c) => $c->where('angkatan_id', $r->angkatan_id)))
            ->count();
        return response()->json(['count' => $count]);
    }

    // ══════════════════════════════════════════════════
    // EKSPOR HASIL KUESIONER
    // ══════════════════════════════════════════════════

    public function exportKuesioner(int $id): Response
    {
        $q = Questionnaire::with(['questions.options'])->findOrFail($id);
        $questionIds = $q->questions->pluck('id');

        $filename = 'Hasil_Kuesioner_'
            .preg_replace('/[^a-zA-Z0-9_]/', '_', $q->title)
            .'_'.date('Ymd').'.xlsx';

        $baseHeaders   = ['No','Nama Alumni','Email','Jurusan','Angkatan','Tanggal Mengisi'];
        $baseWidths    = [5, 30, 32, 28, 12, 18];
        $qHeaders      = $q->questions->values()->map(
            fn($quest,$i) => 'P'.($i+1).': '.mb_substr($quest->question,0,50)
        )->toArray();
        $qWidths = array_fill(0, count($qHeaders), 35);

        $headers   = array_merge($baseHeaders, $qHeaders);
        $colWidths = array_merge($baseWidths, $qWidths);

        $responderIds = QuestionnaireAnswer::whereIn('question_id', $questionIds)
            ->distinct()->pluck('user_id');

        $rows = [];
        $no   = 1;

        User::with('class.jurusan','class.angkatan')
            ->whereIn('id', $responderIds)
            ->orderBy('name')
            ->get()
            ->each(function($user) use (&$rows, &$no, $q, $questionIds) {
                $tgl = QuestionnaireAnswer::whereIn('question_id', $questionIds)
                    ->where('user_id', $user->id)->latest()->value('created_at');

                $row = [
                    $no++, $user->name, $user->email,
                    $user->class->jurusan->name ?? '-',
                    $user->class->angkatan->tahun ?? '-',
                    $tgl ? date('d/m/Y', strtotime($tgl)) : '-',
                ];

                foreach ($q->questions as $quest) {
                    // Pilihan ganda: gabungkan semua opsi yang dipilih
                    $ans = QuestionnaireAnswer::with('option')
                        ->where('question_id', $quest->id)
                        ->where('user_id', $user->id)->orderBy('option_id')->get();
                    $isi = $quest->type === 'text'
                        ? $ans->pluck('answer_text')->filter()->implode(', ')
                        : $ans->map(fn ($a) => $a->option?->option_text)->filter()->implode(', ');
                    $row[] = $isi !== '' ? $isi : '-';
                }

                $rows[] = $row;
            });

        return $this->xlsxResponse($filename, $this->buildXlsx('Hasil Kuesioner', $headers, $rows, $colWidths));
    }
}
