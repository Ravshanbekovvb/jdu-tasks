<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
    <title>Document</title>
</head>

<?php
if(isset($_GET['title'])){
    $title = $_GET['title'] ? $_GET['title'] : '';
}

if($_SERVER['REQUEST_METHOD']==="POST"){
    include('db.php');
    if($title === 'student'){

        $student_id = $_POST['studentId'];
        $name = $_POST['name'];
        $last_name = $_POST['last_name'];

        $query1 = 
        "INSERT INTO students (student_id, name, last_name)
        VALUES($student_id,'$name','$last_name');";

        $result = $con->query($query1);

        if($result){
            header('Location: ./');
        }else{
            echo('post qilinmadi');
        }
    }elseif($title === 'staff'){
        
        $name = $_POST['name'];
        $last_name = $_POST['last_name'];
        $postion = $_POST['position'];

        $query2 = 
        "INSERT INTO staffs(name, last_name, position)
        VALUES('$name','$last_name','$postion');";

        $result = $con->query($query2);

        if($result){
            header('Location: ./staffs.php');
        }else{
            echo('post qilinmadi');
        }
    }
}

?>
    <body class="px-96 py-32 bg-amber-500">
        <div class="font-bold text-4xl pb-5">
            Add <?php echo($title)?>
        </div>
        
        <form method="POST">
            <div class="flex flex-col ">

            <!-- student -->
            <?php if($title === 'student'):?>
                <div>
                    <label for="first_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Student id</label>
                    <input type="number" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="2310532" required name="studentId"/>
                </div>
                <div>
                    <label for="last_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                    <input type="text" id="last_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Bekhruz" required name='name'/>
                </div>
                <div>
                    <label for="company" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Last name</label>
                    <input type="text" id="company" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Ravshanbekov" required name="last_name"/>
                </div>  

            <!-- staff -->
            <?php else: ?>

                <div>   
                    <label for="first_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                    <input type="text" id="first_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Bekhruz" required name="name"/>
                </div>
                <div>
                    <label for="last_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Last name</label>
                    <input type="text" id="last_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Ravshanbekov" required name='last_name'/>
                </div>
                <div>
                    <label for="company" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Position</label>
                    <input type="text" id="company" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 " placeholder="Developer" required name="position"/>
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