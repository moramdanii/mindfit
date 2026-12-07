<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MindFit - Zodiak')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="text-2xl font-bold text-purple-600">MindFit</a>
                <div class="flex gap-4">
                    <a href="{{ route('zodiac.index') }}" class="text-gray-700 hover:text-purple-600 font-medium">Cek Zodiak</a>
                    <a href="{{ route('zodiac.all') }}" class="text-gray-700 hover:text-purple-600 font-medium">Semua Zodiak</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <p class="text-gray-400">&copy; {{ date('Y') }} MindFit. All rights reserved.</p>
                <p class="text-gray-500 mt-2 text-sm">Fitur Zodiak Gratis untuk Semua</p>
            </div>
        </div>
    </footer>
</body>
</html>
