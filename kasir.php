<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kasir</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: #f4f6f8;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* CARD */
.container {
    background: #ffffff;
    padding: 30px;
    border-radius: 14px;
    width: 360px;
    border: 1px solid #eaeaea;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.header h2 {
    font-size: 18px;
    font-weight: 600;
}

.logout {
    text-decoration: none;
    font-size: 13px;
    color: #888;
}

.logout:hover {
    color: #000;
}

/* FORM */
.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    font-size: 13px;
    color: #555;
    margin-bottom: 5px;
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
    padding: 11px;
    margin-top: 10px;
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

<div class="container">
    <div class="header">
        <h2>Kasir</h2>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <form method="POST" action="transaksi.php">
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" required>
        </div>

        <div class="form-group">
            <label>Diskon (%)</label>
            <input type="number" name="diskon" required>
        </div>

        <div class="form-group">
            <label>Bayar</label>
            <input type="number" name="bayar" required>
        </div>

        <button type="submit">Proses Transaksi</button>
    </form>
</div>

</body>
</html>