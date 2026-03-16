<?php
 $idErr = $emailErr = $nameErr = $ageErr = '';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    $mail = $_POST['mail'];
    $name = $_POST['name'];
    $age = $_POST['age'];

    // ID
    if (!is_numeric($id)) {
        $idErr = "Invalid id format";
        
    }else{
        echo " <div class='text-2xl text-green-400 font-bold'>ID is correct!</div>";
    }

    // MAIL
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        
    }else{
        echo " <div class='text-2xl text-green-400 font-bold'>EMAIL is correct!</div>";
    }
    // NAME
    if (!ctype_alpha( $name)) {
        $nameErr = "Invalid name format";
    }else{
        echo " <div class='text-2xl text-green-400 font-bold'>NAME is correct!</div>";
    }
    // AGE
    if (!is_numeric($age)) {
        $ageErr = "Invalid age format";
  
    }else{
        echo " <div class='text-2xl text-green-400 font-bold'>AGE is correct!</div>";
    }

    
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body class="my-48 mx-[500px] bg-blue-950 ">
<form action="" method="POST">
   
    <label for="input-group-1" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your ID</label>
    <div class="text-red-500"><?php echo $idErr; ?></div>
    <input type="text" name="id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">


    <label for="input-group-1" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Your Email</label>
    <div class="text-red-500"><?php echo $emailErr; ?></div>
    <input type="mail" name="mail" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="name@flowbite.com">

    <label for="website-admin" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Username</label>
    <div class="text-red-500"><?php echo $nameErr; ?></div>
    <input type="text" id="website-admin" name="name" class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="elonmusk">

    <label for="website-adminn" class="block mb-2 mt-5 text-sm font-medium text-gray-900 dark:text-white">Age</label>
    <div class="text-red-500"><?php echo $ageErr; ?></div>
    <input type="text" name="age" class="bg-gray-50 border text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="19">

    <button type="submit" class="w-full mt-5 bg-blue-500 hover:bg-blue-600 py-2 rounded-md">SUBMIT</button>
</form>
</body>
</html>
