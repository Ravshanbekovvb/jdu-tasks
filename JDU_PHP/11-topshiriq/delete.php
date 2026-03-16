<?php
include('db.php');
if($_GET['id']){

    $id = $_GET['id'];

    $query = 
    "DELETE FROM cars 
    WHERE id = $id";

    $result = $con->query($query);

    if($result){
        header('Location: index.php');
        exit();
    }
}
?>