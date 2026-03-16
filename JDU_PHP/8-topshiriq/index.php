<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <title>Document</title>
     <script>
        function toggleForm() {
            var form = document.getElementById("form-container");
            form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
        }
        function closeFrom(){
            var form = document.getElementById("form-container");
            form.style.display = "none";
        }
    </script>
</head>

    <?php
    $mysql = new mysqli('localhost','root','Admin!2024','asaxiy',3306);
    if($mysql->connect_error){
        echo("dbga ulanishda xatolik!");
    }else{
        echo('muvafaqiyatli ulanib oldik!');
    }

    $query = "SELECT * FROM users;";

    $result = mysqli_query($mysql,$query);
    $data = [];
    if($result->num_rows > 0 ){
        $data = $result->fetch_all(MYSQLI_ASSOC);
    }
?>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql2 = new mysqli('localhost', 'root', 'Admin!2024', 'asaxiy', 3306);

    if ($sql2->connect_error) {
        die('DB Ulanish xatosi: ' . $sql2->connect_error);
    }

    $name = $sql2->real_escape_string($_POST['name']);
    $last_name = $sql2->real_escape_string($_POST['last_name']);
    $phone_number = $sql2->real_escape_string($_POST['phone_number']);
    $region = $sql2->real_escape_string($_POST['region']);

    $query2 = "INSERT INTO users(name, last_name, phone_number, region) 
               VALUES ('$name', '$last_name', '$phone_number', '$region')";

    $result2 = $sql2->query($query2);

    $sql2->close();

    if ($result2) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Xatolik: " . $sql2->error;
    }
}
?>
        
 
<body class="mx-20">
    <table class="border-collapse border border-gray-400 w-full">
    <thead>
        <tr>
            <th class="border border-gray-300 ...">id</th>
            <th class="border border-gray-300 ...">name</th>
            <th class="border border-gray-300 ...">Last name</th>
            <th class="border border-gray-300 ...">phone number</th>
            <th class="border border-gray-300 ...">region</th>
        </tr>
    </thead>
    <tbody>
              <?php foreach($data as $d):?>
        <tr>
      
            <td class="border border-gray-300 ..."><?php echo($d['id'])?></td>
            <td class="border border-gray-300 ..."><?php echo($d['name'])?></td>
            <td class="border border-gray-300 ..."><?php echo($d['last_name'])?></td>
            <td class="border border-gray-300 ..."><?php echo($d['phone_number'])?></td>
            <td class="border border-gray-300 ..."><?php echo($d['region'])?></td>
         
        </tr>
            <?php endforeach?>
    </tbody>
</table>    
<div class="flex justify-center items-center my-20">
    <button type="button" class="rounded-full border w-5 h-5 flex justify-center items-center cursor-pointer hover:bg-gray-300 p-5" onclick="toggleForm()">+</button>
</div>

<div class="fixed top-0 left-[50%] -translate-x-[50%] w-[500px] border bg-purple-200/1 w-full backdrop-blur-[7px]">
    <form class="max-w-sm mx-auto my-5 hidden" id="form-container" method="POST">

    <div class="mb-5">
        <label for="email" class="block mb-2 text-sm font-medium text-gray-900 ">name:</label>
        <input type="text" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Bekhruz" required name="name"/>
    </div>

    <div class="mb-5">
        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 ">last name:</label>
        <input type="text" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required  placeholder="Ravshanbekov" name="last_name"/>
    </div>
    
    <div class="mb-5">
        <label for="email" class="block mb-2 text-sm font-medium text-gray-900">phone number:</label>
        <input type="text" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="+998944183810" required name="phone_number"/>
    </div>

    <div class="mb-5">
        <select value="" class="border rounded" name="region">
            <option name="Samarqand" id="">Samarqand</option>
            <option name="Buxoro" id="">Buxoro</option>
            <option name="Tashkent" id="">Tashkent</option>
            <option name="Xorazm" id="">Xorazm</option>
        </select>
    </div>

    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
    <button type='button' class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800 ml-48" onclick="closeFrom()">cencel</button>
    </form>
</div>
</body>
</html>