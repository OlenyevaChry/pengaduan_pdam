<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapPengaduan6BulanExport implements FromArray, WithHeadings
{
    /**
     * @var array<int, array{0:string,1:int,2:int,3:int,4:int}>
     */
    protected array $rows;

    /**
     * @param array<int, array{0:string,1:int,2:int,3:int,4:int}> $rows
     */
    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return [
            'Bulan',
            'Total',
            'Diterima',
            'Selesai',
            'Ditolak',
        ];
    }
}
