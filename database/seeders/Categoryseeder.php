<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Categoryseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name'=>'Sports','description'=>'All Sport activities'],
            ['name'=>'Adventure','description'=>'All Adventure activities'],
            ['name'=>'Culture','description'=>'All Culture activities'],
        ]);
    }
}
