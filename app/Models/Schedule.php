<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softdeletes;

class Schedule extends Model
{
    use softDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];
    // schedule memegang posisi ke dua, panggil relasi dengan belongsTo
    //cinema pegang posisi pertama dan jenis (one) jd gunakan tunggal
    //casts : memastikan format data
    protected function casts() : array
    {
        return [
            //mengubah format json migration hours jd array
            'hours' => 'array'
        ];
    }

    public function cinema(){
        return $this->belongsTo(Cinema::class);
    }

    public function movie(){
        return $this->belongsTo(Movie::class);
    }
}
