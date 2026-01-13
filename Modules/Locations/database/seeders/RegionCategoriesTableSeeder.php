<?php

namespace Modules\Locations\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('region_categories')->insert([
            [
              "id"=> 1,
              "name"=> "Metropolitan City",
              "short_code"=> "MC"
            ],
            [
              "id"=> 2,
              "name"=> "Sub-Metropolitan City",
              "short_code"=> "SMC"
            ],
            [
              "id"=> 3,
              "name"=> "Municipality",
              "short_code"=> "M"
            ],
            [
              "id"=> 4,
              "name"=> "Rural Municipality",
              "short_code"=> "RM"
            ]
          ]);
    }
}
