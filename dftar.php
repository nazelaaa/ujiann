<?php
include 'koneksi.php';

if ($_POST) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO tb_users (username, email, password) VALUES ('$username', '$email', '$password')";
    $hasil = mysqli_query($conn, $query);

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>daftar</title>
</head>
<body>
  <center>
    <h2>FORM DAFTAR</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required><br>
      <input type="text" name="email" placeholder="Email" required><br>
      <input type="text" name="password" placeholder="Password" required><br>
      <button type="Submit">Daftar</button>
  </center>
</body>
</html>