<?php
$con = new mysqli('localhost','root','Admin!2024','asaxiy');

if($con){
    echo('muvafaqiyatli ulandik ✔️ </br>');

}else{
    echo('ulana olmadik! ❌  </br>');
    exit();
}

$query = "SELECT * FROM `asaxiy`.`mahsulotlar`";
$result = mysqli_query($con,$query);
$datas = [];
if($result){
    if($result->num_rows){
        $datas = $result->fetch_all(MYSQLI_ASSOC);
    }else{
    echo("table bo'sh ekan");
    }
}
?>
<?php
 if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql2 = new mysqli('localhost', 'root', 'Admin!2024', 'asaxiy', 3306);

    if ($sql2->connect_error) {
        die('DB Ulanish xatosi: ' . $sql2->connect_error);
    }

    $name = $sql2->real_escape_string($_POST['name']);
    $count = $sql2->real_escape_string($_POST['count']);
    $price = $sql2->real_escape_string($_POST['price']);

    $query2 = "INSERT INTO mahsulotlar(name, count, price) 
               VALUES ('$name', $count, $price);";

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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
     <script>
        function toggleForm() {
            var form = document.getElementById("form-container");
            form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
        }
        function closeFrom(){
            var form = document.getElementById("form-container");
            form.style.display = "none";
        }

        function deleteProduct(id) {
            
        fetch('delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert("Xatolik: " + data.error);
            }
        })
        .catch(error => console.error('Xatolik:', error));
    }
    </script>
    <title>User List</title>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold text-center mb-6">Mahsulotlar List</h1>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Count (dona)</th>
                    <th class="border p-2">Price ($)</th>
                    <th class="border p-2">Delete</th>
                    <th class="border p-2">Edit</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($datas as $data): ?>
                    <tr class="text-center bg-gray-50 hover:bg-gray-100">
                        <td class="border p-2"><?php echo $data['id']; ?></td>
                        <td class="border p-2"><?php echo $data['name']; ?></td>
                        <td class="border p-2"><?php echo $data['count']; ?></td>
                        <td class="border p-2"><?php echo $data['price']; ?></td>
                        <td class="border p-2 w-[10px] cursor-pointer">
                            <a href="#" onclick="deleteProduct(<?php echo $data['id']; ?>)"?>🗑️</a>
                        </td>
                        <td class="border p-2 w-[10px] cursor-pointer">
                            <a href="edit.php?id=<?php echo $data['id']?>">📝</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
    </div>
    <div class="flex justify-center items-center my-20">
        <button type="button" class="rounded-full border w-5 h-5 flex justify-center items-center cursor-pointer hover:bg-blue-800 p-10 bg-blue-700 text-white font-bold text-3xl" onclick="toggleForm()">+</button>
    </div>
    
</body>
<div class="fixed top-0 left-[50%] -translate-x-[50%] border bg-purple-200/1 w-full h-full backdrop-blur-[7px] hidden" id="form-container">
        <form class="max-w-sm mx-auto my-5" method="POST" >
            <div class="mb-5">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 ">mahsulot name:</label>
                <input type="text"  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required  placeholder="olma" name="name"/>
            </div>
  
            <div class="mb-5">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Count:</label>
                <input type="text"  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="12.." required name="count"/>
            </div>

            <div class="mb-5">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Price:</label>
                <input type="text" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="2000" required name="price"/>
            </div>

            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Submit
            </button>
            <button type='button' class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800 ml-48" onclick="closeFrom()">
                cencel
            </button>
        </form>
    </div>
</html>