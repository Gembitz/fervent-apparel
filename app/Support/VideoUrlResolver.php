<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class VideoUrlResolver
{
    /**
     * Mengubah tautan berbagi video (seperti Pinterest pin.it / pinterest.com atau Google Drive)
     * menjadi URL stream video (.mp4) langsung yang dapat diputar di tag HTML5 <video>.
     */
    public static function resolve(string $url): string
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/\.(mp4|webm|mov|m4v|ogg)(\?.*)?$/i', $trimmed)) {
            return $trimmed;
        }

        // Google Drive share link -> direct download/stream URL
        if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]+)#i', $trimmed, $m)) {
            return 'https://drive.google.com/uc?export=download&id=' . $m[1];
        }

        // Pinterest short/pin URL -> resolve direct v*.pinimg.com MP4 stream (cached 24 jam)
        if (preg_match('#^https?://(www\.)?(pin\.it|pinterest\.com|id\.pinterest\.com)/#i', $trimmed)) {
            try {
                $cacheKey = 'resolved_video_url_' . md5($trimmed);

                return Cache::remember($cacheKey, now()->addHours(24), function () use ($trimmed): string {
                    $response = Http::withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    ])->timeout(6)->get($trimmed);

                    if (! $response->successful()) {
                        return $trimmed;
                    }

                    $body = $response->body();

                    // Prioritaskan MP4 720w atau MP4 langsung dari CDN Pinterest
                    if (preg_match_all('#https://v\d*\.pinimg\.com/videos/[^\s"\'<>\\\\]+\.mp4#i', $body, $matches)) {
                        foreach ($matches[0] as $candidate) {
                            if (str_contains($candidate, '720w')) {
                                return $candidate;
                            }
                        }

                        return $matches[0][0];
                    }

                    if (preg_match('#<meta[^>]+property=["\']og:video(?::secure_url)?["\'][^>]+content=["\']([^"\']+\.mp4[^"\']*)["\']#i', $body, $og)) {
                        return html_entity_decode($og[1], ENT_QUOTES);
                    }

                    return $trimmed;
                });
            } catch (\Throwable $e) {
                return $trimmed;
            }
        }

        return $trimmed;
    }
}
