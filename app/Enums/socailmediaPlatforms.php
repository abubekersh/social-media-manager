<?php

namespace App\Enums;

enum socailmediaPlatforms: string
{
    case FACEBOOK = 'facebook';
    case INSTAGRAM = 'instagram';
    case YOUTUBE = 'youtube';
    case TIKTOK = 'tiktok';
    case X = 'x';

    public function label(): string
    {
        return match ($this) {
            self::FACEBOOK => 'Facebook',
            self::INSTAGRAM => 'Instagram',
            self::X => 'X',
            self::YOUTUBE => 'Youtube',
            self::TIKTOK => 'Tiktok'
        };
    }

    public function scope(): array
    {
        return match ($this) {
            self::FACEBOOK => [
                'pages_show_list',
                'pages_read_engagement',
                'pages_manage_posts',
                'public_profile'
            ],
            self::INSTAGRAM => [],
            self::X => [],
            self::TIKTOK => [],
            self::YOUTUBE => []
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::FACEBOOK => 'fab fa-facebook',
            self::INSTAGRAM => 'fab fa-instagram',
            self::X => 'fab fa-x-twitter',
            self::YOUTUBE => 'fab fa-youtube',
            self::TIKTOK => 'fab fa-tiktok'
        };
    }
    public static function isValid(string $platform): bool
    {
        try {
            self::from($platform);
            return true;
        } catch (\ValueError $e) {
            return false;
        }
    }
}
