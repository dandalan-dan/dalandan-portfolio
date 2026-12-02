<?php
function portfolio_video(string $file, string $class, string $mime = 'video/mp4'): void
{
    $path = dirname(__DIR__) . '/' . $file;
    if (is_file($path)) {
        $url = implode('/', array_map('rawurlencode', explode('/', $file)));
        echo '<video controls preload="metadata" class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"><source src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" type="' . htmlspecialchars($mime, ENT_QUOTES, 'UTF-8') . '">Your browser does not support video.</video>';
    } else {
        echo '<div class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . ' missing-video">Video not available yet.</div>';
    }
}
