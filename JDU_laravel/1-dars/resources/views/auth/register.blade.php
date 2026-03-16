<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100">
  <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">
    <h2 class="text-2xl font-bold text-gray-700 text-center mb-6">🧑‍🏫 Teacher Registration</h2>

    <form action="/register" method="POST" class="space-y-5">
      @csrf

      <!-- Name -->
      <div>
        <x-form-label class="text-gray-600 font-semibold">First Name</x-form-label>
        <x-form-input type="text" name="name" placeholder="Enter teacher name" class="w-full mt-2" />
        <x-form-error name="name" />
      </div>

      <!-- Last Name -->
      <div>
        <x-form-label class="text-gray-600 font-semibold">Last Name</x-form-label>
        <x-form-input type="text" name="lastName" placeholder="Enter last name" class="w-full mt-2" />
        <x-form-error name="lastname" />
      </div>

      <!-- Buttons -->
      <div class="flex justify-between mt-6">
        <a href="{{ route('teachers.index') }}"
          class="px-4 py-2 bg-red-100 text-red-600 hover:bg-red-500 hover:text-white rounded-md transition">
          Cancel
        </a>

        <button type="submit"
          class="px-4 py-2 bg-green-500 text-white hover:bg-green-600 rounded-md transition">
          Create
        </button>
      </div>
      <a href="/login" class='underline'>login</a>
    </form>
  </div>
</div>
