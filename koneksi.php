<?php
$conn = mysqli_connect("localhost", "root", "ferilyoman", "mini_kasir");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
