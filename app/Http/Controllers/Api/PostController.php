<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePostRequest;
use App\Models\User;
use App\Services\SocialMedia\PostPublisherService;
use Illuminate\Http\JsonResponse;


class PostController extends Controller
{

    public function __construct(
        private PostPublisherService $postPublisher
    ) {}

    public function publish(CreatePostRequest $request): JsonResponse
    {
        $request->validated();
        $user = new User();

        $user->id = 1;
        $user->name = 'Test User';

        $postData = [
            'content' => $request->input('content'),
            'image_url' => $request->input('image_url'),
            'scheduled_for' => $request->input('scheduled_for')
        ];

        $platforms = $request->input('platforms');

        $result = $this->postPublisher->publishToPlatforms($postData, $user, $platforms);

        return response()->json(
            [
                'message' => 'post published successfully',
                'data' => $result,
                'timestamp' => now()->toDateTimeString()
            ]
        );
    }

    public function getPlatforms(): JsonResponse
    {
        $platforms = $this->postPublisher->getAvailablePlatforms();

        return response()->json([
            'platforms' => $platforms,
            'count' => count($platforms)
        ]);
    }
}
