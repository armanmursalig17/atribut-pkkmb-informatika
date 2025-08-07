<?php
$koneksi = mysqli_connect("localhost", "root", "", "atribut_pkkmb");

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
}
?>
