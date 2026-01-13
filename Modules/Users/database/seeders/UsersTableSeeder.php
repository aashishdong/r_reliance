<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'ReliancepublicationHouse',
                'email' => 'info.reliancepublicationhouse@gmail.com',
                'email_verified_at' => '2025-03-05 07:08:05',
                'password' => '$2y$12$ieYBahMYbScUMt0ae9R8sumA2Y8jKXXF2nWEQoIbevaq.zrwlQ.N6',
                'remember_token' => '7DRSSvZ6H3gecxlK9ouR6PmUshqURGVhyeximD8DZAmBm8SZK0Rx7uiD2UU7',
                'created_at' => '2025-03-05 07:08:06',
                'updated_at' => '2025-03-12 06:49:53',
            ),
        ));
        
        
    }
}