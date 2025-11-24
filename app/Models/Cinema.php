<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;

class Cinema extends Model
{
    //mendataftarkan softdelete
    use softDeletes;

    //mendaftarkan column yg akan diisi oleh pengguna(column)migration selain id dan timestamps
    protected $fillable = ['name', 'location'];

    // karena cinema pegang posisi pertama (one to many: cinema dan schedule)
    // mendaftarkan jenis relasinya
    // nama relasi tunggal/jamak tergantung jenisnya. schedules (many)jamak

    public function schedules(){ 
        //one to many : has Many
        // one to one : has one
        return $this->hasMany(Schedule::class);
    }
}
