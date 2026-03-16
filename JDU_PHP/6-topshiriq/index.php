<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>

<!-- 1-topshiriq -------------------------------------------------------------------------------------------------------------------->
    <form action="" class='flex flex-col justify-center items-center gap-2 w-full h-full' method="post">
    <label class='font-bold text-purple-900' for="fam">Familiyani kiriting:</label>    
    <input type="text" class='border px-1 rounded focus:outline-none' placeholder="Familiya..." id='fam' name="last_name">
    <label class='font-bold text-purple-900' for='ism'>ismni kiriting:</label>    
    <input type="text" class='border px-1 rounded focus:outline-none' placeholder="Ism..." id='ism' name="name">
    <button class="border rounded cursor-pointer px-1 bg-green-300 hover:bg-green-200" type="submit">POST</button>
    </form>    
    <?php 
    echo($_POST["name"] ?? "") . " " . ($_POST['last_name'] ?? "");
    ?>
<!-- 2-topshiriq -------------------------------------------------------------------------------------------------------------------->
  <!-- <form action="" method="post" class="flex flex-col justify-center items-center gap-3 w-full h-full">
        <label class="font-bold text-purple-900" for="id">Talaba ID:</label>
        <input type="text" class="border px-2 py-1 rounded focus:outline-none" placeholder="ID..." id="id" name="student_id">
        
        <label class="font-bold text-purple-900" for="ism">Ismingiz:</label>
        <input type="text" class="border px-2 py-1 rounded focus:outline-none" placeholder="Ism..." id="ism" name="name">

        <label class="font-bold text-purple-900" for="fam">Familiyangiz:</label>
        <input type="text" class="border px-2 py-1 rounded focus:outline-none" placeholder="Familiya..." id="fam" name="last_name">

        <label class="font-bold text-purple-900" for="viloyat">Viloyatni tanlang:</label>
        <select id="viloyat" name="region" class="border px-2 py-1 rounded focus:outline-none">
            <option selected disabled>Tanlash</option>    
            <option value="Toshkent">Toshkent</option>
            <option value="Samarqand">Samarqand</option>
            <option value="Buxoro">Buxoro</option>
            <option value="Andijon">Andijon</option>
            <option value="Farg‘ona">Farg‘ona</option>
            <option value="Namangan">Namangan</option>
            <option value="Xorazm">Xorazm</option>
            <option value="Qashqadaryo">Qashqadaryo</option>
            <option value="Surxondaryo">Surxondaryo</option>
            <option value="Jizzax">Jizzax</option>
            <option value="Sirdaryo">Sirdaryo</option>
            <option value="Navoiy">Navoiy</option>
            <option value="Qoraqalpog‘iston">Qoraqalpog‘iston</option>
        </select>

        <button class="border rounded cursor-pointer px-3 py-1 bg-green-500 hover:bg-green-200" type="submit">Yuborish</button>

        <div class="border-[2px] border-red-500 p-2">
            <?php 

    //   echo($_POST['student_id'] ?? "") . " " . 
    //      ($_POST['name'] ?? "") . " " . 
    //      ($_POST['last_name'] ?? "") . " " . 
    //      ($_POST['region'] ?? "");
        
        ?>
        </div>
</form> -->
<!-- 3-topshiriq -------------------------------------------------------------------------------------------------------------------->
<!-- <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="relative w-96">
        <div class="text-center font-semibold text-3xl m-5"> <?php
        // $login = 'behruz';
        // $password = 'behruz2005';

        // if (!isset($_POST['login']) || !isset($_POST['password'])) {
        //     echo("Ma'lumotlar yuborilmadi");
        // } elseif ($_POST['login'] === $login && $_POST['password'] === $password) {
        //     echo("Muvaffaqiyatli kirdingiz");            
        // } else {
        //      echo("Parol yoki login noto‘g‘ri");
        // }
        
        ?></div>
              <div class="bg-white p-8 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold text-center text-gray-800">Kirish</h2>
            <form class="mt-6 flex flex-col gap-4" method="Post">
                <div>
                    <label for="username" class="block text-gray-700 font-medium">Foydalanuvchi nomi</label>
                    <input type="text" id="username" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ismingiz..." name='login' required>
                </div>
                <div>
                    <label for="password" class="block text-gray-700 font-medium" >Parol</label>
                    <input type="password" id="password" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Parol..." required name='password'>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-500 transition">Kirish</button>
            </form>
        </div>

       

    </div>
</div> -->
</body>
</html>