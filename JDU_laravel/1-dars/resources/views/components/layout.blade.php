<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Laravel App' }}</title>
    @vite('resources/css/app.css')
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #343a40;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 2rem;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }
        .navbar .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .navbar .auth-section {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .navbar a:hover {
            background-color: #495057;
        }
        .navbar a.active {
            background-color: #007bff;
        }
        .navbar .auth-section {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .navbar .user-info {
            color: #e9ecef;
            font-size: 0.9rem;
        }
        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        h1 {
            color: #343a40;
            margin-bottom: 1rem;
        }
        .footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <ul>
            <div class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Bosh sahifa</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Biz haqimizda</a></li>
                <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Xizmatlar</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Aloqa</a></li>
                <li><a href="{{ route('users') }}" class="{{ request()->routeIs('users') ? 'active' : '' }}">users</a></li>
                <li><a href="{{ route('posts') }}" class="{{ request()->routeIs('posts') ? 'active' : '' }}">posts</a></li>
                <li><a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">teachers</a></li>
                <li><a href="/subjects" class="{{ request()->routeIs('subjects*') ? 'active' : '' }}">subjects</a></li>
            </div>
            
            <div class="auth-section">
                @auth
                    <span style="color: #e9ecef;">Salom, {{ auth()->user()->name }} {{ auth()->user()->lastName }}!</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            Logout
                        </button>
                    </form>
                @else
                    <li><a href="/login">Login</a></li>
                    <li><a href="/register">Register</a></li>
                @endauth
            </div>
        </ul>
    </nav>

    <div class="container">
        <div class="card">
            {{ $slot }}
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Laravel 1-dars.</p>
    </footer>
</body>
</html>
