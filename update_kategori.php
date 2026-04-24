<?php
require 'koneksi.php';
$id = $_POST['id'];
$nama = $_POST['nama_kategori'];
$keterangan = $_POST['keterangan'];

$stmt = $conn->prepare("UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
$stmt->bind_param("ssi", $nama, $keterangan, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
}
$stmt->close();
?>