<x-layout>
    <div>Edit teacher</div>
    <a href="{{ route('teachers.index') }}" class="underline">back to teachers</a>
    <div>
  <label for="price" class="block text-sm/6 font-medium text-white">Price</label>
 <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="flex flex-col items-start">
        <label class="mb-3">Teacher Name</label>
        <input type="text" class="border border-black rounded-lg px-2 py-1" name='name' value='{{$teacher->name}}'>
        <div>
            @error('name')
            <p class='text-red-500 text-xs mt-2'>{{$message}}</p>
            @enderror
        </div>
    </div>
    <div class="flex flex-col items-start">
        <label class="mb-3">Teacher Last name</label>
        <input type="text" class="border border-black rounded-lg px-2 py-1" name='lastName' value='{{$teacher->lastName}}'>
        <div>
            @error('lastName')
            <p class='text-red-500 text-xs mt-2'>{{$message}}</p>
            @enderror
        </div>
    </div>
    
    <div class="flex flex-col items-start">
        <label class="mb-3">Teacher Email</label>
        <input type="email" class="border border-black rounded-lg px-2 py-1" name='email' value='{{$teacher->email}}'>
        <div>
            @error('email')
            <p class='text-red-500 text-xs mt-2'>{{$message}}</p>
            @enderror
        </div>
    </div>


    <!-- @if ($errors->any())
        @foreach ($errors->all() as $error)
            <li class='text-red-500'>{{$error}}</li>
        @endforeach
    @endif -->
    <div class="mt-5">
       <a href="{{ route('teachers.show', $teacher->id) }}"> <button class="px-3 py-2 bg-red-300 hover:bg-red-500 rounded-md">Cancel</button></a>
        <button class="px-3 py-2 bg-green-300 hover:bg-green-500 rounded-md">update</button>
        <button class='bg-red-500 rounded-2xl px-3 py-2' form='delete-form'>
            Delete teacher
        </button>
  </div>
 </form>
 <form method="POST" action="{{ route('teachers.destroy', $teacher->id) }}" class="hidden" id="delete-form">
    @csrf
    @method('DELETE')
</form>
 

</x-layout>