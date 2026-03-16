<x-layout>
    <a href="{{ route('teachers.index') }}" class='underline'>back to teachers</a>
    <h1>{{$teacher['name']}}</h1>
    <h4>{{$teacher['lastName']}}</h4>
    <button class='bg-orange-200 p-5 rounded-2xl'>
        <a href="{{ route('teachers.edit', $teacher->id) }}">Edit teacher</a>
    </button>
    
</x-layout>