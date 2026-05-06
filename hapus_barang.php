<?php
include "koneksi.php";

// Cek apakah ada parameter id
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Amankan input sederhana
    $id = mysqli_real_escape_string($conn, $id);

    // Query hapus data
    $query = mysqli_query($conn, "DELETE FROM barang WHERE id_barang = '$id'");

    if ($query) {
        // Jika berhasil, kembali ke halaman utama
        header("Location: tampil_barang.php?hapus=sukses");
        exit;
    } else {
        // Jika gagal
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    // Jika tidak ada id
    header("Location: tampil_barang.php");
    exit;
}
?>