<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    display: flex;
    height: 100vh;
    background: #f5f7fa;
    color: #333;
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    background: #ffffff;
    border-right: 1px solid #e0e0e0;
    padding: 30px 20px;
}

.sidebar h2 {
    font-size: 18px;
    margin-bottom: 30px;
    font-weight: 600;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #555;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: 0.2s;
}

.sidebar a:hover {
    background: #f0f0f0;
    color: #000;
}

/* MAIN */
.main {
    flex: 1;
    padding: 40px;
}

.header {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
}

/* CARD */
.card {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #eaeaea;
    max-width: 400px;
}

.card p {
    color: #666;
    margin-top: 8px;
}

/* BUTTON */
.btn {
    display: inline-block;
    margin-top: 20px;
    margin-right: 10px;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: 0.2s;
}

/* primary */
.btn-primary {
    background: #111;
    color: #fff;
}

/* secondary */
.btn-secondary {
    background: #f0f0f0;
    color: #333;
}

.btn:hover {
    opacity: 0.85;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="barang.php">Tambah Barang</a>
    <a href="tampil_barang.php">Tampil Barang</a>
    <a href="kasir.php">Kasir</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="tampil_transaksi.php">Tampil Transaksi</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="header">Dashboard</div>

    <div class="card">
        <h3>Selamat Datang</h3>
        <p>Kelola data barang dengan tampilan yang sederhana dan efisien.</p>

        <a href="barang.php" class="btn btn-primary">Tambah Barang</a>
        <a href="tampil_barang.php" class="btn btn-primary">Tampil Barang</a>
        <a href="kasir.php" class="btn btn-secondary">Kasir</a>
        <a href="transaksi.php" class="btn btn-secondary">Transaksi</a>
        <a href="logout.php" class="btn btn-secondary">Logout</a>
    </div>
</div>

</body>
</html>