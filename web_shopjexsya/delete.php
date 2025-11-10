<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

include 'config.php';

if(isset($_GET['id'])) {
    $post_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Cek apakah post ini milik user
    $stmtCheck = $conn->prepare("SELECT * FROM posts WHERE id=? AND user_id=?");
    $stmtCheck->bind_param("ii", $post_id, $user_id);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if($result->num_rows > 0) {

        // Ambil semua gambar terkait
        $stmtImg = $conn->prepare("SELECT image_name FROM post_images WHERE post_id=?");
        $stmtImg->bind_param("i", $post_id);
        $stmtImg->execute();
        $resImg = $stmtImg->get_result();
        while($row = $resImg->fetch_assoc()){
            $imgPath = "assets/uploads/" . $row['image_name'];
            if(file_exists($imgPath)){
                unlink($imgPath); // hapus file gambar
            }
        }

        // Hapus data post (post_images otomatis kehapus karena FOREIGN KEY dengan ON DELETE CASCADE)
        $stmtDel = $conn->prepare("DELETE FROM posts WHERE id=?");
        $stmtDel->bind_param("i", $post_id);
        if($stmtDel->execute()){
            header("Location: main.php?deleted=1");
            exit;
        } else {
            echo "Gagal menghapus post: " . $stmtDel->error;
        }

    } else {
        echo "Post tidak ditemukan atau bukan milik Anda.";
    }

} else {
    echo "ID post tidak valid.";
}
?>