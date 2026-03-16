<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<?php

use LDAP\Result;

    $mysql = new mysqli('localhost','root','Admin!2024','texnomart',3306);

    if($mysql->connect_error){
        echo("failed connect !");
    }else{
        echo("ulanib oldik!") . ('</br>');
    }

    $query = "SELECT * FROM phones;";
    
    $result = mysqli_query($mysql,$query);

    if($result->num_rows > 0){
        $id = $result->fetch_all(MYSQLI_ASSOC);
    }
    
    ?>
<body class="mx-20">
    <table class="border-collapse border border-gray-800 w-full mt-10">

        <thead>
            <tr >
                <th class="border border-gray-800 ...">id</th>
                <th class="border border-gray-800 ...">name</th>
                <th class="border border-gray-800 ...">price</th>
                <th class="border border-gray-800 ...">count</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($id as $i):?>
            <tr>
                <td class="border border-gray-800 ..."><?php echo($i["id"])?></td>
                <td class="border border-gray-800 ..."><?php echo($i["name"])?></td>
                <td class="border border-gray-800 ..."><?php echo($i["price"])?></td>
                <td class="border border-gray-800 ..."><?php echo($i["count"])?></td>
            </tr>
              <?php endforeach?>
        </tbody>

    </table>

    
</body>
</html>