<?php
$conn = mysqli_connect("localhost", "root", "", "undangan_sekolah");

if (!$conn) {
    die("koneksi gagal: " . mysqli_connect_error());
}
?>