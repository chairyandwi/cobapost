<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class KhsAllExport implements WithMultipleSheets
{
    protected $sections;

    public function __construct(array $sections)
    {
        $this->sections = $sections;
    }

    public function sheets(): array
    {
        $sheets = [];
        foreach ($this->sections as $section) {
            $title = $section['meta']['semester_label'] ?? 'KHS';
            $sheets[] = new KhsSemesterSheet($section, $title);
        }
        return $sheets;
    }
}
