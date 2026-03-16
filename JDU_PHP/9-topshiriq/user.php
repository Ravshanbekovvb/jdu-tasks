<?php
$users = [
    ["id" => 1, "name" => "Bekhruz", "last_name" => "Ravshanbekov", "email" => "bekhruz@example.com"],
    ["id" => 2, "name" => "Nazarbek", "last_name" => "Yuldashev", "email" => "nazarbek@example.com"],
    ["id" => 3, "name" => "Mahkam", "last_name" => "Toshpulatov", "email" => "mahkam@example.com"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>User List</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold text-center mb-6">User List</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Last Name</th>
                    <th class="border p-2">Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr class="text-center bg-gray-50 hover:bg-gray-100">
                    <td class="border p-2"><?php echo $user['id']; ?></td>
                    <td class="border p-2"><?php echo $user['name']; ?></td>
                    <td class="border p-2"><?php echo $user['last_name']; ?></td>
                    <td class="border p-2 text-blue-600 underline"><?php echo $user['email']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>