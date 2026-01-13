<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BooksTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('books')->delete();
        
        \DB::table('books')->insert(array (
            0 => 
            array (
                'id' => 1,
                'title' => 'A Modern Approach to Biology Grade XII',
                'class' => '12',
                'subject' => 'biology',
                'description' => NULL,
                'author_id' => 1,
                'author' => NULL,
                'curriculum_alignment' => NULL,
                'key_features' => NULL,
                'price' => '765.00',
                'isbn' => '.',
                'publication_year' => '2024',
                'language' => NULL,
                'total_pages' => NULL,
                'cover_image' => '["https://reliancepublicationhouse.com.np/storage/book_covers/67a31b866fa91.jpg"]',
                'created_at' => '2025-02-05 13:49:22',
                'updated_at' => '2025-02-05 13:49:22',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'title' => 'A Modern Approach To Biology',
                'class' => '11',
                'subject' => 'biology',
                'description' => NULL,
                'author_id' => 1,
                'author' => NULL,
                'curriculum_alignment' => NULL,
                'key_features' => NULL,
                'price' => '0.00',
                'isbn' => '0',
                'publication_year' => '2024',
                'language' => NULL,
                'total_pages' => NULL,
                'cover_image' => '["https://reliancepublicationhouse.com.np/storage/book_covers/67a31e456bf26.jpg"]',
                'created_at' => '2025-02-05 14:01:05',
                'updated_at' => '2025-02-05 14:01:05',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'title' => 'A Modern Approach To Chemistry',
                'class' => '11',
                'subject' => 'chemistry',
                'description' => NULL,
                'author_id' => 1,
                'author' => NULL,
                'curriculum_alignment' => NULL,
                'key_features' => NULL,
                'price' => '0.00',
                'isbn' => '01',
                'publication_year' => '2024',
                'language' => NULL,
                'total_pages' => NULL,
                'cover_image' => '["https://reliancepublicationhouse.com.np/storage/book_covers/67a31e5d7436f.jpg"]',
                'created_at' => '2025-02-05 14:01:29',
                'updated_at' => '2025-02-05 14:01:29',
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'title' => 'Refresher Course in Science and Technology Practice Book',
                'class' => '10',
                'subject' => 'practice',
                'description' => NULL,
                'author_id' => 1,
                'author' => NULL,
                'curriculum_alignment' => NULL,
                'key_features' => NULL,
                'price' => '0.00',
                'isbn' => '02',
                'publication_year' => '2024',
                'language' => NULL,
                'total_pages' => NULL,
                'cover_image' => '["https://reliancepublicationhouse.com.np/storage/book_covers/67a31e7b83b83.jpg"]',
                'created_at' => '2025-02-05 14:01:59',
                'updated_at' => '2025-02-05 14:01:59',
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'title' => 'Science and Technology Practice Book',
                'class' => '10',
                'subject' => 'pratice',
                'description' => NULL,
                'author_id' => 1,
                'author' => NULL,
                'curriculum_alignment' => NULL,
                'key_features' => NULL,
                'price' => '0.00',
                'isbn' => '033',
                'publication_year' => '2024',
                'language' => NULL,
                'total_pages' => NULL,
                'cover_image' => '["https://reliancepublicationhouse.com.np/storage/book_covers/67a31e96af7e4.jpg"]',
                'created_at' => '2025-02-05 14:02:26',
                'updated_at' => '2025-02-05 14:02:26',
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'title' => 'Science Summative Assessment',
                'class' => '10',
                'subject' => 'assessment',
                'description' => NULL,
                'author_id' => 1,
                'author' => NULL,
                'curriculum_alignment' => NULL,
                'key_features' => NULL,
                'price' => '0.00',
                'isbn' => '4',
                'publication_year' => '2024',
                'language' => NULL,
                'total_pages' => NULL,
                'cover_image' => '["https://reliancepublicationhouse.com.np/storage/book_covers/67a31eab098d5.jpg"]',
                'created_at' => '2025-02-05 14:02:47',
                'updated_at' => '2025-02-05 14:02:47',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}