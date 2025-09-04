<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kas extends Model
{
    use HasFactory;

    protected $fillable = ['siswa_id','tanggal','jumlah','keterangan'];

    // kasih tau Laravel kalau 'tanggal' adalah tipe date
    protected $casts = [
        'tanggal' => 'date',
    ];

    // atau bisa pakai (lama style)
    // protected $dates = ['tanggal'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
