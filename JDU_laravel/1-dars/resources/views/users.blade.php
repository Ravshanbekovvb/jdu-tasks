<x-layout title="portfolio">
    <h1>users page</h1>
    @foreach ($users as $user)
       
        <li>
            <a href="/users/{{$user['id']}}">{{$user['name']}}</a>
        </li>
    @endforeach
</x-layout>
