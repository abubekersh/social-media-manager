{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <title>Social Media Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl p-8 max-w-2xl w-full">
            <h1 class="text-4xl font-bold text-center mb-8">Social Media Manager</h1>

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
            @endif

            @auth
            <div class="text-center mb-8">
                <p class="text-lg mb-4">Welcome back, {{ auth()->user()->name }}!</p>
                <a href="/dashboard" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                    Go to Dashboard
                </a>
            </div>
            @else
            <div class="mb-8">
                <h2 class="text-2xl font-semibold mb-4">Connect Your Social Media Accounts</h2>
                <p class="text-gray-600 mb-6">Manage all your social media posts from one place.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($platforms as $platform)
                    <a href="/auth/{{ $platform->value }}/redirect"
                        class="border rounded-lg p-4 flex items-center justify-center hover:bg-gray-50 transition">
                        <i class="{{ $platform->icon() }} text-2xl mr-3"></i>
                        <span class="font-medium">{{ $platform->label() }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="text-center text-gray-500">
                <p>By connecting, you agree to our Terms of Service and Privacy Policy</p>
            </div>
            @endauth
        </div>
    </div>
</body>

</html>