<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\socailmediaPlatforms;
use App\Models\PlatformConnection;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class PlatformConnectionController extends Controller
{
    public function connect(string $platform)
    {
        try {
            $platformEnum = socailmediaPlatforms::from($platform);
        } catch (\ValueError $e) {
            return redirect('/')->with('error', 'Invalid platform');
        }

        $state = Str::random(40);
        session()->put('oauth_state', $state);
        session()->put('oauth_platform', $platform);

        return Socialite::driver($platform)
            ->with(['state' => $state])
            ->scopes($platformEnum->scope())
            ->redirect();
    }

    public function saveConnection(Request $request, string $platform)
    {
        $sessionState = session()->get('oauth_state');
        $sessionPlatform = session()->get('oauth_platform');

        if (!$sessionState || $request->input('state') !== $sessionState || $sessionPlatform !== $platform) {
            return redirect('/')->with('error', 'Invalid OAuth state. Please try again.');
        }

        // Clear the state
        session()->forget(['oauth_state', 'oauth_platform']);
        try {
            $oauth = Socialite::driver($platform)
                ->stateless()
                ->user();
            $user = $this->findOrCreateUser($oauth, $platform);
            $this->savePlatformConnection($oauth, $platform, $user);
            Auth::login($user);
            return redirect('/dashboard');
        } catch (\Exception $e) {
            Log::error("OAuth error for {$platform}: " . $e->getMessage());
            return redirect('/')->with(
                'error',
                "Failed to connect to {$platform}: " . $e->getMessage()
            );
        }
    }


    private function findOrCreateUser($oauth, $platform)
    {
        if ($email = $oauth->getEmail()) {
            $user = User::where('email', $email)->first();
            if ($user) return $user;
        }

        $connection = PlatformConnection::with('user')
            ->where('platform', $platform)
            ->where('platform_user_id', $oauth->getId())
            ->first();

        if ($connection && $connection->user) {
            return $connection->user;
        }

        return User::create([
            'name' => $oauth->getName() ?: $oauth->getNickName() ?: 'User',
            'email' => $oauth->getEmail() ?: ($platform . '_' . $oauth->getId() . `example.com`),
            'password' => bcrypt(Str::random(32))
        ]);
    }
    private function savePlatformConnection($oauth, $user, $platform)
    {
        $metadata = [
            'name' => $oauth->getName(),
            'email' => $oauth->getEmail(),
            'avatar' => $oauth->getAvatar(),
            'nickname' => $oauth->getNickname(),
        ];

        $user->platformConnections()->updateOrCreate(
            [
                'platform' => $platform,
                'platform_user_id' => $oauth->getId(),
            ],
            [
                'user_id' => $user->id,
                'access_token' => $oauth->token,
                'refresh_token' => $oauth->refreshToken,
                'metadata' => json_encode($metadata),
                'token_expires_at' => $oauth->expiresIn
                    ? now()->addSeconds($oauth->expiresIn)
                    : null,
            ]
        );
    }
    public function disconnect(PlatformConnection $platformConnection)
    {
        if (Auth::id() !== $platformConnection->user_id) {
            return redirect('/')->with('error', 'Unauthorized');
        }
        $platformName = $platformConnection->platform;
        $platformConnection->delete();
        return redirect('/dashboard')->with(
            'success',
            "Disconnected from " . ucfirst($platformName) . " successfully!"
        );
    }
}
