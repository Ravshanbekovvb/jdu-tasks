@extends('layouts.app')

@section('title', 'All Jobs - Pixel Positions')

@section('content')
    <div class="space-y-8">
        {{-- Page Header --}}
        <div class="text-center">
            <h1 class="font-bold text-3xl mb-4">All Available Jobs</h1>
            <p class="text-gray-400">Find your perfect job opportunity</p>
        </div>

        {{-- Search and Filters --}}
        <div class="bg-white/5 p-6 rounded-xl">
            <div class="flex flex-col md:flex-row gap-4">
                <input type="text" placeholder="Search jobs..." 
                       class="flex-1 rounded-xl bg-white/25 border-white/10 px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <select class="rounded-xl bg-white/25 border-white/10 px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>All Categories</option>
                    <option>Backend</option>
                    <option>Frontend</option>
                    <option>Full Stack</option>
                </select>
                <button class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl transition-colors font-semibold">
                    Search
                </button>
            </div>
        </div>

        {{-- Jobs List --}}
        <div class="grid gap-6">
            <x-job-list-item 
                company="Amazon" 
                title="Senior Software Engineer" 
                salary="From $120,000" 
                type="Full Time" 
                :tags="['Python', 'AWS', 'Docker']" 
            />  
            <x-job-list-item 
                company="Google" 
                title="Frontend Developer" 
                salary="From $95,000" 
                type="Remote" 
                :tags="['React', 'TypeScript', 'CSS']" 
            />
            <x-job-list-item 
                company="Microsoft" 
                title="DevOps Engineer" 
                salary="From $100,000" 
                type="Hybrid" 
                :tags="['Azure', 'Kubernetes', 'CI/CD']" 
            />
            <x-job-list-item 
                company="Meta" 
                title="Product Designer" 
                salary="From $85,000" 
                type="Full Time" 
                :tags="['Figma', 'UI/UX', 'Prototyping']" 
            />
        </div>

        {{-- Pagination --}}
        <div class="flex justify-center pt-8">
            <nav class="flex space-x-2">
                <button class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors">Previous</button>
                <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">1</button>
                <button class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors">2</button>
                <button class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors">3</button>
                <button class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors">Next</button>
            </nav>
        </div>
    </div>
@endsection