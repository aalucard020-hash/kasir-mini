<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Barang</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: #f5f7fa;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* CARD FORM */
.card {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    width: 350px;
    border: 1px solid #eaeaea;
}

h3 {
    margin-bottom: 20px;
    font-weight: 600;
}

/* INPUT */
.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    font-size: 14px;
    margin-bottom: 5px;
    color: #555;
}

input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 14px;
    transition: 0.2s;
}

input:focus {
    border-color: #111;
    outline: none;
}

/* BUTTON */
button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: #111;
    color: white;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
}

button:hover {
    opacity: 0.85;
}
</style>
</head>

<body>

<div class="card">
    <h3>Tambah Barang</h3>

    <form method="POST">
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" required>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" required>
        </div>

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>

<?php
include "koneksi.php";

if (isset($_POST['nama'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO barang VALUES ('', '$nama', '$harga', '$stok')");
}
?>