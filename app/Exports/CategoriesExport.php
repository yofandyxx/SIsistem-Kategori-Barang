<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CategoriesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Category::all();
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Kategori',
            'Deskripsi',
            'Status',
            'Tanggal Dibuat',
        ];
    }

    public function map($category): array
    {
        return [
            $category->code,
            $category->name,
            $category->description,
            $category->status == 'active' ? 'Aktif' : 'Non-Aktif',
            $category->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}