<?php
include 'db.php';

$query = "SELECT * FROM users";
$result = mysqli_query($connection, $query);
// menyimpan hasil di variable $result
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Data User</title>
    </head>
    <body>
        <h2>Daftar User</h2>
        <a href="create.php">Tambah User</a><br><br>
        <!-- menautkan create.php untuk menambah user -->
        <table border="1">
            <!-- membuat table dengan 5 kolom -->
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <!-- mengisi tabel dengan data user untuk setiap baris query -->
            <tr>
                <!-- menampilkan -->
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td>
                    <!-- menambahkan 2 tautan untuk mengedit (update dan delete) -->
                    <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </body>
</html>