<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;


class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            $faker = Faker::create('id_ID');
        for ($i = 0; $i < 20; $i++) {
        DB::table('students')->insert([
            'nis' => $faker->unique()->numberBetween(100000000, 999999999),
            'nama' => $faker->name,
            'tanggal_lahir' => $faker->date('Y-m-d'),
            'gender' => $faker->randomElement(['L', 'P']),
            'alamat' => $faker->address,
            'email' => $faker->unique()->safeEmail,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        }
   
    }
}
