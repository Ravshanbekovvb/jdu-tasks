<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Sidebar -->
    <div class="flex h-screen">
        <div class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="p-5 text-xl font-bold border-b border-gray-700">Admin Panel</div>
            <nav class="flex-1 mt-5">
                <a href="#" class="block py-2 px-4 hover:bg-gray-700">Dashboard</a>
                <a href="#" class="block py-2 px-4 hover:bg-gray-700">Users</a>
                <a href="#" class="block py-2 px-4 hover:bg-gray-700">Settings</a>
            </nav>
            <div class="p-5 border-t border-gray-700">
                <button class="w-full bg-red-600 hover:bg-red-700 py-2 rounded">Logout</button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <h1 class="text-2xl font-semibold mb-5">Welcome, Admin!</h1>

            <div class="grid grid-cols-3 gap-4">
                <div class="p-6 bg-white shadow rounded-lg">
                    <h2 class="text-xl font-semibold">Total Users</h2>
                    <p class="text-gray-600 mt-2 text-3xl">1,245</p>
                </div>
                <div class="p-6 bg-white shadow rounded-lg">
                    <h2 class="text-xl font-semibold">Total Sales</h2>
                    <p class="text-gray-600 mt-2 text-3xl">$12,530</p>
                </div>
                <div class="p-6 bg-white shadow rounded-lg">
                    <h2 class="text-xl font-semibold">Active Sessions</h2>
                    <p class="text-gray-600 mt-2 text-3xl">342</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
