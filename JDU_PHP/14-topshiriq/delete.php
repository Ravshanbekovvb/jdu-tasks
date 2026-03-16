<?php
header('Content-Type: application/json'); 
include('db.php');
if($_SERVER['REQUEST_METHOD'] === "POST"){
    $id = $_POST['id'];
    $role = $_POST['role'];


    $query = $role === "student" ? "DELETE FROM students WHERE id = $id": "DELETE FROM staffs WHERE id = $id";

    $result = $con->query($query);

    if ($result) {
    echo json_encode(["success" => true, "message" => "Mahsulot o‘chirildi!"]);
} else {
    echo json_encode(["success" => false, "error" => $con->error]);
}

}