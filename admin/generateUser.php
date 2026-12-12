<?php
include_once __DIR__ . "/../config/koneksi.php";

$username = "admin";
$email = "admin@gmail.com";
$password = password_hash("123456", PASSWORD_DEFAULT);
$nama_admin = "Administrator Website";

$cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {

    echo "Akun Admin Sudah Dibuat!";

} else {

    $query = "INSERT INTO admin
    (username, email, password, nama_admin)
    VALUES
    ('$username', '$email', '$password', '$nama_admin')";

    if (mysqli_query($conn, $query)) {
        echo "Akun Admin Berhasil Dibuat!";
    }
    else {
        echo "Gagal Membuat akun: " . mysqli_error($conn);
    }

}
?>
