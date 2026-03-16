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

        </script>
    </head>

    <body class="flex h-full">
        <div class="w-[240px] border-r-2 border-black navbar">

            <div class="p-2 pb-0 border-b-2">
                <img src="./images/download.svg" alt="japan icon image" class="w-[210px]">
            </div>

            <nav class="flex flex-col justify-between h-[600px] p-5">
                <div class="flex flex-col gap-3">
                    <div class="font-medium text-xl text-gray-500 hover:text-gray-900 flex items-center gap-2">
                        <i class='bx bx-user'></i>
                        <a href="./">Students</a>
                    </div>
                    <div class="font-medium text-xl text-gray-500 hover:text-gray-900 flex items-center gap-2">
                        <i class='bx bx-id-card'></i>
                        <a href="./staffs.php">Staffs</a>
                    </div>
                    <div class="font-medium text-xl text-gray-500 hover:text-gray-900 flex items-center gap-2">
                        <i class='bx bx-group'></i>
                        <a href="./Groups.php">Groups</a>
                    </div>
                    <div 
                    class=" bg-gray-200 px-2 py-1 font-medium text-xl text-black flex items-center gap-2 border-blue-950 border rounded-md">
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
                 <div class="flex justify-center items-center text-5xl uppercase font-bold">
                    coming soon...
                </div>
                <!-- <div class="flex justify-between items-center">
                    <div class="text-3xl font-medium">Students</div>
                    <button class="bg-green-300 px-3 py-2 rounded-md uppercase font-bold">Add Student</button>
                </div>    
                

                <div class="relative overflow-x-auto rounded-lg">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    #
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Student Id
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Last Name
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-white border-b border-gray-300">
                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    Apple MacBook Pro 17"
                                </th>
                                <td class="px-6 py-4">
                                    Silver
                                </td>
                                <td class="px-6 py-4">
                                    Laptop
                                </td>
                                <td class="px-6 py-4">
                                    $2999
                                </td>
                                <td class="px-6 py-4">
                                    $2999
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div> -->
            
            </main>
        </div>

    </body>
</html>