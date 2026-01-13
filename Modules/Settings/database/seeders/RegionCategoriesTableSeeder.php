<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RegionCategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('region_categories')->delete();
        
        \DB::table('region_categories')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Metropolitan City',
                'short_code' => 'MC',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Sub-Metropolitan City',
                'short_code' => 'SMC',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Municipality',
                'short_code' => 'M',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Rural Municipality',
                'short_code' => 'RM',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
        
        
    }
}