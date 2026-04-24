<?php
require 'koneksi.php';
$query = "SELECT id, nama_depan, nama_belakang, user_name, password, foto FROM penulis ORDER BY id DESC";
$result = $conn->query($query);
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['nama_depan'] = htmlspecialchars($row['nama_depan']);
    $row['nama_belakang'] = htmlspecialchars($row['nama_belakang']);
    $row['user_name'] = htmlspecialchars($row['user_name']);
    $data[] = $row;
}
echo json_encode($data);
?>