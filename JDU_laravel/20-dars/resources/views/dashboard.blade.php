@extends('layouts.app')

@section('title', 'Dashboard - Pixel Positions')

@section('content')
    <div class="space-y-10">
        {{-- Hero Section --}}
        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>

            <form action="" class="mt-6">
                <input type="text" placeholder="Web Developer..." 
                       class="rounded-xl bg-white/25 border-white/10 px-5 py-4 w-full max-w-xl focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </form>
        </section>

        {{-- Featured Jobs Section --}}
        <section class="pt-10">
            <div class="inline-flex items-center gap-x-2 mb-6">
                <span class="w-2 h-2 bg-white inline-block"></span>
                <h3 class="font-bold text-lg">Featured Jobs</h3>
            </div>

            <div class="grid lg:grid-cols-3 gap-8 mt-6">
                <x-job-card 
                    company="Amazon" 
                    title="Video Producer" 
                    salary="From $60,000" 
                    type="Full Time" 
                    :tags="['Backend', 'Frontend', 'API']" 
                />
                <x-job-card 
                    company="Google" 
                    title="Software Engineer" 
                    salary="From $80,000" 
                    type="Full Time" 
                    :tags="['React', 'Node.js', 'MongoDB']" 
                />
                <x-job-card 
                    company="Microsoft" 
                    title="Data Scientist" 
                    salary="From $90,000" 
                    type="Full Time" 
                    :tags="['Python', 'ML', 'Analytics']" 
                />
            </div>
        </section>

        {{-- Tags Section --}}
        <section>
            <div class="inline-flex items-center gap-x-2 mb-6">
                <span class="w-2 h-2 bg-white inline-block"></span>
                <h3 class="font-bold text-lg">Popular Tags</h3>
            </div>

            <div class="mt-6 space-x-1 flex flex-wrap gap-2">
                <x-tag size="xs">Backend</x-tag>
                <x-tag size="xs">Frontend</x-tag>
                <x-tag size="xs">API</x-tag>
                <x-tag size="xs">React</x-tag>
                <x-tag size="xs">Laravel</x-tag>
                <x-tag size="xs">Python</x-tag>
                <x-tag size="xs">JavaScript</x-tag>
                <x-tag size="xs">PHP</x-tag>
            </div>
        </section>

        {{-- Recent Jobs Section --}}
        <section>
            <div class="inline-flex items-center gap-x-2 mb-6">
                <span class="w-2 h-2 bg-white inline-block"></span>
                <h3 class="font-bold text-lg">Recent Jobs</h3>
            </div>

            <div class="mt-6 space-y-6">
                <x-job-list-item 
                    company="Tesla" 
                    title="Frontend Developer" 
                    salary="From $75,000" 
                    type="Full Time" 
                    :tags="['Vue.js', 'TypeScript', 'CSS']" 
                />
                <x-job-list-item 
                    company="Netflix" 
                    title="Backend Engineer" 
                    salary="From $95,000" 
                    type="Remote" 
                    :tags="['Java', 'Spring', 'Microservices']" 
                />
                <x-job-list-item 
                    company="Spotify" 
                    title="DevOps Engineer" 
                    salary="From $85,000" 
                    type="Hybrid" 
                    :tags="['Docker', 'Kubernetes', 'AWS']" 
                />
                <x-job-list-item 
                    company="Airbnb" 
                    title="Product Manager" 
                    salary="From $110,000" 
                    type="Full Time" 
                    :tags="['Strategy', 'Analytics', 'Leadership']" 
                />
            </div>
        </section>
    </div>
@endsection
