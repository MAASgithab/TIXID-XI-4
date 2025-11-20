<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //mendaftarkan SoftDeletes
    use SoftDeletes;
    //mendaftarkan nama colomn yang akan diisi, nama-nama column selain id dan timestamp
    protected $fillable = ['name', 'location'];

    public function schedules()
    {
        // pendefinian relasi one to many / one to one
        return $this->hasMany(Schedule::class);
    }
}
