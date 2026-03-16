@props(['company', 'title', 'salary', 'type', 'tags' => [], 'image' => 'https://picsum.photos/45'])

<div class="p-4 bg-white/15 rounded-xl flex gap-6 border hover:border-blue-800 group transition-colors duration-300">
    <div>
        <img src="{{ $image }}" alt="{{ $company }}" class="rounded-xl w-[45px] h-[45px]">
    </div>

    <div class="flex-1 flex flex-col">
        <a class="self-start text-sm text-gray-400">{{ $company }}</a>
        <h3 class="text-xl font-bold mt-3 group-hover:text-blue-800">{{ $title }}</h3>
        <p class="text-sm text-gray-400 mt-auto">{{ $type }} - {{ $salary }}</p>
    </div>

    <div class="space-x-1 flex items-center">
        @foreach($tags as $tag)
            <a class="bg-white/10 px-3 hover:bg-white/25 rounded-xl text-xs font-bold transition-colors duration-300">{{ $tag }}</a>
        @endforeach
    </div>
</div>