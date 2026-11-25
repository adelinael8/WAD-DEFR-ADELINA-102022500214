<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Alat::insert([
            ['nama_alat'=>'Raket Badminton Yonex','kategori'=>'Raket','kondisi'=>'Baik','stok'=>10,'tarif_sewa'=>15000,'keterangan'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama_alat'=>'Bola Futsal Molten','kategori'=>'Bola','kondisi'=>'Baik','stok'=>5,'tarif_sewa'=>20000,'keterangan'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['nama_alat'=>'Rompi Latihan Orange','kategori'=>'Rompi','kondisi'=>'Rusak Ringan','stok'=>12,'tarif_sewa'=>5000,'keterangan'=>'Jahitan lepas sedikit','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
