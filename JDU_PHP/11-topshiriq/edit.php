<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body class="m-10">
<?php
include('db.php');

if(isset($_GET['id'])){
    $id= $_GET['id'];
    $query2 = "
    SELECT * FROM cars WHERE id = $id";

    $result = $con->query($query2);

    if($result->num_rows){
        $datas = $result->fetch_assoc();
    }
}



if($_SERVER['REQUEST_METHOD'] == "POST" && $_GET['id']){
    $id = $_GET['id'];
    $name = $_POST['name'];
    $count = $_POST['count'];
    $price = $_POST['price'];

    $image_url = $_FILES['image']['name'];
    $extension = pathinfo($image_url, PATHINFO_EXTENSION);
    $unique_image = uniqid(). '.' .$extension;
    $folder = 'images/'. $unique_image;
    $upload = move_uploaded_file($_FILES['image']['tmp_name'],$folder);

    if($upload){
        $query = 
        "UPDATE cars
        SET name ='$name', count =$count, price = $price, image_url = '$folder'
        WHERE id = $id;";

        $result = $con->query($query);

        if($result){
            header('Location: index.php');
            exit();
        }
    } 
}


?>
<form method="POST" enctype="multipart/form-data">
    <div class="grid gap-6 mb-6 md:grid-cols-2">
        <select name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full px-5">
            <option value="BMW">BMW</option>
            <option value="PORCHE">PORCHE</option>
            <option value="LAMBORGINI">LAMBORGINI</option>
            <option value="FERRARI">FERRARI</option>
            <option value="ASTON MARTIN">ASTON MARTIN</option>
            <option value="BYD">BYD</option>
            <option value="MERS">MERS</option>
        </select>
        <div>
            <label for="first_name" class="block mb-2 text-sm font-medium text-gray-900">Count</label>
            <input type="number" name="count" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="15" required value="<?php echo $datas['count'];?>"/>
        </div>
        <div>
            <label for="last_name" class="block mb-2 text-sm font-medium text-gray-900">price ($)</label>
            <input type="text" name="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="2000" required value="<?php echo $datas['price'];?>"/>
        </div>
        <div>
            <label for="file" class="block mb-2 text-sm font-medium text-gray-900">Image</label>
            <input type="file" name="image" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="image" required/>
        </div>  
        
    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">Submit</button>
</form>
    
</body>
</html>