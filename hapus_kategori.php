<?php
require 'koneksi.php';
$id = $_POST['id'];

// Cek apakah kategori masih dipakai di artikel (Poin C.2.c.4)
$cek_stmt = $conn->prepare("SELECT id FROM artikel WHERE id_kategori = ?");
$cek_stmt->bind_param("i", $id);
$cek_stmt->execute();
$cek_stmt->store_result();

if ($cek_stmt->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Kategori masih memiliki artikel, tidak dapat dihapus.']);
} else {
    $stmt = $conn->prepare("DELETE FROM kategori_artikel WHERE id = ?");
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