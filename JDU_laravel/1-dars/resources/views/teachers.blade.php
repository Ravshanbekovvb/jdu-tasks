<x-layout>
    <div class="flex items-center justify-between">
        <div class="text-3xl font-bold text-blue-600 mb-6">Teachers</div>
        <a href="{{ route('teachers.create') }}" class='underline'>create teacher</a>
    </div>
    <!-- <a href="/users">back to tea</a> -->
     @foreach ($teachers as $teacher)
        <li class="py-4 px-4 border-b border-gray-200 hover:bg-gray-50">
            <a href="{{ route('teachers.show', $teacher->id) }}" class="text-blue-600 hover:text-blue-800 text-lg font-medium">{{$teacher['name']}}   {{$teacher['lastName']}}</a>
        </li>
      @endforeach
      {{ $teachers->links()}}
</x-layout>