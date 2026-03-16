<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
</head>

<?php
include('db.php');
$datas = [];
if(isset($_GET['id'])&& isset($_GET['role'])){
    $id = $_GET['id'] ? $_GET['id'] : '';
    $role = $_GET['role'] ? $_GET['role'] : '';
}

if(isset($_GET['id'])&& isset($_GET['role'])){
    $query4 = $role==="students" ? "SELECT * FROM students WHERE id = $id;" : "SELECT * FROM staffs WHERE id = $id;";

    $result2 = $con->query($query4);



    if($result2->num_rows > 0){
        $datas = $result2->fetch_assoc();
    }else{
        echo('xatolik edit php');
    }
}



if($_SERVER['REQUEST_METHOD'] ==="POST"){

    
    $name = $_POST['name'];
    $last_name = $_POST['last_name'];
    

    if($role === 'students'){
        $student_id = $_POST['studentId'];
        $query3 = "UPDATE $role set student_id = $student_id, name = '$name', last_name = '$last_name' WHERE id = $id;" ;
    }else if($role === 'staffs'){
        $position = $_POST['position'];
        $query3 = "UPDATE $role set name = '$name', last_name = '$last_name', position = '$position' WHERE id = $id;" ;
    }

    $result =  $con->query($query3);

    if($result){
        header("Location: ./");
    }else{
        echo('xatolik edit php');
    }
}


?>
    <body class="px-96 py-32 bg-purple-500">
        <div class="font-bold text-4xl pb-5">
            Edit <?php echo($role === 'students' ? "Student":'Staff')?>
        </div>
        
        <form method="POST">
            <div class="flex flex-col ">

            <!-- student -->
            <?php if($role === 'students'):?>
                <div>
                    <label for="first_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Student id</label>
                    <input type="number" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="2310532" required name="studentId" value="<?php echo($datas['student_id'] ? $datas['student_id']:'')?>"/>
                </div>
                <div>
                    <label for="last_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                    <input type="text" id="last_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Bekhruz" required name='name'
                    value="<?php echo($datas['name'] ? $datas['name']:'')?>"
                    />
                </div>
                <div>
                    <label for="company" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Last name</label>
                    <input type="text" id="company" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Ravshanbekov" required name="last_name"
                    value="<?php echo($datas['last_name'] ? $datas['last_name']:'')?>"
                    />
                </div>  

            <!-- staff -->
            <?php else: ?>

                <div>   
                    <label for="first_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                    <input type="text" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Bekhruz" required name="name"
                    value="<?php echo($datas['name'] ? $datas['name']:'')?>"
                    />
                </div>
                <div>
                    <label for="last_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Last name</label>
                    <input type="text" id="last_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Ravshanbekov" required name='last_name'
                    value="<?php echo($datas['last_name'] ? $datas['last_name']:'')?>"
                    />
                </div>
                <div>
                    <label for="company" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Position</label>
                    <input type="text" id="company" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Developer" required name="position"
                    value="<?php echo($datas['position'] ? $datas['position']:'')?>"
                    />
                </div> 
            <?php endif?>
                
            </div>

            <div class="flex justify-between px-[280px]">
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 mt-10">ADD</button>
                <button type="button" class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800 mt-10"><a href="./">CENCEL</a></button>
            </div>
        </form>
    </body>
</html>