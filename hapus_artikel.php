<?php
// 1. Panggil koneksi database
require 'koneksi.php';

// 2. Pastikan output yang dikembalikan adalah format JSON
header('Content-Type: application/json');

// 3. Tangkap ID artikel yang dikirim via POST
$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'ID artikel tidak ditemukan!']);
    exit;
}

try {
    // LANGKAH A: Ambil nama file gambar dari database sebelum datanya dihapus
    $query_gambar = "SELECT gambar FROM artikel WHERE id = ?";
    $stmt_gambar = mysqli_prepare($conn, $query_gambar);
    mysqli_stmt_bind_param($stmt_gambar, "i", $id);
    mysqli_stmt_execute($stmt_gambar);
    $result = mysqli_stmt_get_result($stmt_gambar);
    $row = mysqli_fetch_assoc($result);

    // LANGKAH B: Hapus data artikel dari database
    $query_hapus = "DELETE FROM artikel WHERE id = ?";
    $stmt_hapus = mysqli_prepare($conn, $query_hapus);
    mysqli_stmt_bind_param($stmt_hapus, "i", $id);
    
    // Jika data di database berhasil dihapus...
    if (mysqli_stmt_execute($stmt_hapus)) {
        
        // LANGKAH C: Hapus juga file fisik gambarnya di dalam folder uploads_artikel/
        if ($row && !empty($row['gambar'])) {
            $path_gambar = "uploads_artikel/" . $row['gambar'];
            // Cek apakah file gambarnya benar-benar ada di folder
            if (file_exists($path_gambar)) {
                unlink($path_gambar); // Fungsi eksekusi hapus file fisik
            }
        }
        
        // Kirim respon sukses ke JavaScript
        echo json_encode(["status" => "success", "message" => "Artikel dan file gambar berhasil dihapus."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menghapus data dari database."]);
    }

} catch (Exception $e) {
    // Tangkap error jika ada masalah pada server/query
    echo json_encode(["status" => "error", "message" => "Sistem error: " . $e->getMessage()]);
}
?>