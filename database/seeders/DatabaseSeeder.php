<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call(AuthorsTableSeeder::class);

        // $this->call(UsersTableSeeder::class);
        // $this->call(BlogsTableSeeder::class);
        // $this->call(\Modules\Books\Database\Seeders\BookSeeder::class);

        $this->call(\Modules\Locations\Database\Seeders\ProvincesTableSeeder::class);
        $this->call(\Modules\Locations\Database\Seeders\DistrictsTableSeeder::class);
        // $this->call(GeneralSettingsTableSeeder::class);
        $this->call(\Modules\Locations\Database\Seeders\RegionCategoriesTableSeeder::class);
        $this->call(\Modules\Locations\Database\Seeders\MunicipalitiesTableSeeder::class);
        // $this->call(DistributorsTableSeeder::class);
        // $this->call(VideosTableSeeder::class);

    }
}
