@extends('layouts.app')

@section('title', 'Welcome to Pixel Positions')

@section('content')
    <div class="text-center space-y-8">
        <div>
            <h1 class="font-bold text-5xl mb-4">Welcome to Pixel Positions</h1>
            <p class="text-gray-400 text-lg">Your gateway to amazing career opportunities</p>
        </div>

        <div class="flex justify-center space-x-6">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" 
                       class="bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition-colors">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="bg-transparent hover:bg-white/10 border border-white/20 hover:border-white/40 px-8 py-3 rounded-lg font-semibold transition-colors">
                        Log In
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" 
                           class="bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition-colors">
                            Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <div class="grid lg:grid-cols-3 gap-8 mt-16">
            <div class="bg-white/5 p-6 rounded-xl text-center hover:bg-white/10 transition-colors">
                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3">Find Jobs</h3>
                <p class="text-gray-400">Browse thousands of job opportunities from top companies worldwide</p>
            </div>
            
            <div class="bg-white/5 p-6 rounded-xl text-center hover:bg-white/10 transition-colors">
                <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3">Post Jobs</h3>
                <p class="text-gray-400">Reach talented professionals looking for their next opportunity</p>
            </div>
            
            <div class="bg-white/5 p-6 rounded-xl text-center hover:bg-white/10 transition-colors">
                <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-3">Connect</h3>
                <p class="text-gray-400">Build meaningful professional relationships and grow your network</p>
            </div>
        </div>

        <div class="mt-16 bg-gradient-to-r from-blue-600/10 to-purple-600/10 p-8 rounded-2xl">
            <h2 class="font-bold text-2xl mb-4">Ready to get started?</h2>
            <p class="text-gray-400 mb-6">Join thousands of professionals who have found their dream jobs through Pixel Positions</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold transition-colors">
                    Get Started Today
                </a>
                <a href="#" class="bg-transparent hover:bg-white/10 border border-white/20 hover:border-white/40 px-6 py-3 rounded-lg font-semibold transition-colors">
                    Learn More
                </a>
            </div>
        </div>
    </div>
@endsection