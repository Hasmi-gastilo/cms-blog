<?php
require 'koneksi.php';

$judul = $_POST['judul'];
$id_penulis = $_POST['id_penulis'];
$id_kategori = $_POST['id_kategori'];
$isi = $_POST['isi'];

// Generate Tanggal Otomatis (Sesuai kode di soal Poin C.2.b.3)
date_default_timezone_set('Asia/Jakarta');
$hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan = [
    1=>'Januari', 2=>'Februari', 3=>'Maret',
    4=>'April', 5=>'Mei', 6=>'Juni',
    7=>'Juli', 8=>'Agustus', 9=>'September',
    10=>'Oktober', 11=>'November', 12=>'Desember'
];
$sekarang = new DateTime();
$nama_hari = $hari[$sekarang->format('w')];
$tanggal = $sekarang->format('j');
$nama_bulan = $bulan[(int)$sekarang->format('n')];
$tahun = $sekarang->format('Y');
$jam = $sekarang->format('H:i');
$hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";

// Validasi Upload Gambar Wajib (Poin C.2.b.4)
if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] != 0) {
    echo json_encode(['status' => 'error', 'message' => 'Gambar artikel wajib diunggah.']);
    exit;
}

$file = $_FILES['gambar'];
if ($file['size'] > 2 * 1024 * 1024) {
    echo json_encode(['status' => 'error', 'message' => 'Ukuran maksimal 2 MB.']);
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$allowed = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($mime, $allowed)) {
    echo json_encode(['status' => 'error', 'message' => 'Format file harus JPG, PNG, atau GIF.']);
    exit;
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$gambar = uniqid() . '_artikel.' . $ext;
move_uploaded_file($file['tmp_name'], 'uploads_artikel/' . $gambar);

// Simpan ke Database
$stmt = $conn->prepare("INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $gambar, $hari_tanggal);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
}
$stmt->close();
?>