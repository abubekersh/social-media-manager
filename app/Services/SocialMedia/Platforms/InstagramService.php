<?php

namespace App\Services\SocialMedia\Platforms;

use App\Models\User;
use App\Services\SocialMedia\Contracts\PlatformServiceInterface;
use App\Enums\socailmediaPlatforms;


class InstagramService implements PlatformServiceInterface
{

    public function publishPost(array $postData, User $user): array
    {
        $content = $postData['content'] ?? 'No content';

        return [
            'success' => true,
            'platform' => socailmediaPlatforms::INSTAGRAM->value,
            'post_id' => 'in_' . time() . '_' . rand(1000, 9999),
            'message' => "Published to Instagram: " . substr($content, 0, 50) . "...",
            'url' => 'https://instagram.com/mock-post',
            'timestamp' => now()->toDateTimeString(),
        ];
    }

    public function getPlatformName(): string
    {
        return socailmediaPlatforms::INSTAGRAM->value;
    }

    public function isConnected(User $user): bool
    {
        return true;
    }
}
