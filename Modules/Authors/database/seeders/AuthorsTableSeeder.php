<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AuthorsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('authors')->delete();
        
        \DB::table('authors')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'B.K Jha',
                'bio' => NULL,
                'linkedin_profile' => NULL,
                'contact' => NULL,
                'email' => 'info.reliancepublicationhouse@gmail.com',
                'photo' => 'https://reliancepublicationhouse.com.np/storage/author_photos/67a31b1e1a095.png',
                'created_at' => '2025-02-05 13:43:48',
                'updated_at' => '2025-02-05 13:47:38',
            ),
        ));
        
        
    }
}