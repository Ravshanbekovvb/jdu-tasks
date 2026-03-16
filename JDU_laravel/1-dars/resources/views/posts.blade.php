<x-layout title="portfolio">
    <h1>Posts page</h1>
    @foreach ($posts as $post)
        <li>
            <h3>{{ $post->title }}</h3>
            <p>{{ $post->description }}</p>
            @if($post->comments->count() > 0)
                <ul>
                    @foreach($post->comments as $comment)
                        <li>{{ $comment->comment }}</li>
                    @endforeach
                </ul>
            @else
                <p>No comments yet.</p>
            @endif
        </li>
    @endforeach
</x-layout>
