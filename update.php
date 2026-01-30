<?php
include 'db.php';

$id = $_GET['id']; //mengambil nilai id dari URL
$query = "SELECT * FROM users WHERE id = $id"; //menyiapkanj query dari form user sesuai id
$result = mysqli_query($connection, $query); //hasil
$user = mysqli_fetch_assoc($result); //mengambil form user dari hasil query dalam bentuk array assosiatif

if (isset($_POST['update'])) { //mengecek apakah form user sudah di submit dengan klik tombol update
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $query = "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id"; //menyiapkan data user yg sudah diperbarui berdasarkan id
    if (mysqli_query($connection, $query)) {
        echo "Data berhasil diperbarui";
        header('Location: create.php');
    }else{
        echo "Error: " . $query ."<br>" . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Edit Data User</title>
    </head>
    <body>
        <h2>Edit Data User</h2>
        <form method="POST" action="">
            <label>Nama :</label><br>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br>
            <label>email :</label><br>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br>
            <label>Telepon :</label><br>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required><br>
            <input type="submit" name="update" value="Perbarui Data">
        </form>
    </body>
</html>