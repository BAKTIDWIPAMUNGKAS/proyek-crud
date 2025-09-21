<?php
include 'db_connect.php';
$id = $_GET['id'];
$sql = "DELETE FROM kontak WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
    exit();
}
mysqli_close($conn);
?>