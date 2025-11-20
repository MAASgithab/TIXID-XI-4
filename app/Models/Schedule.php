<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    // memanggi relasi ke tabel cinema (one)
    public function cinema()
    {
        // untuk table memegang FK
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    protected function casts(): array
    {
        return [
            'hours' => 'array',
        ];
    }
}
