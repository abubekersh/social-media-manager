<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SocialMediaStructureTest extends TestCase
{
    #[Test]
    public function serviceFilesExist()
    {
        $this->assertFileExists(app_path('Services/SocialMedia/Contracts/PlatformServiceInterface.php'));
        $this->assertFileExists(app_path('Services/SocialMedia/Platforms/FacebookService.php'));
        $this->assertFileExists(app_path('Services/SocialMedia/Platforms/InstagramService.php'));
        $this->assertFileExists(app_path('Services/SocialMedia/PostPublisherService.php'));
    }

    #[Test]
    public function can_resolve_social_media_manager()
    {
        $manager = app('social-media.manager');
        $this->assertInstanceOf(\App\Services\SocialMedia\PostPublisherService::class, $manager);
    }
}
