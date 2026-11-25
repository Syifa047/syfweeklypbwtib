<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mahasiswas')->insert(
            [
                'nama' => 'Syifa maulida',
                'nim' => 123345886,
                'prodi' => 'TI',
                'email' => 'syffh@gmail',
                'nohp' => 629987655746,
                'foto' => 'foto/syiga.jpg'
            ]
        );

        Mahasiswa::create([

            'nama' => 'maulida',
            'nim' => 1233999,
            'prodi' => 'TI',
            'email' => 'sffh@gmail',
            'nohp' => 629987658999,
            'foto' => 'foto/smau.jpg'

        ]);
    }
}
