<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class HasilPerhitunganExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithStyles, 
    WithTitle,
    WithColumnWidths
{
    protected $hasilPerhitungan;
    protected $periode;

    public function __construct($hasilPerhitungan, $periode)
    {
        $this->hasilPerhitungan = $hasilPerhitungan;
        $this->periode = $periode;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->hasilPerhitungan;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'PERINGKAT',
            'NAMA KEPALA KELUARGA',
            'NO. KK',
            'ALAMAT',
            'SKOR AKHIR',
            'STATUS REKOMENDASI',
            'TANGGAL PERHITUNGAN'
        ];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        return [
            $row->peringkat,
            $row->calonPenerima->nama_kepala_keluarga ?? 'N/A',
            $row->calonPenerima->no_kk ?? 'N/A',
            $row->calonPenerima->alamat ?? 'N/A',
            number_format($row->skor_akhir_smart, 3),
            $row->status_rekomendasi,
            \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i')
        ];
    }

    /**
     * @param Worksheet $sheet
     */
    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0066CC']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Tinggi header
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Auto wrap text untuk kolom alamat
        $sheet->getStyle('D')->getAlignment()->setWrapText(true);

        // Border untuk semua data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:G' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ]);

        // Alignment untuk kolom tertentu
        $sheet->getStyle('A2:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E2:E' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F2:F' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G2:G' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Conditional formatting untuk status
        for ($i = 2; $i <= $lastRow; $i++) {
            $status = $sheet->getCell('F' . $i)->getValue();
            
            if ($status === 'Layak') {
                $sheet->getStyle('F' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'D4EDDA']
                    ],
                    'font' => [
                        'color' => ['rgb' => '155724'],
                        'bold' => true
                    ]
                ]);
            } else {
                $sheet->getStyle('F' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F8D7DA']
                    ],
                    'font' => [
                        'color' => ['rgb' => '721C24'],
                        'bold' => true
                    ]
                ]);
            }
        }

        // Highlight top 3
        for ($i = 2; $i <= min(4, $lastRow); $i++) {
            $sheet->getStyle('A' . $i)->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFD700']
                ],
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000']
                ]
            ]);
        }

        return [];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 12,  // Peringkat
            'B' => 30,  // Nama
            'C' => 20,  // No. KK
            'D' => 40,  // Alamat
            'E' => 15,  // Skor
            'F' => 20,  // Status
            'G' => 20,  // Tanggal
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Hasil Perhitungan';
    }
}