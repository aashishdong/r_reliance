<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Authors\Models\Author;

class FixAuthorsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'authors:fix-photos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix author photo paths by unescaping slashes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting author photo fix...');
        
        $count = 0;
        Author::all()->each(function ($author) use (&$count) {
            if (is_array(json_decode($author->photo, true))) {
                $photoPath = json_decode($author->photo, true)[0];
                $author->photo = str_replace('\/', '/', $photoPath);
                $author->save();
                $count++;
            }
        });

        $this->info("Success! $count authors fixed.");
    }
}
