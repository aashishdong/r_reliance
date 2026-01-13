<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class GeneralSettingsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('general_settings')->delete();
        
        \DB::table('general_settings')->insert(array (
            0 => 
            array (
                'id' => 11,
                'name' => 'title',
                'value' => NULL,
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 06:58:50',
            ),
            1 => 
            array (
                'id' => 12,
                'name' => 'email',
                'value' => 'info@reliancepublicationhouse.com',
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 07:06:38',
            ),
            2 => 
            array (
                'id' => 13,
                'name' => 'address',
                'value' => 'ktm',
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 07:15:58',
            ),
            3 => 
            array (
                'id' => 14,
                'name' => 'opening_hrs',
                'value' => '9 aM - 5 pM',
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 07:06:38',
            ),
            4 => 
            array (
                'id' => 16,
                'name' => 'phone_number',
                'value' => '9851037627',
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 07:06:38',
            ),
            5 => 
            array (
                'id' => 17,
                'name' => 'facebook_url',
                'value' => 'https://www.facebook.com/',
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 07:06:38',
            ),
            6 => 
            array (
                'id' => 18,
                'name' => 'youtube_url',
                'value' => 'https://www.youTube.com/',
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 07:06:38',
            ),
            7 => 
            array (
                'id' => 19,
                'name' => 'linkedin_url',
                'value' => 'https://www.linkedIn.com/',
                'created_at' => '2025-03-12 06:58:50',
                'updated_at' => '2025-03-12 07:06:38',
            ),
            8 => 
            array (
                'id' => 20,
                'name' => 'opening_days',
                'value' => NULL,
                'created_at' => '2025-03-12 07:06:38',
                'updated_at' => '2025-03-12 07:06:38',
            ),
        ));
        
        
    }
}