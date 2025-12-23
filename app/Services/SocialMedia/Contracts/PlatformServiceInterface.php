<?php

namespace App\Services\SocialMedia\Contracts;

use App\Models\User;

interface PlatformServiceInterface
{
    public function publishPost(array $postData, User $user): array;
    public function getPlatformName(): string;
    public function isConnected(User $user): bool;
}
