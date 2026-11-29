<?php

if (!function_exists('getYoutubeId')) {

    function getYoutubeId($url)
    {
        if (!$url) return null;

        preg_match(
            '/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([^\&\?\/]+)/',
            $url,
            $matches
        );

        return $matches[1] ?? null;
    }
}