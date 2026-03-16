<x-layout>
    <div>Create teacher</div>
    <a href="{{ route('teachers.index') }}" class="underline">back to teachers</a>
    
    <form action="{{ route('teachers.store') }}" method="POST">
        @csrf
        <div class="flex flex-col items-start">
            <x-form-label>Teacher name</x-form-label>
            <x-form-input type="text" name="name" placeholder="Teacher name" />
            <x-form-error name="name" />
        </div>
        
        <div class="flex flex-col items-start">
            <x-form-label>Teacher Last name</x-form-label>
            <x-form-input type="text" name="lastName" placeholder="Last name" />
            <x-form-error name="lastName" />
        </div>
        
        <div class="flex flex-col items-start">
            <x-form-label>Teacher Email</x-form-label>
            <x-form-input type="email" name="email" placeholder="teacher@example.com" />
            <x-form-error name="email" />
        </div>
        
        <div class="mt-5">
            <a href="{{ route('teachers.index') }}" class="px-3 py-2 bg-red-300 hover:bg-red-500 rounded-md">Cancel</a>
            <button type="submit" class="px-3 py-2 bg-green-300 hover:bg-green-500 rounded-md">Create</button>
        </div>
    </form>
</x-layout>