<?php
$id = $_GET['id'];
require_once 'koneksi.php';
$query = "DELETE FROM mahasisw WHERE id='$id'";
$result = mysqli_query($conn, $query);
if ($result) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>