<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
// class membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
// class membuat td
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class MovieExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Movie::all();//where (actived)
    }

    public function headings(): array
    {
        return ['No', 'Judul', 'durasi', 'Genre', 'Sutradara', 'Usia Minimal', 'poster', 'sipnosis', 'status' ];
    }
    public function map($movie): array
    {
        return [
        ++$this->key,
        $movie->title,
        carbon::parse($movie->$duration)->format('H') . " jam " . Carbon::parse
        ($movie->$duration)->format('i') . " menit",
        $movie->genre,
        $movie->director,
        $movie->age_rating . "+",
        asset('storage') . "/" . $movie->poster,
        $movie->description,
        $movie->actived == 1 ? 'aktif' : 'tidak aktif',
        ];
    }

}

