<?php
require 'koneksi.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$id_penulis = $_POST['id_penulis'];
$id_kategori = $_POST['id_kategori'];
$isi = $_POST['isi'];

// Ambil data lama untuk mengecek gambar
$stmtLama = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmtLama->bind_param("i", $id);
$stmtLama->execute();
$gambar_lama = $stmtLama->get_result()->fetch_assoc()['gambar'];
$stmtLama->close();

$gambar = $gambar_lama;

// Cek apakah ada upload gambar baru
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $file = $_FILES['gambar'];
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'Ukuran maksimal 2 MB.']);
        exit;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif'])) {
        echo json_encode(['status' => 'error', 'message' => 'Format file harus JPG, PNG, atau GIF.']);
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $gambar = uniqid() . '_artikel.' . $ext;
    move_uploaded_file($file['tmp_name'], 'uploads_artikel/' . $gambar);
    
    // Hapus gambar lama (Poin C.2.b.8)
    if (file_exists('uploads_artikel/' . $gambar_lama)) {
        unlink('uploads_artikel/' . $gambar_lama);
    }
}

$stmt = $conn->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
$stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $gambar, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
}
$stmt->close();
?>