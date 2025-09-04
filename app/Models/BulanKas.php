<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Kas;

class BulanKas extends Model
{
    use HasFactory;

    protected $table = 'bulan_kas';
    protected $fillable = ['bulan','jumlah_target']; // format bulan disarankan "YYYY-MM"

    // Total kas yang masuk di bulan ini (asumsi format 'YYYY-MM')
    public function getTotalMasukAttribute()
    {
        if (!$this->bulan || strlen($this->bulan) < 7) return 0;
        [$y, $m] = explode('-', $this->bulan);
        return Kas::whereYear('tanggal', $y)
            ->whereMonth('tanggal', $m)
            ->sum('jumlah');
    }

    public function getPersenCapaianAttribute()
    {
        if (!$this->jumlah_target) return 0;
        return min(100, round(($this->total_masuk / $this->jumlah_target) * 100));
    }

    public function getBulanLabelAttribute()
    {
        // tampilkan cantik: 2025-09 -> September 2025
        try {
            $date = \Carbon\Carbon::createFromFormat('Y-m', $this->bulan.'-01');
            return $date->translatedFormat('F Y');
        } catch (\Exception $e) {
            return $this->bulan;
        }
    }
}
