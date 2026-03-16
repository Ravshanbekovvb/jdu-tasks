<?php
$con = new mysqli('localhost','root','Admin!2024','asaxiy');

if($con){
    echo('muvafaqiyatli ulandik');

}else{
    echo('ulana olmadik!');
    exit();
}

$query = "SELECT * FROM `asaxiy`.`userss`";
$result = mysqli_query($con,$query);

if(isset($result)){
    if($result->num_rows){
        $datas = $result->fetch_all(MYSQLI_ASSOC);
    }
}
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
                    <th class="border p-2">Password</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datas as $data): ?>
                <tr class="text-center bg-gray-50 hover:bg-gray-100">
                    <td class="border p-2"><?php echo $data['id']; ?></td>
                    <td class="border p-2"><?php echo $data['username']; ?></td>
                    <td class="border p-2"><?php echo $data['parol']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>