<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f4f6f8;
}

/* CARD */
.card {
    background: #ffffff;
    padding: 35px;
    width: 340px;
    border-radius: 14px;
    border: 1px solid #eaeaea;
    text-align: center;
}

/* TITLE */
h2 {
    margin-bottom: 10px;
    font-weight: 600;
}

.subtitle {
    font-size: 13px;
    color: #777;
    margin-bottom: 25px;
}

/* INPUT */
.form-group {
    margin-bottom: 15px;
    text-align: left;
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
    transition: 0.2s;
}

input:focus {
    border-color: #111;
    outline: none;
}

/* BUTTON */
button {
    width: 100%;
    margin-top: 15px;
    padding: 11px;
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

/* FOOTER */
.footer {
    margin-top: 15px;
    font-size: 12px;
    color: #888;
}
</style>
</head>

<body>

<div class="card">
    <h2>Login</h2>
    <div class="subtitle">Silakan masuk ke akun Anda</div>

    <form method="POST" action="proses_login.php">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <div class="footer">
        Sistem Kasir • Aman & Cepat
    </div>
</div>

</body>
</html>