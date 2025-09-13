<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 10; $i++) {
            DB::table('teachers')->insert([
                'nip' => $faker->unique()->numberBetween(1000000000000000, 9999999999999999), // 16 digit
                'nama' => $faker->name,
                'bidang_studi' => $faker->randomElement([
                    'Matematika',
                    'Bahasa Indonesia',
                    'Produktif RPL',
                    'Basis Data',
                    'Pendidikan Agama Islam',
                    'Bahasa Inggris',
                    'Olahraga',
                    'Sejarah',
                ]),
                'email' => $faker->unique()->safeEmail,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
