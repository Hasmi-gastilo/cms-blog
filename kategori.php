<?php
// Hubungkan ke database
require_once '../koneksi.php';

// Cek aksi apa yang diminta oleh JavaScript (default: view)
$action = isset($_GET['action']) ? $_GET['action'] : 'view';

if ($action == 'view') {
    // --- 1. MENAMPILKAN TABEL DATA ---
    $query = mysqli_query($conn, "SELECT * FROM kategori_artikel ORDER BY id DESC");
    ?>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Data Kategori Artikel</h3>
        <button onclick="loadFormKategori(0)" style="background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">+ Tambah Kategori</button>
    </div>
    <table>
        <tr>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th width="150">Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
            <td><?= htmlspecialchars($row['keterangan']) ?></td>
            <td>
                <button onclick="loadFormKategori(<?= $row['id'] ?>)" style="background: #007bff; color: white; padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer;">Edit</button>
                <button onclick="deleteKategori(<?= $row['id'] ?>)" style="background: #dc3545; color: white; padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer;">Hapus</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php

} elseif ($action == 'form') {
    // --- 2. MENAMPILKAN FORM TAMBAH/EDIT ---
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $nama_kategori = '';
    $keterangan = '';
    $title = "Tambah Kategori";

    // Jika ID lebih dari 0, berarti ini mode EDIT
    if ($id > 0) {
        $title = "Edit Kategori";
        $q = mysqli_query($conn, "SELECT * FROM kategori_artikel WHERE id = $id");
        if($data = mysqli_fetch_assoc($q)){
            $nama_kategori = $data['nama_kategori'];
            $keterangan = $data['keterangan'];
        }
    }
    ?>
    <h3><?= $title ?></h3>
    <div style="background: white; padding: 20px; border: 1px solid #ddd; border-radius: 5px; max-width: 600px;">
        <form id="formKategori" onsubmit="saveKategori(event)">
            <input type="hidden" name="id" value="<?= $id ?>">
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="<?= htmlspecialchars($nama_kategori) ?>" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Keterangan</label>
                <textarea name="keterangan" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; height: 100px; box-sizing: border-box;"><?= htmlspecialchars($keterangan) ?></textarea>
            </div>
            
            <div style="text-align: right;">
                <button type="button" onclick="loadContent('kategori')" style="background: #6c757d; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">Batal</button>
                <button type="submit" style="background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">Simpan Data</button>
            </div>
        </form>
    </div>
    <?php

} elseif ($action == 'save') {
    // --- 3. PROSES SIMPAN DATA (INSERT/UPDATE) ---
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    if ($id > 0) {
        $sql = "UPDATE kategori_artikel SET nama_kategori='$nama_kategori', keterangan='$keterangan' WHERE id=$id";
    } else {
        $sql = "INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES ('$nama_kategori', '$keterangan')";
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }

} elseif ($action == 'delete') {
    // --- 4. PROSES HAPUS DATA ---
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    // Cek apakah kategori sedang dipakai di tabel artikel
    $cek = mysqli_query($conn, "SELECT id FROM artikel WHERE id_kategori = $id");
    if (mysqli_num_rows($cek) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Kategori tidak dapat dihapus karena sedang digunakan pada artikel.']);
        exit;
    }

    $sql = "DELETE FROM kategori_artikel WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
}
?>