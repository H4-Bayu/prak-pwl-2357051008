<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelas;

class kelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data =[
            'A',
            'B',
            'C',
            'D'
        ];
        foreach($data as $kelas){
            kelas::create([
                'nama_kelas' => $kelas,
            ]);
        }
    }
}
