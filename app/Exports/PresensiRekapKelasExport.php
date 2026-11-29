<?php

namespace App\Exports;

use App\Models\Kelas;
use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class PresensiRekapKelasExport implements FromArray, WithStyles, WithEvents, WithDrawings
{
    protected $kelas;

    public function __construct(Kelas $kelas)
    {
        $this->kelas = $kelas->load('sections', 'mahasiswa', 'mataKuliah', 'dosen');
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setPath(public_path('images/logo.png'));
        $drawing->setHeight(90);
        $drawing->setCoordinates('A1');

        return $drawing;
    }

    public function array(): array
    {
        $sections = $this->kelas->sections()->orderBy('pertemuan_ke')->get();
        $mahasiswa = $this->kelas->mahasiswa;

        $data = [];

        $data[] = ['', 'UNIVERSITAS PUTRA INDONESIA YPTK PADANG'];
        $data[] = ['', 'FAKULTAS ILMU KOMPUTER'];
        $data[] = ['', 'PROGRAM STUDI TEKNIK INFORMATIKA'];
        $data[] = ['', 'DAFTAR HADIR MAHASISWA'];
        $data[] = ['', '', ''];
        
        $data[] = []; 

        $data[] = ['Mata Kuliah', ': '.$this->kelas->mataKuliah->nama];
        $data[] = ['Semester', ': '.$this->kelas->semester];
        $data[] = ['Tahun Ajaran', ': '.$this->kelas->tahun_ajaran];
        $data[] = ['Nama Dosen', ': '.$this->kelas->dosen->name];
        $data[] = ['', '', ''];
        
        $data[] = []; 

        $header = ['No', 'NOBP', 'Nama'];

        foreach ($sections as $s) {
            $header[] = $s->pertemuan_ke;
        }

        $header[] = 'Hadir';
        $header[] = 'Alpha';
        $header[] = 'Persentase Kehadiran';

        $data[] = $header;

        foreach ($mahasiswa as $i => $mhs) {

            $row = [$i+1, $mhs->username, $mhs->name];

            $hadir = 0;
            $alpha = 0;

            foreach ($sections as $s) {
                $absen = Presensi::where('section_id', $s->id)
                    ->where('mahasiswa_id', $mhs->id)
                    ->first();

                if ($absen && $absen->status === 'H') {
                    $row[] = 'H';
                    $hadir++;
                } else {
                    $row[] = 'A';
                    $alpha++;
                }
            }

            $total = $hadir + $alpha;
            $persen = $total > 0 ? round(($hadir/$total)*100) : 0;

            $row[] = $hadir;
            $row[] = $alpha;
            $row[] = $persen.'%';

            $data[] = $row;
        }

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4);

        $sheet->getPageMargins()->setTop(0.5);
        $sheet->getPageMargins()->setBottom(0.5);
        $sheet->getPageMargins()->setLeft(0.5);
        $sheet->getPageMargins()->setRight(0.5);

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle("A11:{$highestColumn}11")->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->mergeCells("B1:{$highestColumn}1");
                $sheet->mergeCells("B2:{$highestColumn}2");
                $sheet->mergeCells("B3:{$highestColumn}3");
                $sheet->mergeCells("B4:{$highestColumn}4");

                $sheet->getStyle("B1:B4")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("B1")->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle("B2:B3")->getFont()->setBold(true);

                foreach (range('A', $highestColumn) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $sheet->getStyle("B12:B{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('0');

                $sheet->freezePane('A12');

                $sheet->getStyle("A11:{$highestColumn}{$highestRow}")
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                            ],
                        ],
                    ]);

                for ($row = 12; $row <= $highestRow; $row++) {
                    for ($col = 'D'; $col <= $highestColumn; $col++) {

                        $value = $sheet->getCell($col.$row)->getValue();

                        if ($value == 'H') {
                            $sheet->getStyle($col.$row)
                                ->getFill()->setFillType('solid')
                                ->getStartColor()->setARGB('C6EFCE');
                        }

                        if ($value == 'A') {
                            $sheet->getStyle($col.$row)
                                ->getFill()->setFillType('solid')
                                ->getStartColor()->setARGB('FFC7CE');
                        }
                    }
                }

                $lastRow = $highestRow + 3;

                $sheet->setCellValue("{$highestColumn}{$lastRow}", "Padang, ".date('d F Y'));
                $sheet->setCellValue("{$highestColumn}".($lastRow+1), "Dosen Pengampu");
                $sheet->setCellValue("{$highestColumn}".($lastRow+5), $this->kelas->dosen->name);
            }
        ];
    }
}