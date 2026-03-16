<?php 

// 1-topshiriq---------------------------------------------------------------------------------------------------------------->
// function ildiz($son){
//     try {
//         if($son<0){
//             throw new Exception('manfiy sonda ildiz bolmaydi');
//         }
//         echo sqrt($son);
//     } catch (Exception $err) {
//         echo $err->getMessage();
//     }

// }
// ildiz(5);
// ildiz(-10);
// ildiz(1);

// 2-topshiriq---------------------------------------------------------------------------------------------------------------->


function kopaytiring($son1, $son2){
    try {
        if(!is_numeric($son1) || !is_numeric($son2)){
            throw new Exception("ilitimos faqat son kiriting");
        }
        echo($son1 * $son2);
    } catch (Exception $th) {
        echo($th->getMessage());
    }
}

kopaytiring(6,5);