<?php
include 'db.php';

$id = $_GET['id']; //mengambil data id dr URL sebelumnya
$query = "DELETE FROM users WHERE id = $id"; //query buat hapus data user

if (mysqli_query($connection, $query)) {
    echo "Data berhasil dihapus.";
    header('Location: create.php');
}else{
    echo "Error: " . $query ."<br>" . mysqli_error($connection);
}
?>  