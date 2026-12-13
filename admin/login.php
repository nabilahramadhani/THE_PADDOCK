<?php
session_start();
include "../config/koneksi.php";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Mencari username menggunakan prepared statement
    $query = "SELECT * FROM admin WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $data = mysqli_fetch_assoc($result);

        // Memeriksa password
        if (password_verify($password, $data['password'])) {

            session_regenerate_id(true);

            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_admin'] = $data['nama_admin'];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Password salah!";
        }

    } else {
        echo "Username tidak ditemukan!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - The Paddock</title>
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>

    <div class="login-box">

        <h2>LOGIN ADMIN THE PADDOCK</h2>

        <form method="POST">

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="login">Login</button>

        </form>

    </div>

</body>
</html>
