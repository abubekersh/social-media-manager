{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold">Dashboard</h1>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>

            <div class="mb-8">
                <h2 class="text-xl font-semibold mb-4">Connected Platforms</h2>
                @if($connections->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($connections as $connection)
                    @php
                    $platformEnum = \App\Enums\SocialMediaPlatforms::from($connection->platform);
                    @endphp
                    <div class="border rounded-lg p-4 flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="{{ $platformEnum->icon() }} text-2xl mr-3"></i>
                            <div>
                                <h3 class="font-semibold">{{ $platformEnum->displayName() }}</h3>
                                <p class="text-sm text-gray-500">
                                    Connected {{ $connection->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <form action="{{ route('platform.disconnect', $connection) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-unlink"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500">No platforms connected yet.</p>
                @endif
            </div>

            <div class="mb-8">
                <h2 class="text-xl font-semibold mb-4">Connect More Platforms</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($availablePlatforms as $platform)
                    @if(!$user->hasPlatform($platform->value))
                    <a href="/auth/{{ $platform->value }}/redirect"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        <i class="{{ $platform->icon() }} mr-2"></i>
                        Connect {{ $platform->label() }}
                    </a>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</body>

</html>