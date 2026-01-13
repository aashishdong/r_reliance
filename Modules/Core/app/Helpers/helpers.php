<?php

if (!function_exists('parseVideo')) {
    function parseVideo($video)
    {
        // Check if it's a YouTube video
        if (preg_match("/youtube\.com\/watch\?v=([a-zA-Z0-9\-_]+)/i", $video, $matches)) {
            return '<div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" style="width: 100%; height: 30vh;" 
                        src="https://www.youtube.com/embed/' . $matches[1] . '" frameborder="0" allowfullscreen></iframe>
                    </div>';
        }

        // Check if it's a Facebook video
        if (preg_match("/facebook\.com\/watch\/\?v=([0-9]+)/i", $video, $matches)) {
            return '<div class="embed-responsive embed-responsive-16by9">
                        <iframe class="embed-responsive-item" style="width: 100%; height: 30vh;" 
                        src="https://www.facebook.com/plugins/video.php?href=https://www.facebook.com/watch/?v=' . $matches[1] . '&show_text=false" 
                        frameborder="0" allowfullscreen></iframe>
                    </div>';
        }

        return "Invalid video URL.";
    }
}
