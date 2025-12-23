<?php

namespace App\Services\SocialMedia\Platforms;

use App\Models\User;
use App\Services\SocialMedia\Contracts\PlatformServiceInterface;
use App\Enums\socailmediaPlatforms;

class XService implements PlatformServiceInterface
{
    public function publishPost(array $postData, User $user): array
    {
        $content = $postData['content'] ?? 'No content';

        return [
            'success' => true,
            'platform' => socailmediaPlatforms::X->value,
            'post_id' => 'x_' . time() . '_' . rand(1000, 9999),
            'message' => "Published to X: " . substr($content, 0, 50) . "...",
            'url' => 'https://x.com/mock-post',
            'timestamp' => now()->toDateTimeString(),
        ];
    }

    public function isConnected(User $user): bool
    {
        return true;
    }

    public function getPlatformName(): string
    {
        return socailmediaPlatforms::X->value;
    }
}
