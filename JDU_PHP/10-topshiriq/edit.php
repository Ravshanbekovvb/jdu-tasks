<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
    <?php
    $con = new mysqli('localhost','root','Admin!2024','asaxiy');

    if($con){
        $id = $_GET['id'];
        echo('muvafaqiyatli ulandik ✔️ </br>');
        $query2 =  "SELECT * FROM mahsulotlar WHERE id = $id;";
        $datas = [];
        $result = $con->query($query2);

        if($result && $result->num_rows > 0){
            $datas = $result->fetch_assoc();
        }else {
            echo "Bazada hech qanday mahsulot yo‘q!";
        }

    }else{
        echo('ulana olmadik! ❌  </br>');
        exit();
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        

        $id = $_GET['id'];
        $name = $_POST['name'];
        $count = $_POST['count'];
        $price = $_POST['price'];

        $query = "
        UPDATE `asaxiy`.`mahsulotlar`
        SET name = '$name',  count =  $count,  price =  $price  
        WHERE id = $id;";

        $result = $con->query($query);

        if($result){
            header('Location: index.php');
            exit();
        }
    }
    ?>
<section class="bg-gray-50 dark:bg-gray-900">
  <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
      <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
          <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
              <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                 Edit your mahsulots
              </h1>
              <form class="space-y-4 md:space-y-6" action="" method="POST">
                  <div>
                      <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Edit name</label>
                      <input type="text" name="name"class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="🍋🍊🍑🥝🥭🍍🍓🍒🍌🍉" required value="<?php echo isset($datas['name']) ? $datas['name'] : '' ; ?>"
>
                  </div>
                  <div>
                      <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Edit count</label>
                      <input type="text" name="count" id="password" placeholder="12.." class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required value="<?php echo isset($datas['count']) ? $datas['count'] : '' ; ?>"
>
                  </div>
                  <div>
                      <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Edit price</label>
                      <input type="text" name="price" id="password" placeholder="300$" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required value="<?php echo isset($datas['price']) ? $datas['price'] : '' ; ?>"
>
                  </div>
                  <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">EDIT</button>
              </form>
          </div>
      </div>
  </div>
</section>    
</body>
</html>