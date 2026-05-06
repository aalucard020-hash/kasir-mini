<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang</title>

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
    padding: 40px;
    color: #333;
}

h3 {
    margin-bottom: 20px;
}

/* CARD */
.card {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #eaeaea;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 12px;
    text-align: left;
    font-size: 14px;
}

th {
    background: #fafafa;
    font-weight: 600;
}

tr {
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f9f9f9;
}

/* BUTTON */
.btn-hapus {
    color: #e53935;
    text-decoration: none;
    font-size: 13px;
}

.btn-hapus:hover {
    text-decoration: underline;
}

/* SUMMARY */
.summary {
    margin-top: 20px;
    padding: 15px;
    background: #fafafa;
    border-radius: 10px;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="card">
    <h3>Data Barang</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $total_barang = 0;
        $total_nilai = 0;

        $data = mysqli_query($conn, "SELECT * FROM barang");

        while ($d = mysqli_fetch_array($data)) {
            $total_barang++;
            $total_nilai += $d['harga'];

            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".$d['nama_barang']."</td>";
            echo "<td>Rp ".number_format($d['harga'],0,',','.')."</td>";
            echo "<td><a class='btn-hapus' href='hapus_barang.php?id=".$d['id_barang']."' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a></td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="summary">
        <strong>Total Barang:</strong> <?php echo $total_barang; ?> <br>
        <strong>Total Nilai:</strong> Rp <?php echo number_format($total_nilai,0,',','.'); ?>
    </div>
</div>

</body>
</html>