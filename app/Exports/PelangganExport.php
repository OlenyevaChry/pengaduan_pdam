<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PelangganExport implements FromCollection, WithHeadings, WithStyles
{
    /**
     * Ambil data pelanggan
     */
    public function collection()
    {
        return User::whereHas('roles', fn($q) => $q->where('name', 'Pelanggan'))
            ->select('no_pelanggan', 'name', 'email', 'no_telepon', 'alamat')
            ->orderBy('no_pelanggan')
            ->get();
    }

    /**
     * Header kolom
     */
    public function headings(): array
    {
        return [
            'No Pelanggan',
            'Nama Pelanggan',
            'Email',
            'No Telepon',
            'Alamat',
        ];
    }

    /**
     * Styling sheet
     */
    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => 'solid',
                'color' => ['rgb' => 'E9ECEF'],
            ],
        ]);

        $highestRow = $sheet->getHighestRow();

        // Border seluruh tabel
        $sheet->getStyle("A1:E{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => '808080'],
                ]
            ]
        ]);

        // Header rata tengah
        $sheet->getStyle("A1:E1")->getAlignment()->setHorizontal('center');

        // No pelanggan rata tengah
        $sheet->getStyle("A2:A{$highestRow}")->getAlignment()->setHorizontal('center');

        // Alamat: NO WRAP
        $sheet->getStyle("E2:E{$highestRow}")
            ->getAlignment()
            ->setWrapText(false);

        // Semua vertikal tengah
        $sheet->getStyle("A1:E{$highestRow}")
            ->getAlignment()
            ->setVertical('center');

        // Freeze header
        $sheet->freezePane('A2');

        // ==========================================================
        // 🔥 AUTO-WIDTH MANUAL untuk Kolom E (Alamat)
        // ==========================================================

        $column = 'E';
        $maxLength = 0;

        for ($row = 2; $row <= $highestRow; $row++) {
            $value = (string) $sheet->getCell("{$column}{$row}")->getValue();
            $len = strlen($value);

            if ($len > $maxLength) {
                $maxLength = $len;
            }
        }

        // Tambah padding agar tidak terlalu pas
        $adjustedWidth = $maxLength + 10;

        // Set lebar kolom E
        $sheet->getColumnDimension($column)->setWidth($adjustedWidth);

        // Auto-size kolom lain secara normal
        foreach (['A', 'B', 'C', 'D'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }
}
