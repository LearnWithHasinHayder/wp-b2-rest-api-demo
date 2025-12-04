<?php
class CTD_Chapters_Shortcode {
    function __construct() {
        add_shortcode('chapters', [$this, 'render']);
    }

    function render() {
        $course_id = get_the_ID();
        // $level = get_post_meta($course_id,'level',true);
        // return "<p>".$level."</p>";

        // $level = get_field('level');
        // $chapters = get_field('chapters');
        $data = '<ul>';
        if (have_rows('chapters')) {
            while (have_rows('chapters')) {
                the_row();
                $chapter_id = get_sub_field('chapter');
                $chpater_title = get_the_title($chapter_id);
                $data .= "<li>{$chpater_title}</li>";
                $id = 0;
                while (have_rows('episodes', $chapter_id)) {
                    the_row();
                    $id++;
                    $number = $id;
                    $episode_title = get_sub_field('title');
                    $duration = get_sub_field('duration');
                    $contentType = get_sub_field('content_type');
                    $videoType = get_sub_field('video_type');
                    $videoUrl = get_sub_field('video_url');
                    $resourceUrl = get_sub_field('resource_url');
                    $content = get_sub_field('content');
                    $hasDownloads = !empty($resourceUrl) ? true : false;
                    $data .= "<ol>";
                    $data .= "<li><strong>Episode {$number}: {$episode_title}</strong></li>";
                    $data .= "<li>Duration: {$duration}</li>";
                    $data .= "<li>Content Type: {$contentType}</li>";
                    $data .= "<li>Video Type: {$videoType}</li>";
                    $data .= "<li>Video URL: {$videoUrl}</li>";
                    $data .= "<li>Resource URL: {$resourceUrl}</li>";
                    $data .= "<li>Has Downloads: " . ($hasDownloads ? 'Yes' : 'No') . "</li>";
                    $data .= "<li>Content: {$content}</li>";
                    $data .= "</ol>";
                    $data .= "<hr>";
                }
            }
        }
        $data .= "</ul>";
        return $data;

        // return "<p><pre>".print_r($chapters,true)."</pre></p>";
    }
}