<?php
require 'koneksi.php';
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT id, id_penulis, id_kategori, judul, isi, gambar FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($data) {
    $data['judul'] = htmlspecialchars($data['judul']);
    $data['isi'] = htmlspecialchars($data['isi']);
}

echo json_encode($data);
$stmt->close();
?>