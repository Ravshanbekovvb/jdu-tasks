<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <title>Document</title>
        <script>
            function hideNavBar() {
                const navbar = document.querySelector('.navbar'); // ID orqali tanlash
                if (navbar.style.display === 'block' || navbar.style.display === '') {
                    navbar.style.display = 'none';
                } else {
                    navbar.style.display = 'block';
                }
            }
              function openModal(id) {
        const modal = document.querySelector('.modal');
        const idSpan = document.querySelector('.id');
        const confirmBtn = document.querySelector('.confirm-delete');

        idSpan.textContent = id; 
        confirmBtn.setAttribute('data-id', id); 

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.querySelector('.modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.close-modal').forEach(btn => {
            btn.addEventListener('click', closeModal);
        });

        document.querySelector('.confirm-delete').addEventListener('click', function() {
            const id = this.getAttribute('data-id'); 
            deleteProduct(id); 
        });
    });

   function deleteProduct(id) {
    fetch('delete.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams((
            {   
                id: id,
                role:'staff'
            }))
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); 
         location.reload();
        closeModal()
    })
    .catch(error => console.error('Xatolik:', error));
}
        </script>
    </head>

    <?php
    include('db.php');
    $title = '';
    $datas = [];
    $query = 'SELECT * from staffs;';
    try {
        $result = $con->query($query);

        if(!$result){
        throw new Exception('malumotlar togri kelmadi');
    }else if($result->num_rows > 0){
        $title='Staff';
        $datas = $result->fetch_all(MYSQLI_ASSOC);        
    }
    } catch (Exception $th) {
        echo($th . 'xatolik');
    }

    
    ?>

    <body class="flex h-full">
        <div class="w-[240px] border-r-2 border-black navbar">

            <div class="p-2 pb-0 border-b-2">
                <img src="./images/download.svg" alt="japan icon image" class="w-[210px]">
            </div>

            <nav class="flex flex-col justify-between h-[600px] p-5">
                <div class="flex flex-col gap-3">
                    <div class="font-medium text-xl text-gray-500 hover:text-gray-900 flex items-center gap-2">
                        <i class='bx bx-user'></i>
                        <a href="./index.php">Students</a>
                    </div>
                    <div 
                    class=" bg-gray-200 px-2 py-1 font-medium text-xl text-black flex items-center gap-2 border-blue-950 border rounded-md">
                        <i class='bx bx-id-card'></i>
                        <a href="./staffs.php">Staffs</a>
                    </div>
                    <div class="font-medium text-xl text-gray-500 hover:text-gray-900 flex items-center gap-2">
                        <i class='bx bx-group'></i>
                        <a href="./Groups.php">Groups</a>
                    </div>
                    <div class="font-medium text-xl text-gray-500 hover:text-gray-900 flex items-center gap-2">
                        <i class='bx bx-book'></i>
                        <a href="./Subjects.php">Subjects</a>
                    </div>
                </div>
                <div class="font-medium text-xl text-gray-500 hover:text-red-900 flex items-center gap-2">
                    <i class='bx bx-log-out bx-flashing'></i>
                    <a href="">Logout</a>
                </div>
            </nav>
        </div>


        <div class="bg-blue-100 w-full h-full flex flex-col">

            <header>
                <div class="bg-blue-200 w-full h-[79.88px] flex justify-between items-center">
                    <div class="flex justify-center items-center">
                
                    <i class='bx bx-menu-alt-left text-4xl cursor-pointer p-3' onclick="hideNavBar()"></i>
                
                    <div class="text-xl font-bold uppercase ">Student Attendance System</div>
                </div>

                <div class="px-5 flex justify-center items-center gap-2">
                    <i class='bx bx-user-circle text-2xl'></i>
                    <span class="text-xl">Admin</span>
                </div>
            </header>
            <main class="flex flex-col gap-5 p-5">
                <div class="flex justify-between items-center">
                    <div class="text-3xl font-medium"><?php echo($title).'s'?></div>
                    <button class="bg-green-300 px-3 py-2 rounded-md uppercase font-bold" >
                        <a href="./form.php?title=staff">Add </a><?php echo($title)?>
                    </button>
                </div>    
                

                <div class="relative overflow-x-auto rounded-lg">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    #
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Last Name
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Position
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($datas as $data):?>
                            <tr class="bg-white border-b border-gray-300">
                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    <?php echO($data['id']) ?>
                                </th>
                                <td class="px-6 py-4">
                                    <?php echO($data['name']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php echO($data['last_name']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php echO($data['position']) ?>
                                </td>
                                 <td class="px-6 py-2 text-2xl flex gap-5 items-center">
                                   
                                   <i class='bx bxs-trash text-red-600 cursor-pointer' 
                                   onclick="openModal(<?php echo($data['id'])?>)"></i>

                                     <a href="./edit.php?id=<?php echo $data['id'];?>&role=staffs">
                                        <i class='bx bx-edit-alt text-green-600'></i>
                                    </a>
                                </td> 
                            </tr>
                            <?php endforeach?>
                        </tbody>
                    </table>
                </div>
            
            </main>
        </div>

        <div class="h-screen w-screen overflow-hidden fixed hidden justify-center items-center z-10 bg-black/50 modal">
            <div class="bg-white w-[400px] h-[250px] border border-black rounded-lg flex flex-col justify-between items-center">
                <div class="relative pt-5">
                    <i class='bx bxs-error-circle text-6xl text-gray-600'></i>
                    <button class="close-modal text-gray-600 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 m-2 absolute top-0 left-[180px]">x</button>
                </div>
                <div class="text-center text-xl font-semibold">Are you sure you want to delete this product? <span class="id"></span></div>
                <div class="mb-5">
                    <button class="text-white bg-red-600 hover:bg-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5  confirm-delete">
                        Yes, I'm sure
                    </button>

                    <button class="close-modal py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 hover:bg-gray-100">No, cancel</button>
                </div>
            </div>
        </div>

    </body>
</html>