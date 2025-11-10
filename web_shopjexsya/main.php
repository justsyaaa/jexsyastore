<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

include 'config.php';

// Cek apakah ada filter kategori
$selected_category = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Ambil data posts + user (sesuai kategori kalau dipilih)
if($selected_category > 0){
    $sql = "SELECT posts.*, users.username 
            FROM posts 
            JOIN users ON posts.user_id = users.id 
            WHERE posts.category_id = $selected_category
            ORDER BY posts.id DESC";
} else {
    $sql = "SELECT posts.*, users.username 
            FROM posts 
            JOIN users ON posts.user_id = users.id 
            ORDER BY posts.id DESC";
}
$result = $conn->query($sql);

// Hapus postingan
if(isset($_GET['delete'])){
    $delete_id = intval($_GET['delete']);
    $user_id = $_SESSION['user_id'];

    // Hapus semua gambar di folder + DB
    $images = $conn->query("SELECT image_name FROM post_images WHERE post_id=$delete_id");
    while($img = $images->fetch_assoc()){
        $path = "assets/uploads/".$img['image_name'];
        if(file_exists($path)) unlink($path);
    }
    $conn->query("DELETE FROM post_images WHERE post_id=$delete_id");
    $conn->query("DELETE FROM posts WHERE id=$delete_id");

    header("Location: main.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jexsya Official</title>
<style>
body { margin:0; font-family:sans-serif; background:#111; color:#fff; }
header{ width:100%; height:400px; position: relative; background:url('assets/img/offsya.jpg') center/cover; }
header::after{
    content:""; position:absolute; top:0; left:0; right:0; bottom:0;
    background: linear-gradient(270deg,#00ff00,#8000ff,#00bfff,#0040ff);
    background-size:600% 600%; animation:rgbMove 8s linear infinite;
    mix-blend-mode: overlay; opacity:0.6;
}
@keyframes rgbMove {0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}}
nav{ display:flex; justify-content:flex-end; padding:10px 20px; position:absolute; top:0; right:0; z-index:10; }
nav button{ padding:10px 20px; border:none; border-radius:5px; cursor:pointer; background:linear-gradient(270deg,#ff0000,#00ffff,#ff00ff,#00ff00); background-size:600% 600%; animation:neon 3s ease infinite; color:#fff; font-weight:bold; }
.main-bg{ width:100%; min-height:600px; background:url('assets/img/bg2.jpg') center/cover; padding:180px 20px; display:flex; flex-direction:column; align-items:center; }
.upload-button button{ padding:15px 30px; font-size:16px; border:none; border-radius:10px; cursor:pointer; background:linear-gradient(270deg,#ff0000,#00ffff,#ff00ff,#00ff00); background-size:600% 600%; animation:neon 3s ease infinite; color:#fff; font-weight:bold; }
.filter-bar{ margin:20px 0; }
.filter-bar select{ padding:10px; border-radius:8px; border:none; font-size:14px; cursor:pointer; }
.posts-container{ display:flex; flex-wrap:wrap; justify-content:center; gap:20px; width:100%; }
.post-card{ width:250px; background:rgba(0,0,0,0.5); border-radius:15px; padding:15px; box-shadow:0 0 20px rgba(255,255,255,0.2); text-align:center; position:relative; }
.post-card img{ width:100%; border-radius:10px; cursor:pointer; }
.delete-btn{ position:absolute; top:10px; right:10px; background:red; border:none; color:white; border-radius:50%; width:30px; height:30px; cursor:pointer; font-weight:bold; }
.modal{ display:none; position:fixed; z-index:20; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.8); opacity:0; transition:opacity .5s ease; }
.modal.show{ display:block; opacity:1; }
.modal-content{ background:#222; margin:100px auto; padding:20px; border-radius:10px; width:90%; max-width:500px; }
.modal-content input,.modal-content textarea,.modal-content select{ width:100%; padding:10px; margin-bottom:15px; border-radius:5px; border:none; font-size:14px; }
.modal-content button{ width:100%; padding:12px; border:none; border-radius:10px; background:linear-gradient(270deg,#ff0000,#00ffff,#ff00ff,#00ff00); background-size:600% 600%; animation:neon 3s ease infinite; color:#fff; font-weight:bold; cursor:pointer; }
.marquee-container{ position:fixed; bottom:0; width:100%; z-index:10; background:black; font-weight:bold; font-family:sans-serif; }
.marquee{ width:100%; overflow:hidden; white-space:nowrap; text-align:center; padding:10px 0; color:#fff; }
.marquee span{ display:inline-block; padding-left:100%; animation:scroll 15s linear infinite; }
@keyframes scroll{0%{transform:translateX(0);}100%{transform:translateX(-100%);}}
</style>
</head>
<body>

<nav>
    <form method="post" action="index.php">
        <button type="submit">Logout</button>
    </form>
</nav>

<header></header>

<div class="main-bg">

    <div class="upload-button">
        <button id="openModal">Upload Produk</button>
    </div>

    <!-- FILTER KATEGORI -->
    <div class="filter-bar">
        <form method="get" action="">
            <select name="category" onchange="this.form.submit()">
                <option value="0">Semua Kategori</option>
                <option value="4" <?= $selected_category==4 ? 'selected' : '' ?>>Pakaian</option>
                <option value="5" <?= $selected_category==5 ? 'selected' : '' ?>>Barang</option>
                <option value="6" <?= $selected_category==6 ? 'selected' : '' ?>>Akun Game/Sosmed</option>
            </select>
        </form>
    </div>

    <div class="posts-container">
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <?php
                    $imgRes = $conn->query("SELECT image_name FROM post_images WHERE post_id=".$row['id']." LIMIT 1");
                    $imgRow = $imgRes->fetch_assoc();
                    $img = $imgRow ? $imgRow['image_name'] : 'no-image.jpg';
                ?>
                <div class="post-card">
                    <?php if($row['user_id'] == $_SESSION['user_id']): ?>
                        <button class="delete-btn" onclick="if(confirm('Hapus produk ini?')) location.href='main.php?delete=<?php echo $row['id']; ?>';">×</button>
                    <?php endif; ?>
                    <img src="assets/uploads/<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" onclick="location.href='product.php?id=<?php echo $row['id']; ?>'">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <p>Rp <?php echo number_format($row['price']); ?></p>
                    <p style="font-size:12px;color:#ccc;">Oleh: <?php echo htmlspecialchars($row['username']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Tidak ada produk di kategori ini.</p>
        <?php endif; ?>
    </div>

</div>

<!-- Modal Upload -->
<div id="uploadModal" class="modal">
    <div class="modal-content">
        <h2>Upload Produk</h2>
        <form method="post" action="upload.php" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Judul Produk" required>
            <textarea name="description" placeholder="Deskripsi Produk" rows="3" required></textarea>
            <input type="number" name="price" placeholder="Harga" required>
            <input type="text" name="whatsapp" placeholder="Nomor WA" required>
            <input type="file" name="product_images[]" multiple required>
            <select name="category_id" required>
                <option value="">Pilih Kategori</option>
                <option value="4">Pakaian</option>
                <option value="5">Barang</option>
                <option value="6">Akun Game/Sosmed</option>
            </select>
            <button type="submit">Upload Sekarang</button>
        </form>
        <button onclick="closeModal()" style="margin-top:10px;">Tutup</button>
    </div>
</div>

<div class="marquee-container">
    <div class="marquee">
        <span>© Jexsya Official | Semua transaksi wajib melalui admin | Gunakan jasa admin untuk keamanan bersama!</span>
    </div>
</div>

<script>
document.getElementById('openModal').onclick = function(){ document.getElementById('uploadModal').classList.add('show'); }
function closeModal(){ document.getElementById('uploadModal').classList.remove('show'); }
</script>

</body>
</html>