<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('jobs.index') }}" class="text-xl font-bold text-gray-800">Fach Job</a>
                    </div>
                </div>
                <div class="flex items-center">
                    @auth
                        <span class="text-gray-700 mr-4">Witaj, {{ auth()->user()->name }}</span>
                        @if(auth()->user()->is_admin)
                            <a href="{{ url('/admin') }}" class="text-blue-600 hover:text-blue-800 mr-4">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900">Wyloguj</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 mr-4">Zaloguj</a>
                        <a href="{{ route('register') }}" class="text-gray-700 hover:text-gray-900">Zarejestruj</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    @if(session('message'))
        <script>
            alert('{{ session('message') }}');
        </script>
    @endif
</body>
</html>