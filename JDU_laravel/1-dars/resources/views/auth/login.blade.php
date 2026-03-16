<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100">
  <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">
    <h2 class="text-2xl font-bold text-gray-700 text-center mb-6">🧑 Teacher Login</h2>

    <form action="/login" method="POST" class="space-y-5">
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
      <div class="w-full mt-6">
        <button type="submit"
          class="w-full px-4 py-2 bg-green-500 text-white hover:bg-green-600 rounded-md transition">
          Submit
        </button>
      </div>
      <a href="/register" class='underline'>no account ?</a>
    </form>
  </div>
</div>
