<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class VideosTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('videos')->delete();
        
        \DB::table('videos')->insert(array (
            0 => 
            array (
                'id' => 1,
                'title' => 'GRADE XI AND XII TEXTBOOK "A MODERN APPROACH TO PHYSICS"',
                'description' => '✅ACCORDING TO NEW CURRICULUM OF CDC 



✅WRITTEN BY AN EXPERT AUTHOR TEAM',
                'video_url' => 'https://www.facebook.com/watch/?v=572320607411951',
                'video_upload' => NULL,
                'created_at' => '2025-02-05 13:53:53',
                'updated_at' => '2025-02-05 13:57:55',
            ),
            1 => 
            array (
                'id' => 2,
                'title' => 'dsad',
                'description' => 'asdasas',
                'video_url' => NULL,
                'video_upload' => NULL,
                'created_at' => '2025-03-05 07:36:09',
                'updated_at' => '2025-03-05 07:36:09',
            ),
            2 => 
            array (
                'id' => 3,
                'title' => 'CLASS XI TEXTBOOK "A MODERN APPROACH TO BIOLOGY"',
                'description' => 'BASED ON NEW CURRICULUM 
APPROVED BY CDC / NEW EDITION',
                'video_url' => 'https://www.facebook.com/watch/?v=2801445356794589',
                'video_upload' => NULL,
                'created_at' => '2025-02-05 13:55:01',
                'updated_at' => '2025-02-05 13:55:01',
            ),
            3 => 
            array (
                'id' => 4,
                'title' => 'CLASS XI TEXTBOOK "A MODERN APPROACH TO CHEMISTRY"',
            'description' => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).',
                'video_url' => 'https://www.facebook.com/watch/?v=2808061556133205',
                'video_upload' => NULL,
                'created_at' => '2025-02-05 13:55:18',
                'updated_at' => '2025-03-05 07:40:40',
            ),
            4 => 
            array (
                'id' => 5,
                'title' => 'Class XI “A MODERN APPROACH TO PHYSICS"',
                'description' => 'New edition
Approved By CDC',
                'video_url' => 'https://www.facebook.com/watch/?v=342218957112201',
                'video_upload' => NULL,
                'created_at' => '2025-02-05 13:55:39',
                'updated_at' => '2025-02-05 13:55:39',
            ),
            5 => 
            array (
                'id' => 6,
                'title' => 'Blackboard Nepal',
                'description' => 'A unique, energetic school management system in Nepal.

We have extremely magnificent and well-defined features, hence serving to different requirements of school administration, teachers, and students. Ranked as the best school management software in Nepal, Black Board Learn+ offers an immersive learning experience for the students.',
                'video_url' => 'https://www.youtube.com/watch?v=LCR4d-enmOA',
                'video_upload' => NULL,
                'created_at' => '2025-02-08 17:20:43',
                'updated_at' => '2025-02-08 17:20:43',
            ),
            6 => 
            array (
                'id' => 8,
                'title' => 'GRADE XI AND XII TEXTBOOK "A MODERN APPROACH TO CHEMISTRY"',
                'description' => '✔️ACCORDING TO NEW CURRICULUM OF CDC 
✔️Written by An Expert Author Team of Dr. Manoj Kumar Jha, Narendra Singh, Purna Bhadra Kandel, Prabin Kumar Chaudhary, Rajesh Karki.',
                'video_url' => 'https://www.facebook.com/watch/?v=370406314678434',
                'video_upload' => NULL,
                'created_at' => '2025-02-05 13:54:38',
                'updated_at' => '2025-03-05 11:54:41',
            ),
        ));
        
        
    }
}