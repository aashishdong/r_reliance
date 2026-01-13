<?php

namespace Modules\Books\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Books\Models\Book;
use Modules\Authors\Models\Author;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        // Ensure we have some authors
        if (Author::count() == 0) {
            for ($i = 0; $i < 10; $i++) {
                Author::create([
                    'name' => $faker->name,
                    'email' => $faker->unique()->safeEmail,
                    'contact' => $faker->phoneNumber,
                    'bio' => $faker->sentence,
                    'slug' => $faker->slug,
                    'meta_title' => $faker->sentence,
                    'meta_description' => $faker->sentence,
                    'meta_keywords' => implode(',', $faker->words(3)),
                ]);
            }
        }
        
        $authorIds = Author::pluck('id')->toArray();
        $subjects = ['Mathematics', 'Science', 'Social Studies', 'English', 'Nepali', 'Computer Science', 'Health & Physical Education'];
        $classes = ['Nursery', 'LKG', 'UKG', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];

        for ($i = 0; $i < 50; $i++) {
            Book::create([
                'title' => $faker->catchPhrase,
                'class' => $faker->randomElement($classes),
                'subject' => $faker->randomElement($subjects),
                'description' => $faker->paragraph,
                'author_id' => $faker->randomElement($authorIds),
                'price' => $faker->randomFloat(2, 100, 2000),
                'isbn' => $faker->isbn13,
                'publication_year' => $faker->year,
                'language' => 'English',
                'total_pages' => $faker->numberBetween(100, 500),
            ]);
        }
    }
}
