<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Blogs\Models\Blog;
use Modules\Videos\Models\Video;

class PublishScheduledContent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'content:publish-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish scheduled blogs and videos that are due';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Publishing scheduled content...');

        // Publish scheduled blogs
        $blogs = Blog::readyToPublish()->get();
        $blogsPublished = 0;

        foreach ($blogs as $blog) {
            if ($blog->publishScheduled()) {
                $blogsPublished++;
                $this->info("Published blog: {$blog->blog_name}");
            }
        }

        // Publish scheduled videos
        $videos = Video::readyToPublish()->get();
        $videosPublished = 0;

        foreach ($videos as $video) {
            if ($video->publishScheduled()) {
                $videosPublished++;
                $this->info("Published video: {$video->title}");
            }
        }

        $this->info("Total published: {$blogsPublished} blogs, {$videosPublished} videos");

        return Command::SUCCESS;
    }
}
