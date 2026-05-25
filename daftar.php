<?php
include 'koneksi.php';

if ($_POST) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO tb_users (username, email, password) VALUES ('$username', '$email', '$password')";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
        echo "Berhasil Daftar!";
    } else {
        echo "Gagal Daftar: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar</title>
</head>
<body>
  <center>
  <h2>Form Daftar</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" Requireb><br>
    <input type="email" name="email" placeholder="Email" Requireb><br>
    <input type="password" name="password" placeholder="Password" Requireb><br>
    <button type="submit">Daftar</button>
  </center>
</body>
</html>