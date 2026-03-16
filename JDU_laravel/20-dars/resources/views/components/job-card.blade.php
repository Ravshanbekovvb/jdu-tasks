@props(['company', 'title', 'salary', 'type', 'tags' => [], 'image' => 'https://picsum.photos/45'])

<div class="p-4 bg-white/15 rounded-xl flex flex-col text-center border border-transparent hover:border-blue-800 group transition-colors duration-300">
    <div class="self-start text-sm">{{ $company }}</div>
    <div class="py-8">
        <h3 class="group-hover:text-blue-800 text-xl font-bold">{{ $title }}</h3>
        <p class="text-sm mt-4">{{ $type }} - {{ $salary }}</p>
    </div>
    <div class="flex justify-between items-center mt-auto">
        <div class="space-x-1">
            @foreach($tags as $tag)
                <a class="bg-white/10 hover:bg-white/25 rounded-xl text-sm transition-colors duration-300 px-2 py-1 inline-block">{{ $tag }}</a>
            @endforeach
        </div>
        <img src="{{ $image }}" alt="{{ $company }}" class="rounded-xl w-[45px] h-[45px]">
    </div>
</div>