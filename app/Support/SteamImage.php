<?php

namespace App\Support;

final class SteamImage
{
    /**
     * Point a legacy Steam app image URL at the host that has every icon.
     *
     * Steam's API (and so the stored entries) still gives achievement icons
     * URLs on its old hosts, but icons for newer games only exist under
     * community_assets on the new one. Icons for older games are on both.
     * Any other URL is returned unchanged.
     */
    public static function url(string $url): string
    {
        return (string) preg_replace(
            '#^https?://(?:steamcdn-a\.akamaihd\.net|media\.steampowered\.com|cdn\.(?:akamai|cloudflare|fastly)\.steamstatic\.com)/steamcommunity/public/images/apps/#',
            'https://shared.akamai.steamstatic.com/community_assets/images/apps/',
            $url,
        );
    }
}
