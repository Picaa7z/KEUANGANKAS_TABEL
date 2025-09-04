<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kas;
use App\Models\BulanKas;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Siswa dummy
        $siswas = collect([
            ['nama'=>'Alya Putri','nis'=>'N001','jenis_kelamin'=>'P','alamat'=>'Jl. Kenanga 1'],
            ['nama'=>'Bima Saputra','nis'=>'N002','jenis_kelamin'=>'L','alamat'=>'Jl. Melati 3'],
            ['nama'=>'Citra Lestari','nis'=>'N003','jenis_kelamin'=>'P','alamat'=>'Jl. Dahlia 5'],
        ])->map(fn($x)=>Siswa::create($x));

        // Bulan target
        foreach (['2025-07'=>100000,'2025-08'=>120000,'2025-09'=>150000] as $bulan=>$target) {
            BulanKas::create(['bulan'=>$bulan,'jumlah_target'=>$target]);
        }

        // Kas random
        foreach (range(1,15) as $i) {
            Kas::create([
                'siswa_id' => $siswas->random()->id,
                'tanggal' => now()->subDays(rand(0,60))->format('Y-m-d'),
                'jumlah' => [5000,10000,15000,20000][array_rand([1,2,3,4])],
                'keterangan' => 'Setoran mingguan '.Str::upper(Str::random(3))
            ]);
        }
    }
}
