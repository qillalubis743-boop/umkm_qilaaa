<?php
include 'co.php'; // Menghubungkan ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $np_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    // Query untuk memeriksa apakah username sudah ada
    $check_sql = "SELECT * FROM tb_user WHERE username = '$username'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        // Query untuk menambahkan pengguna baru
        $sql = "INSERT INTO tb_user (nama, username, password, no_hp, alamat) 
                VALUES ('$nama', '$username', '$password', '$np_hp', '$alamat')";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: login.php"); // Redirect ke halaman login setelah berhasil daftar
            exit();
        } else {
            $error = "Terjadi kesalahan: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar</title>
</head>
<body>
    <h2>Daftar Akun Baru</h2>
    <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="POST" action="">
        <label for="nama">Nama:</label>
        <input type="text" name="nama" required>
        <br>
        <label for="username">Username:</label>
        <input type="text" name="username" required>
        <br>
        <label for="password">Password:</label>
        <input type="password" name="password" required>
        <br>
        <label for="no_hp">Nomor Ponsel:</label>
        <input type="text" name="np_hp" required>
        <br>
        <label for="alamat">Alamat:</label>
        <textarea name="alamat" required></textarea>
        <br>
        <input type="submit" value="Daftar">
    </form>
</body>
</html>