<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Syarat & Ketentuan</title>
<style>
body {
    font-family: sans-serif;
    background: #111;
    color: #fff;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background: rgba(0,0,0,0.85);
    padding: 30px;
    border-radius: 10px;
    width: 400px;
    text-align: left;
}
h2 {
    text-align: center;
    color: #0ff;
    margin-bottom: 20px;
}
p {
    line-height: 1.5;
    margin-bottom: 10px;
}
button {
    width: 100%;
    padding: 10px;
    margin-top: 20px;
    border: none;
    border-radius: 5px;
    background: linear-gradient(270deg,#ff0000,#00ffff,#ff00ff,#00ff00);
    background-size: 600% 600%;
    animation: neon 3s ease infinite;
    color: #fff;
    cursor: pointer;
    font-weight: bold;
}
@keyframes neon {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}
</style>
</head>
<body>
<div class="container">
    <h2>Syarat & Ketentuan</h2>
    <p>1. Semua transaksi wajib melalui admin.</p>
    <p>2. Data user tidak dibagikan ke pihak ketiga.</p>
    <p>3. User wajib menjaga kerahasiaan akun dan password.</p>
    <p>4. Admin berhak menyimpan data login dan riwayat transaksi.</p>
    <p>5. User wajib mengikuti peraturan dan tata tertib sistem.</p>
    
    <form method="post" action="main.php">
        <button type="submit">Setuju & Lanjut ke Main</button>
    </form>
</div>
</body>
</html>