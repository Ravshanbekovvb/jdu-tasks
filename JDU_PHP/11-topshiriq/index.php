<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<?php
include('db.php');

$query = "SELECT * FROM cars;";

$result = $con->query($query);
$datas = [];

if(isset($result)){
    $datas = $result->fetch_all(MYSQLI_ASSOC);
}else{
    echo("malumot bosh");
}

?>

<body class="m-3">

<h1 class="text-5xl font-bold my-2 bg-yellow-400 inline">List of Cars</h1>
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Product Image
                        </th>
                        <th scope="col" class="px-6 py-3">
                            name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Price
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Count
                        </th>
                        <th scope="col" class="px-6 py-3">
                            DELETE
                        </th>
                        <th scope="col" class="px-6 py-3">
                            EDIT
                        </th>
                    </tr>
                </thead>
                <tbody>
                   <?php foreach($datas as $data):?>
                     <tr class="bg-white border-b  border-gray-200">
                        <td class="px-6 py-4">
                            <img src="<?php echo $data['image_url']; ?>" class="w-10 h-10 rounded-full">
                        </td>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            <?php echo $data['name']; ?>
                        </th>
                        <td class="px-6 py-4">
                            <?php echo $data['count']; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php echo $data['price']; ?>
                        </td>
                        
                        <td class="w-5 text-center">
                            <a href="delete.php?id=<?php echo $data['id'];?>">🗑️</a>
                        </td>
                        <td class="w-5 text-center">
                            <a href="edit.php?id=<?php echo $data['id'];?>">📝</a>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="flex justify-center w-full mt-10">
            <a href="post.php">
                <button class="w-10 h-10 text-white rounded-full  bg-blue-400 hover:bg-blue-800 duration-200">+</button>
            </a>
        </div>
</body>
</html>