<?php
require 'koneksi.php';
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT id, nama_depan, nama_belakang, user_name, foto FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($data) {
    $data['nama_depan'] = htmlspecialchars($data['nama_depan']);
    $data['nama_belakang'] = htmlspecialchars($data['nama_belakang']);
    $data['user_name'] = htmlspecialchars($data['user_name']);
}
echo json_encode($data);
$stmt->close();
?>