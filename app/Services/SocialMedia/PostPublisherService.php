<?php

namespace App\Services\SocialMedia;

use App\Models\User;
use App\Services\SocialMedia\Contracts\PlatformServiceInterface;

class PostPublisherService
{

    private array $platformServices = [];

    public function addPlatformService(PlatformServiceInterface $service)
    {
        $this->platformServices[$service->getPlatformName()] = $service;
    }

    public function publishToPlatforms(array $postData, User $user, array $platforms): array
    {
        $result = [];

        foreach ($platforms as $platform) {
            if (!isset($this->platformServices[$platform])) {
                $result[$platform] = [
                    'success' => false,
                    'message' => "Plaform $platform not supported "
                ];
                continue;
            }

            $service = $this->platformServices[$platform];

            if (!$service->isConnected($user)) {
                $result[$platform] = [
                    'success' => false,
                    'message' => "Not connected to $platform"
                ];
                continue;
            }

            try {
                $result[$platform] = $service->publishPost($postData, $user);
            } catch (\Exception $e) {
                $result[$platform] = [
                    'success' => false,
                    'message' => $e->getMessage(),
                    'platform' => $platform
                ];
            }
        }

        return $result;
    }

    public function getAvailablePlatforms()
    {
        return array_keys($this->platformServices);
    }
}
