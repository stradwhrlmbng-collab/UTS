<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourtSeeder extends Seeder {
    public function run(): void {
        DB::table('courts')->insert([
            ['name' => 'Lapangan 1'],
            ['name' => 'Lapangan 2'],
            ['name' => 'Lapangan 3'],
            ['name' => 'Lapangan 4'],
            ['name' => 'Lapangan 5'],
        ]);
    }
}