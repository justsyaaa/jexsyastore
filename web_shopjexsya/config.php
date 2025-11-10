<?php
// Info database
$dbHost = "localhost";      // Biasanya localhost
$dbUser = "root";           // User default XAMPP
$dbPass = "";               // Password default kosong
$dbName = "web_shopjexsya"; // Nama database lo

// Koneksi ke MySQL
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>