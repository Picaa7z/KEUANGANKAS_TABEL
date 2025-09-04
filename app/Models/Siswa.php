<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = ['nama','nis','jenis_kelamin','alamat'];

    public function kas()
    {
        return $this->hasMany(Kas::class);
    }
}
