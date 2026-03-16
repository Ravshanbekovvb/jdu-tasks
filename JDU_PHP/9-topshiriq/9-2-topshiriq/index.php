<?php
$con = new mysqli('localhost','root','Admin!2024','asaxiy');

if($con){
    echo('muvafaqiyatli ulandik');
}else{
    echo('ulana olmadik!');
    exit();
}


if($_SERVER['REQUEST_METHOD']== "POST"){
    if($_POST['password'] === $_POST['confirm_password']){
        $username = $_POST['username'];
        $parol = $_POST['password'];

        $query = "INSERT INTO userss(username,parol)
                  VALUES('$username','$parol')";

        $result = $con->query($query);
        if($result){
            echo('user kiritildi');
            header('Location: /users.php');
            exit();
        }else{
            echo('failed!');
            exit();
        }
    }else{
        echo('bir xil parol kiriting!!!');
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Registration</title>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center">Create an Account</h2>
    <form action="" method="POST" class="space-y-4">
      <div>
        <label for="username" class="block text-gray-700 mb-1">Username</label>
        <input type="text" name="username" id="username" placeholder="Enter your username" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-600" required />
      </div>
     
      <div>
        <label for="password" class="block text-gray-700 mb-1">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-600" required />
      </div>
      <div>
        <label for="confirm_password" class="block text-gray-700 mb-1">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-600" required />
      </div>
      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition duration-200">
        Register
      </button>
    </form>
  </div>
</body>
</html>
