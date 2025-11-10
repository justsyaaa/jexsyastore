<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $whatsapp = $_POST['whatsapp'] ?? '';
    $category_id = $_POST['category_id'] ?? 0;
    $user_id = $_SESSION['user_id'];

    // Cek apakah ada file yg dikirim
    $uploadedFiles = [];
    if (isset($_FILES['product_images']) && isset($_FILES['product_images']['name'])) {
        $fileNames = array_filter($_FILES['product_images']['name']); // filter kosong
        if (!empty($fileNames)) {
            $totalFiles = count($fileNames);
            if ($totalFiles > 5) $totalFiles = 5; // batas 5 gambar
            for ($i = 0; $i < $totalFiles; $i++) {
                $tmpFilePath = $_FILES['product_images']['tmp_name'][$i];
                if ($tmpFilePath != "") {
                    $newFileName = uniqid() . "_" . basename($_FILES['product_images']['name'][$i]);
                    $destination = "assets/uploads/" . $newFileName;
                    if (move_uploaded_file($tmpFilePath, $destination)) {
                        $uploadedFiles[] = $newFileName;
                    }
                }
            }
        }
    }

    // Simpan data ke database
    $stmt = $conn->prepare("INSERT INTO posts (title, description, price, whatsapp, category_id, user_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsii", $title, $description, $price, $whatsapp, $category_id, $user_id);
    if ($stmt->execute()) {
        $post_id = $stmt->insert_id;

        if (!empty($uploadedFiles)) {
            $stmtImg = $conn->prepare("INSERT INTO post_images (post_id, image_name) VALUES (?, ?)");
            foreach ($uploadedFiles as $imgName) {
                $stmtImg->bind_param("is", $post_id, $imgName);
                $stmtImg->execute();
            }
        }

        header("Location: main.php?success=1");
        exit;
    } else {
        echo "Error saat menambah post: " . $stmt->error;
    }
}
?>