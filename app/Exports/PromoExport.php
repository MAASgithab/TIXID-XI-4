<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::all();
    }

    public function headings(): array
    {
        return ['No', 'Kode Promo', 'Diskon', 'Tipe', 'Berlaku Sampai', 'Status',];
    }

    public function map($promo): array
    {
        return [++$this->key, $promo->promo_code, $promo->discount, $promo->type, $promo->valid_until ? \Carbon\Carbon::parse($promo->valid_until)->format('Y-m-d') : '-', $promo->actived == 1 ? 'aktif' : 'tidak aktif',];
    }
}
