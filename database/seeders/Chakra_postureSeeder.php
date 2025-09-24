<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Chakra_postureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        DB::table('chakra_posture')->insert([
            ['chakra_id' => 1, 'posture_id' => 10], // 
            ['chakra_id' => 7, 'posture_id' => 11], // 
            ['chakra_id' => 6, 'posture_id' => 12], // 
            ['chakra_id' => 3, 'posture_id' => 13], // 
            ['chakra_id' => 2, 'posture_id' => 14], // 
            ['chakra_id' => 3, 'posture_id' => 15], // 
            ['chakra_id' => 3, 'posture_id' => 16], // 
            ['chakra_id' => 7, 'posture_id' => 17], // 
            ['chakra_id' => 4, 'posture_id' => 18], //
            ['chakra_id' => 4, 'posture_id' => 19], // 
            ['chakra_id' => 4, 'posture_id' => 20], //
            ['chakra_id' => 5, 'posture_id' => 20], // 
            ['chakra_id' => 1, 'posture_id' => 21], // 
            ['chakra_id' => 2, 'posture_id' => 22], // 
            ['chakra_id' => 1, 'posture_id' => 23], // 
            ['chakra_id' => 5, 'posture_id' => 24], // 
            ['chakra_id' => 1, 'posture_id' => 25], // 
            ['chakra_id' => 3, 'posture_id' => 26], // 
            ['chakra_id' => 4, 'posture_id' => 27], //
            ['chakra_id' => 2, 'posture_id' => 28], // 
            ['chakra_id' => 2, 'posture_id' => 29], // 
            ['chakra_id' => 3, 'posture_id' => 30], // 
            ['chakra_id' => 6, 'posture_id' => 31], // 
            ['chakra_id' => 6, 'posture_id' => 32], // 
            ['chakra_id' => 1, 'posture_id' => 33], // 
            ['chakra_id' => 2, 'posture_id' => 34], // 
            ['chakra_id' => 6, 'posture_id' => 35], // 
            ['chakra_id' => 3, 'posture_id' => 36], // 
            ['chakra_id' => 5, 'posture_id' => 37], // 
            ['chakra_id' => 5, 'posture_id' => 38], // 
            ['chakra_id' => 3, 'posture_id' => 38], // 
            ['chakra_id' => 5, 'posture_id' => 39], // 
            ['chakra_id' => 6, 'posture_id' => 39], // 
            ['chakra_id' => 1, 'posture_id' => 40], // 
            ['chakra_id' => 7, 'posture_id' => 40], // 
            ['chakra_id' => 4, 'posture_id' => 41], // 
            ['chakra_id' => 6, 'posture_id' => 41], // 
            ['chakra_id' => 4, 'posture_id' => 42], // 
            ['chakra_id' => 6, 'posture_id' => 42], // 
            ['chakra_id' => 4, 'posture_id' => 43], // 
            ['chakra_id' => 6, 'posture_id' => 44], // 
            ['chakra_id' => 7, 'posture_id' => 45], // 
            ['chakra_id' => 7, 'posture_id' => 46], // 
            ['chakra_id' => 7, 'posture_id' => 47], // 
            ['chakra_id' => 6, 'posture_id' => 47], // 
            ['chakra_id' => 1, 'posture_id' => 47], // 
        ]);
    }
}
