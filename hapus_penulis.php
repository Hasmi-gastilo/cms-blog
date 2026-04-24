<?php
require 'koneksi.php';
$id = $_POST['id'];

// Cek apakah penulis memiliki artikel (Poin C.2.a.6)
$cek_stmt = $conn->prepare("SELECT id FROM artikel WHERE id_penulis = ?");
$cek_stmt->bind_param("i", $id);
$cek_stmt->execute();
$cek_stmt->store_result();

if ($cek_stmt->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Penulis masih memiliki artikel, tidak dapat dihapus.']);
} else {
    // Ambil nama foto untuk dihapus dari folder
    $stmtFoto = $conn->prepare("SELECT foto FROM penulis WHERE id = ?");
    $stmtFoto->bind_param("i", $id);
    $stmtFoto->execute();
    $foto = $stmtFoto->get_result()->fetch_assoc()['foto'];
    
    if ($foto != 'default.png' && file_exists('uploads_penulis/' . $foto)) {
        unlink('uploads_penulis/' . $foto);
    }

    $stmt = $conn->prepare("DELETE FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
    $stmt->close();
}
$cek_stmt->close();
?>