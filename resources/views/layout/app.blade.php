<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
    <div class="flex flex-col min-h-screen">

        <!-- Navbar -->
        <header class="bg-white border-b shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-lg font-semibold">
                    Robernix
                </a>

                <nav class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm font-medium">Log in</a>
                    <a href="{{ route('register') }}" class="px-3 py-1 rounded-md bg-indigo-600 text-white text-sm font-medium">Sign up</a>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-2xl font-semibold mb-4">@yield('page-title')</h1>

                @if (session('status'))
                    <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-sm text-red-700">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t">
            <div class="max-w-7xl mx-auto px-4 py-4 text-sm text-gray-500">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
