#!/bin/bash
# test-social-media.sh

echo "🚀 Testing Social Media Manager Architecture"
echo "=========================================="

# Test 1: Check if services are registered
echo -e "\n1. Testing Service Container..."
php artisan tinker --execute='
    $facebook = app(App\Services\SocialMedia\Platforms\FacebookService::class);
    echo "✓ FacebookService resolved: " . get_class($facebook) . "\n";
    
    $manager = app("social-media.manager");
    echo "✓ PostPublisherService resolved: " . get_class($manager) . "\n";
    
    echo "✓ Available platforms: " . implode(", ", $manager->getAvailablePlatforms()) . "\n";
'

# Test 2: Make a test API call
echo -e "\n2. Testing API Endpoint (simulated)..."
php artisan tinker --execute='
    $request = new App\Http\Requests\CreatePostRequest([
        "content" => "Hello from our social media manager! 🚀",
        "platforms" => ["facebook", "instagram"],
        "image_url" => "https://picsum.photos/800/600"
    ]);
    
    $controller = app(App\Http\Controllers\Api\PostController::class);
    $response = $controller->publish($request);
    
    echo "✓ Response status: " . $response->status() . "\n";
    $data = $response->getData(true);
    echo "✓ Message: " . $data["message"] . "\n";
    echo "✓ Platforms responded: " . implode(", ", array_keys($data["data"])) . "\n";
'

echo -e "\n✅ All tests completed!"