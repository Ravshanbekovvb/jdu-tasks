<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Pixel Positions')</title>

    <link href="https://fonts.googleapis.com/css?family=Hanken Grotesk" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    @stack('styles')
</head>
<body class="bg-black text-white font-hanken-grotesk mb-10">
<div class="px-10">
    <nav class="flex justify-between items-center py-4 border-b border-white/10">
        <div>
            <a href="{{ url('/') }}">
                <img src="/images/logo.svg" alt="Pixel Positions">
            </a>
        </div>

        <div class="space-x-6 font-bold">
            <a href="/jobs" class="hover:text-blue-400 transition-colors">Jobs</a>
            <a href="#" class="hover:text-blue-400 transition-colors">Careers</a>
            <a href="#" class="hover:text-blue-400 transition-colors">Salaries</a>
            <a href="#" class="hover:text-blue-400 transition-colors">Companies</a>
        </div>

        <div class="space-x-4 flex items-center">
            @auth
                <div class="flex items-center space-x-3">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover">
                    <a href="{{ route('profile.edit') }}" class="hover:text-blue-400 transition-colors">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-400 transition-colors">Logout</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="hover:text-blue-400 transition-colors">Login</a>
                <a href="#" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition-colors">Post A Job</a>
            @endauth
        </div>
    </nav>

    <main class="mt-10 max-w-[968px] mx-auto">
        @yield('content')
        {{ $slot ?? '' }}
    </main>
</div>

@stack('scripts')
</body>
</html>
