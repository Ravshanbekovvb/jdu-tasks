<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $con = new mysqli('localhost', 'root', 'Admin!2024', 'asaxiy');

    if ($con->connect_error) {
        die('DB Ulanish xatosi: ' . $con->connect_error);
    }

    $id = $con->real_escape_string($_POST['id']);

    $query = "DELETE FROM mahsulotlar WHERE id = $id";
    $result = $con->query($query);

    $con->close();

    if ($result) {
        echo('ochirildi!!!!');
    } else {
        echo($con->error);
    }
}
?>
