<!--2-topshiriq---------------------------------------------------------------------------------->
<?php
$string = 'behruz';
$integer = 100;
$float = 100.02;
$boolean = false;
$array = array('chevrolet','damas','gelik');
$object = ' class';
$object = null;

$x = 5;
$x = (string) $x;
// echo(gettype($x));
// echo($x);
?>
<!--3-topshiriq---------------------------------------------------------------------------------->
<!-- <?php
// $a = 5;
// $b = 10;
// $c = 15;

// function taqqosla($a,$b,$c){
//     if($a>$b && $a>$c ){
//         echo("$a katta");
//         if($b<$c){
//             echo("$b kichik");
//         }else{
//             echo("$c kichik");
//         };
//     }elseif ($b>$a && $b>$c){
//         echo("$b katta");
//         if($a<$c){
//             echo("$a kichik");
//         }else{
//             echo("$c kichik");
//         };
//     }
//     else{
//         echo("$c katta");
//         if($b<$a){
//             echo("$b kichik");
//         }else{
//             echo("$a kichik");
//         };
//     };
// };
// taqqosla(1,5,10)
?> -->
<!--4-topshiriq---------------------------------------------------------------------------------->

<?php
// function check($foiz){
//     if($foiz < 70){
//         return "$foiz ligi uchun fandan yiqildingiz!";
//     }elseif($foiz > 56 && $foiz < 70){
//         return '3 baho bilan otdingiz';
//     }elseif($foiz > 71 && $foiz < 81){
//         return '4 baho bilan otdinigz';
//     }else{
//         return '5 bilan otdingiz';
//     }
// };

// $baho = check(15550);
// echo("$baho");
?>
<!--5-topshiriq---------------------------------------------------------------------------------->
<?php 
$username = 'behruz';
$parol = 'behruz2005';

function check($user,$password){
    global $username,$parol;
    if($user === $username && $password === $parol){
        echo 'muvafaqiyatli kirdingiz';
    }else{
        echo "username yoki parol xato";
    };
};

check('behruz','behruz2005')
?>