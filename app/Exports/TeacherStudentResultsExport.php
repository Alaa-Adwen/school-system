<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TeacherStudentResultsExport implements
    FromCollection,
    WithHeadings,
    WithStyles,
    WithColumnWidths,
    WithTitle
{
    protected $results;

    public function __construct($results)
    {
        $this->results = $results;
    }

    public function collection()
    {
        return $this->results->map(function ($r, $i) {
            return [
                '#'               => $i + 1,
                'اسم الطالب'      => $r->studentName,
                'الامتحان'        => $r->exam->title ?? '—',
                'الدرجة'          => $r->total_score,
                'الدرجة الكاملة'  => $r->maxScore,
                'النسبة %'        => $r->percentage . '%',
                'التقدير'         => $r->grade,
                'التاريخ'         => $r->created_at->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return ['#', 'اسم الطالب', 'الامتحان', 'الدرجة', 'الدرجة الكاملة', 'النسبة %', 'التقدير', 'التاريخ'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => '1e3a5f']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 25,
            'C' => 30,
            'D' => 12,
            'E' => 16,
            'F' => 12,
            'G' => 14,
            'H' => 14,
        ];
    }

    public function title(): string
    {
        return 'نتائج الطلاب';
    }
}
