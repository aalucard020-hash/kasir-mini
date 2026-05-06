<?php
function hitungDiskon($harga, $diskon) {
    $potongan = $harga * ($diskon / 100);
    return $harga - $potongan;
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Kasir</title>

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
.card {
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    width: 380px;
    border: 1px solid #eaeaea;
}

/* TITLE */
h2 {
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 600;
}

/* FORM */
.form-group {
    margin-bottom: 15px;
}

label {
    font-size: 13px;
    color: #555;
    margin-bottom: 5px;
    display: block;
}

input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 14px;
}

input:focus {
    border-color: #111;
    outline: none;
}

/* RESULT BOX */
.result {
    background: #f9fafb;
    padding: 15px;
    border-radius: 10px;
    margin-top: 15px;
    font-size: 14px;
    color: #333;
}

.result div {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
}

/* BUTTON */
button {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: #111;
    color: white;
    font-weight: 500;
    cursor: pointer;
}

button:hover {
    opacity: 0.85;
}
</style>
</head>

<body>

<div class="card">
    <h2>Transaksi</h2>

    <form method="POST" action="proses_transaksi.php">
        <div class="form-group">
            <label>Harga</label>
            <input type="number" id="harga" name="harga" required>
        </div>

        <div class="form-group">
            <label>Diskon (%)</label>
            <input type="number" id="diskon" name="diskon" value="0">
        </div>

        <div class="form-group">
            <label>Bayar</label>
            <input type="number" id="bayar" name="bayar" required>
        </div>

        <!-- PREVIEW -->
        <div class="result">
            <div><span>Total</span><span id="total">Rp 0</span></div>
            <div><span>Kembalian</span><span id="kembalian">Rp 0</span></div>
        </div>

        <button type="submit">Bayar Sekarang</button>
    </form>
</div>

<script>
function formatRupiah(angka) {
    return "Rp " + angka.toLocaleString("id-ID");
}

function hitung() {
    let harga = parseFloat(document.getElementById('harga').value) || 0;
    let diskon = parseFloat(document.getElementById('diskon').value) || 0;
    let bayar = parseFloat(document.getElementById('bayar').value) || 0;

    let total = harga - (harga * diskon / 100);
    let kembalian = bayar - total;

    document.getElementById('total').innerText = formatRupiah(total);
    document.getElementById('kembalian').innerText = formatRupiah(kembalian >= 0 ? kembalian : 0);
}

document.getElementById('harga').addEventListener('input', hitung);
document.getElementById('diskon').addEventListener('input', hitung);
document.getElementById('bayar').addEventListener('input', hitung);
</script>

</body>
</html>