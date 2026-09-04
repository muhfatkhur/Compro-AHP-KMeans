<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Carbon\Carbon;

class PelangganKuesionerSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $password = Hash::make('123456');

        $jenisKelamin = ['Laki-laki', 'Perempuan'];
        $jenisLayanan = ['Servis berat', 'Servis sedang', 'Servis ringan'];
        $sumberInformasi = ['Lewat Papan Nama', 'Rekomendasi Teman', 'Pencarian Google', 'Sosial Media'];

        for ($i = 0; $i < 50; $i++) {
            $now = Carbon::now();

            $pelangganId = DB::table('pelanggan')->insertGetId([
                'nama_lengkap' => $faker->name(),
                'no_wa' => $faker->unique()->numerify('08##########'),
                'password' => $password,
                'usia' => $faker->numberBetween(18, 65),
                'jenis_kelamin' => $faker->randomElement($jenisKelamin),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('kuesioner')->insert([
                'pelanggan_id' => $pelangganId,
                'frekuensi_servis' => $faker->numberBetween(1, 5),
                'rata_pengeluaran' => $faker->numberBetween(1, 5),
                'skor_kepuasan' => $faker->numberBetween(1, 5),
                'sumber_informasi' => $faker->randomElement($sumberInformasi),
                'jenis_layanan_favorit' => $faker->randomElement($jenisLayanan),
                'cluster' => null,
                'skor_ahp' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}