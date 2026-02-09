<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class KhsSemesterSheet implements FromView, WithDrawings, WithColumnWidths, WithEvents, WithTitle
{
    protected $data;
    protected $title;

    public function __construct(array $data, string $title = 'KHS')
    {
        $this->data = $data;
        $this->title = $title;
    }

    public function view(): View
    {
        return view('Akademik/cetak/cetakkhs_mhs_excel', $this->data);
    }

    public function drawings()
    {
        $logoPath = public_path('imageup45/logo_up.png');
        if (!file_exists($logoPath)) {
            return [];
        }

        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('Logo');
        $drawing->setPath($logoPath);
        $drawing->setHeight(55);
        $drawing->setCoordinates('A1');
        $drawing->setOffsetX(5);
        $drawing->setOffsetY(4);

        return [$drawing];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,
            'B' => 2,
            'C' => 20,
            'D' => 45,
            'E' => 6,
            'F' => 8,
            'G' => 8,
            'H' => 10,
            'I' => 30,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getColumnDimension('A')->setWidth(12);
                $sheet->getColumnDimension('B')->setWidth(2);
                $sheet->getColumnDimension('C')->setAutoSize(true);
                $sheet->getColumnDimension('D')->setAutoSize(true);
                $sheet->getColumnDimension('E')->setAutoSize(true);
                $sheet->getColumnDimension('F')->setAutoSize(true);
                $sheet->getColumnDimension('G')->setAutoSize(true);
                $sheet->getColumnDimension('H')->setAutoSize(true);
                $sheet->getColumnDimension('I')->setAutoSize(true);

                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(3)->setRowHeight(18);
                $sheet->getRowDimension(4)->setRowHeight(10);
                $sheet->getRowDimension(5)->setRowHeight(22);
                $sheet->getRowDimension(6)->setRowHeight(18);
                $sheet->getRowDimension(7)->setRowHeight(10);
                $sheet->getDefaultRowDimension()->setRowHeight(18);

                $sheet->mergeCells('A1:B3');
                $sheet->mergeCells('C1:I1');
                $sheet->mergeCells('C2:I2');
                $sheet->mergeCells('C3:I3');
                $sheet->mergeCells('C5:I5');
                $sheet->mergeCells('C6:I6');

                $sheet->getStyle('C1')->getFont()->setSize(20)->setBold(true);
                $sheet->getStyle('C2')->getFont()->setSize(20);
                $sheet->getStyle('C3')->getFont()->setSize(10);
                $sheet->getStyle('C5')->getFont()->setSize(18)->setBold(true);
                $sheet->getStyle('C6')->getFont()->setSize(12);

                $sheet->getStyle('C1:C3')->getAlignment()->setVertical('center');
                $sheet->getStyle('C5:C6')->getAlignment()->setHorizontal('center');

                $sheet->getStyle('C3:I3')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            },
        ];
    }

    public function title(): string
    {
        $title = trim($this->title);
        $title = str_replace(['\\', '/', '?', '*', '[', ']', ':'], '-', $title);
        $title = trim($title);
        return mb_strlen($title) > 31 ? mb_substr($title, 0, 31) : ($title ?: 'KHS');
    }
}
