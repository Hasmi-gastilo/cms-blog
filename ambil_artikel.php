<?php
require 'koneksi.php';

$query = "SELECT artikel.id, artikel.gambar, artikel.judul, kategori_artikel.nama_kategori, 
                 penulis.nama_depan, penulis.nama_belakang, artikel.hari_tanggal 
          FROM artikel 
          JOIN kategori_artikel ON artikel.id_kategori = kategori_artikel.id 
          JOIN penulis ON artikel.id_penulis = penulis.id 
          ORDER BY artikel.id DESC";

$result = $conn->query($query);
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['judul'] = htmlspecialchars($row['judul']);
    $data[] = $row;
}
echo json_encode($data);
?>