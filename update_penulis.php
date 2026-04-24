<?php
require 'koneksi.php';

$id = $_POST['id'];
$nama_depan = $_POST['nama_depan'];
$nama_belakang = $_POST['nama_belakang'];
$user_name = $_POST['user_name'];

// Mengambil data lama untuk cek foto
$stmtLama = $conn->prepare("SELECT foto FROM penulis WHERE id = ?");
$stmtLama->bind_param("i", $id);
$stmtLama->execute();
$foto_lama = $stmtLama->get_result()->fetch_assoc()['foto'];
$stmtLama->close();

$foto = $foto_lama;

// Proses Upload jika ada foto baru
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $file = $_FILES['foto'];
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 2 MB.']);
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
    $foto = uniqid() . '.' . $ext;
    move_uploaded_file($file['tmp_name'], 'uploads_penulis/' . $foto);
    
    // Hapus foto lama jika bukan default.png
    if ($foto_lama != 'default.png' && file_exists('uploads_penulis/' . $foto_lama)) {
        unlink('uploads_penulis/' . $foto_lama);
    }
}

// Cek apakah password diganti
if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
    $stmt->bind_param("sssssi", $nama_depan, $nama_belakang, $user_name, $password, $foto, $id);
} else {
    $stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, foto=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama_depan, $nama_belakang, $user_name, $foto, $id);
}

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
}
$stmt->close();
?>