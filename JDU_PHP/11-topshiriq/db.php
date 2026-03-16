<?php
$con = new mysqli('localhost','root','Admin!2024','amazon',3306);

if($con){
    echo("muvvafaqiyatli ulandik ! ✔️ </br>");
}else{
    echo("ulanishda xatolik!");
}
?>