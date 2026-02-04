<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Maatwebsite\Excel\Events\AfterSheet;

class PraKrsRekapExport implements FromArray, WithStyles, WithEvents, WithDrawings
{
    protected array $rows;
    protected array $meta;

    public function __construct(array $rows, array $meta)
    {
        $this->rows = $rows;
        $this->meta = $meta;
    }

    public function array(): array
    {
        $data = [];
        // Header rows placeholder (1-7)
        for ($i = 0; $i < 7; $i++) {
            $data[] = [''];
        }
        // Table header row (8)
        $data[] = ['NO', 'KODE', 'MATA KULIAH', 'KELAS', 'PRODI', 'SMT', 'SKS', 'MINAT'];
        // Data rows (from 9)
        foreach ($this->rows as $row) {
            $data[] = $row;
        }
        return $data;
    }

    public function drawings()
    {
        $logoPath = public_path('imageup45/logo_up.png');
        if (!file_exists($logoPath)) {
            return [];
        }

        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('Logo UP45');
        $drawing->setPath($logoPath);
        $drawing->setHeight(70);
        $drawing->setWidth(70);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(5);
        $drawing->setOffsetY(5);

        return [$drawing];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            8 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $namaFakultas = strtoupper((string) ($this->meta['nama_fakultas'] ?? ''));
                $semesterLabel = (string) ($this->meta['semester_label'] ?? '');
                $prodiLabel = (string) ($this->meta['prodi_label'] ?? '');

                // Reserve column A for logo, header text starts from column B
                $sheet->mergeCells('B1:H1');
                $sheet->mergeCells('B2:H2');
                $sheet->mergeCells('B3:H3');
                $sheet->mergeCells('B4:H4');

                $sheet->setCellValue('B1', 'UNIVERSITAS PROKLAMASI 45');
                $sheet->setCellValue('B2', 'FAKULTAS ' . $namaFakultas);
                $sheet->setCellValue('B3', 'Jl. Proklamasi No. 1, Babarsari, Yogyakarta 55281. Telp : (0274) 485517, 485535. Fax : (0274) 486008');
                $sheet->setCellValue('B4', '** LAPORAN PRA KRS **');

                $sheet->setCellValue('A5', 'Semester');
                $sheet->setCellValue('B5', ':');
                $sheet->mergeCells('C5:H5');
                $sheet->setCellValue('C5', $semesterLabel);

                $sheet->setCellValue('A6', 'Program Studi');
                $sheet->setCellValue('B6', ':');
                $sheet->mergeCells('C6:H6');
                $sheet->setCellValue('C6', $prodiLabel);

                $sheet->getStyle('B1:B2')->getFont()->setBold(true)->setSize(20);
                $sheet->getStyle('B4')->getFont()->setBold(true)->setSize(14);

                $sheet->getStyle('B1:B3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('B4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('B3')->getFont()->setSize(10);
                $sheet->getStyle('B3:H3')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('B3')->getAlignment()->setWrapText(true);

                $sheet->getRowDimension(1)->setRowHeight(26);
                $sheet->getRowDimension(2)->setRowHeight(24);
                $sheet->getRowDimension(3)->setRowHeight(22);
                $sheet->getRowDimension(4)->setRowHeight(20);
                $sheet->getRowDimension(5)->setRowHeight(18);
                $sheet->getRowDimension(6)->setRowHeight(18);

                // Column widths: keep logo column fixed, autosize others
                $sheet->getColumnDimension('A')->setWidth(15);
                foreach (range('B', 'H') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $lastRow = 8 + count($this->rows);
                $sheet->getStyle("A8:H{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle("A8:H8")->getFont()->setBold(true);
                $sheet->getStyle("A8:H8")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A9:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B9:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D9:H{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("A1:H{$lastRow}")->getFont()->setName('Courier New')->setSize(11);
                $sheet->getStyle('B1:H4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            },
        ];
    }
}
