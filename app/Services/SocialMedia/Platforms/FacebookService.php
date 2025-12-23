<?php

namespace App\Services\SocialMedia\Platforms;

use App\Models\User;
use App\Services\SocialMedia\Contracts\PlatformServiceInterface;
use App\Enums\socailmediaPlatforms;


class FacebookService implements PlatformServiceInterface
{

    public function publishPost(array $postData, User $user): array
    {
        $content = $postData['content'] ?? 'No content';

        return [
            'success' => true,
            'platform' => 'facebook',
            'post_id' => 'fb_' . time() . '_' . rand(1000, 9999),
            'message' => "Published to Facebook: " . substr($content, 0, 50) . "...",
            'url' => 'https://facebook.com/mock-post',
            'timestamp' => now()->toDateTimeString(),
        ];
    }

    public function getPlatformName(): string
    {
        return socailmediaPlatforms::FACEBOOK->value;
    }

    public function isConnected(User $user): bool
    {
        return true;
    }
}
