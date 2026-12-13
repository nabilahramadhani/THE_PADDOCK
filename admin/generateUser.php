<?php
include_once __DIR__ . "/../config/koneksi.php";

$username = "admin";
$email = "admin@gmail.com";
$password = password_hash("123456", PASSWORD_DEFAULT);
$nama_admin = "Administrator Website";

$query = "SELECT * FROM admin WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {

    echo "Akun Admin Sudah Dibuat!";

} else {

    $query = "INSERT INTO admin
    (username, email, password, nama_admin)
    VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $username,
        $email,
        $password,
        $nama_admin
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Akun Admin Berhasil Dibuat!";
    } else {
        echo "Gagal Membuat akun!";
    }

}
?>
