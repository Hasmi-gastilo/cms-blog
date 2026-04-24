<?php
require 'koneksi.php';
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM kategori_artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($data) {
    $data['nama_kategori'] = htmlspecialchars($data['nama_kategori']);
    $data['keterangan'] = htmlspecialchars($data['keterangan']);
}
echo json_encode($data);
$stmt->close();
?>