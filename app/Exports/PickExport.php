<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PickExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithEvents,
    ShouldAutoSize
{
    public function __construct(public $picks) {}

    public function collection()
    {
        return $this->picks;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Waktu',
            'Siswa',
            'Kelas',
            'Orang Tua/Wali',
            'Status Pesan'
        ];
    }

    public function map($pick): array
    {
        return [
            $pick->created_at->format('Y-m-d'),
            $pick->created_at->format('H:i'),
            $pick->student->name,
            $pick->student->class,
            $pick->student->guardiant->name ?? '-',
            $pick->sended ? 'Terkirim' : 'Gagal',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = count($this->picks) + 1;

        // border
        $sheet->getStyle("A1:F{$lastRow}")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // heading style
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ]
        ]);

        // center alignment beberapa kolom
        $sheet->getStyle("A1:B{$lastRow}")->getAlignment()->setHorizontal('center');
        $sheet->getStyle("D1:D{$lastRow}")->getAlignment()->setHorizontal('center');
        $sheet->getStyle("F1:F{$lastRow}")->getAlignment()->setHorizontal('center');

        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // CENTER THE PAGE (PDF)
                $sheet->getPageSetup()->setHorizontalCentered(true);
                $sheet->getPageSetup()->setVerticalCentered(false);

                // MARGIN TIPIS (lebih rapi di PDF)
                $sheet->getPageMargins()->setTop(0.3);
                $sheet->getPageMargins()->setBottom(0.3);
                $sheet->getPageMargins()->setLeft(0.3);
                $sheet->getPageMargins()->setRight(0.3);
            },
        ];
    }
}
