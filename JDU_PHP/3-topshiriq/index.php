<!--2-topshiriq---------------------------------------------------------------------------------->
<?php 
// $i = 1;

// for ($i; $i < 100; $i++) {

//     if($i % 10 === 0){
//         echo(" <b>$i- <br/> </b/>");
//     }else{
//         echo("$i-");
//     }
 

// };
?>
<!--3-topshiriq---------------------------------------------------------------------------------->

<?php
// function karra($number, $end,){
//     $i = 1;
//     while($i < $end){
//         echo("$number x $i = " . ($number*$i) . "<br/>");
//         $i++;
//     }
// };

// karra(5,15)
?>

<!--4-topshiriq---------------------------------------------------------------------------------->

<?php 
$talabalar = ['behruz','behzod','sardor','Muhammadali','Mubina','Ibrohim','jasur'];

function printList($list){
    foreach ($list as $i){
        echo("<ul>");
        echo("<li>$i</li>");
        echo("</ul>");
    };
}

printList($talabalar);
?>
<!--5-topshiriq---------------------------------------------------------------------------------->


<?php
// function checkTub($number){
//     $i = 2;
//     if($number<2){
//         return "tub son emas 1";
//     }
//     while ($i < $number) {
//         if ($number % $i == 0) {
//             return "Tub son emas 2";
//         }
//         $i++;
//     }
//     return "tub son !";
// }

// $tekshir = checkTub(15);
// echo($tekshir);
?>