<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

include 'config.php';

// Ambil ID produk dari URL
if(!isset($_GET['id'])){
    echo "Produk tidak ditemukan.";
    exit;
}

$product_id = intval($_GET['id']);

// Ambil data produk utama
$stmt = $conn->prepare("SELECT posts.*, users.username FROM posts 
                        JOIN users ON posts.user_id = users.id 
                        WHERE posts.id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if(!$product){
    echo "Produk tidak ditemukan.";
    exit;
}

// Ambil semua gambar produk
$stmtImg = $conn->prepare("SELECT image_name FROM post_images WHERE post_id = ?");
$stmtImg->bind_param("i", $product_id);
$stmtImg->execute();
$resImg = $stmtImg->get_result();
$images = [];
while($row = $resImg->fetch_assoc()){
    $images[] = $row['image_name'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($product['title']) ?> - Jexsya Official</title>
<style>
body {
    margin: 0;
    font-family: sans-serif;
    background: #111;
    color: #fff;
}

/* Header bergaya RGB */
header {
    width: 100%;
    height: 300px;
    background-image: url('assets/uploads/<?= isset($images[0]) ? htmlspecialchars($images[0]) : "default.jpg" ?>');
    background-size: cover;
    background-position: center;
    position: relative;
}
header::after {
    content: "";
    position: absolute;
    top:0; left:0; right:0; bottom:0;
    background: linear-gradient(270deg, #00ff00, #8000ff, #00bfff, #0040ff);
    background-size: 600% 600%;
    animation: rgbMove 8s linear infinite;
    mix-blend-mode: overlay;
    opacity: 0.5;
}
@keyframes rgbMove {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

.container {
    max-width: 900px;
    margin: 30px auto;
    padding: 20px;
    background: rgba(0,0,0,0.6);
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(255,255,255,0.2);
}

.product-gallery {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
}
.product-gallery img {
    width: 250px;
    height: 250px;
    object-fit: cover;
    border-radius: 10px;
    cursor: pointer;
    transition: transform 0.2s ease;
}
.product-gallery img:hover {
    transform: scale(1.05);
}

/* Fullscreen overlay */
.fullscreen-view {
    display: none;
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.9);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
.fullscreen-view img {
    max-width: 95%;
    max-height: 95%;
    border-radius: 10px;
}
.fullscreen-view:active {
    display: none;
}

/* Tombol WA */
.wa-button {
    display: flex;
    align-items: center;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(270deg,#ff0000,#00ffff,#ff00ff,#00ff00);
    background-size: 600% 600%;
    animation: rgbMove 8s linear infinite;
    color: #fff;
    font-weight: bold;
    text-decoration: none;
}

/* Tombol Kembali */
.back-button {
    display: block;
    margin: 30px auto 10px;
    padding: 12px 25px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    background: linear-gradient(270deg,#ff0000,#00ffff,#ff00ff,#00ff00);
    background-size: 600% 600%;
    animation: rgbMove 8s linear infinite;
    color: #fff;
    font-weight: bold;
    text-decoration: none;
    text-align: center;
}

/* Footer */
footer {
    text-align: center;
    padding: 20px;
    color: #ccc;
    font-size: 14px;
}
</style>
</head>
<body>

<header></header>

<div class="container">
    <h1><?= htmlspecialchars($product['title']) ?></h1>
    <div class="product-info">
        <p><strong>Deskripsi:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <p><strong>Harga:</strong> Rp <?= number_format($product['price'],0,',','.') ?></p>
        <p><strong>Uploader:</strong> <?= htmlspecialchars($product['username']) ?></p>
    </div>

    <!-- Galeri gambar -->
    <div class="product-gallery">
        <?php if(!empty($images)): ?>
            <?php foreach($images as $img): ?>
                <img src="assets/uploads/<?= htmlspecialchars($img) ?>" alt="Gambar Produk" onclick="openFull(this.src)">
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada gambar untuk produk ini.</p>
        <?php endif; ?>
    </div>

    <a class="wa-button" href="https://wa.me/<?= preg_replace('/[^0-9]/','',$product['whatsapp']) ?>" target="_blank">
        <img src="assets/img/wa.jpg" alt="WA Logo" width="24" height="24"> ORDER SEKARANG
    </a>

    <a href="main.php" class="back-button">← Kembali ke Menu Utama</a>
</div>

<!-- Fullscreen viewer -->
<div class="fullscreen-view" id="fullscreen" onclick="closeFull()">
    <img id="fullImg" src="">
</div>

<footer>
    © Jexsya Official 2025 | Semua Transaksi Harus Menggunakan 
    Jasa Admin Agar Terhindar Dari Kejadian Yang Tidak Di
    Inginkan Dan Menyalahkan Admin Sistem Tanpa Jasa Admin
</footer>

<script>
function openFull(src) {
    document.getElementById('fullImg').src = src;
    document.getElementById('fullscreen').style.display = 'flex';
}
function closeFull() {
    document.getElementById('fullscreen').style.display = 'none';
}
</script>

</body>
</html>