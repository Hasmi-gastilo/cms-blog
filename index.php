<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ================= GAYA DASAR ================= */
        :root {
            --primary: #4f46e5;      /* Indigo */
            --primary-hover: #4338ca;
            --sidebar-bg: #0f172a;   /* Slate 900 */
            --sidebar-hover: #1e293b;
            --bg-color: #f1f5f9;     /* Slate 100 */
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --danger: #ef4444;
            --success: #10b981;
            --border: #e2e8f0;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; display: flex; height: 100vh; background-color: var(--bg-color); color: var(--text-main); overflow: hidden; }
        
        /* ================= SIDEBAR ================= */
        nav.sidebar { width: 260px; background-color: var(--sidebar-bg); color: white; display: flex; flex-direction: column; box-shadow: 2px 0 10px rgba(0,0,0,0.1); z-index: 20; }
        .sidebar-brand { padding: 24px; font-size: 20px; font-weight: 800; letter-spacing: -0.5px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar-brand svg { color: var(--primary); }
        .sidebar-menu { flex: 1; padding: 20px 12px; overflow-y: auto; }
        .sidebar-label { font-size: 11px; color: #94a3b8; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; margin: 0 12px 12px; display: block; }
        
        nav ul { list-style: none; padding: 0; margin: 0; }
        nav ul li { margin-bottom: 8px; }
        nav ul li a { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #cbd5e1; padding: 12px 16px; border-radius: 10px; font-weight: 500; font-size: 14px; transition: all 0.2s ease; }
        nav ul li a svg { width: 20px; height: 20px; opacity: 0.7; transition: all 0.2s; }
        nav ul li a:hover { background: var(--sidebar-hover); color: white; }
        nav ul li a:hover svg { opacity: 1; transform: scale(1.05); }
        nav ul li a.active { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }
        nav ul li a.active svg { opacity: 1; }

        /* ================= AREA KONTEN ================= */
        .content-wrapper { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        
        /* Header Kekinian */
        header.topbar { background: var(--card-bg); padding: 20px 32px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); z-index: 10; }
        .header-title { font-size: 18px; font-weight: 700; margin: 0; color: var(--text-main); }
        .user-profile { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; color: var(--text-muted); }
        .user-avatar { width: 36px; height: 36px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        main { flex: 1; padding: 32px; overflow-y: auto; }
        
        /* Footer Bersih */
        footer { text-align: center; padding: 16px; color: var(--text-muted); font-size: 13px; font-weight: 500; border-top: 1px solid var(--border); }

        /* ================= CARD & TABEL ================= */
        .card { background: var(--card-bg); padding: 28px; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 10px 15px -3px rgba(0,0,0,0.02); border: 1px solid rgba(226, 232, 240, 0.8); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .card-header h3 { margin: 0; font-size: 18px; font-weight: 700; color: var(--text-main); }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th, td { padding: 16px; text-align: left; vertical-align: middle; border-bottom: 1px solid var(--border); }
        th { font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; background: #f8fafc; }
        th:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        th:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        tbody tr { transition: background-color 0.2s ease; }
        tbody tr:hover { background-color: #f8fafc; }
        
        /* ================= TOMBOL ================= */
        .btn { padding: 10px 18px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px; font-family: inherit; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s ease; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 6px rgba(0,0,0,0.08); }
        .btn:active { transform: translateY(0); box-shadow: none; }
        .btn-tambah { background: var(--primary); color: white; }
        .btn-edit { background: #e0e7ff; color: var(--primary); padding: 8px 14px; font-size: 12px; }
        .btn-edit:hover { background: #c7d2fe; }
        .btn-hapus { background: #fee2e2; color: var(--danger); padding: 8px 14px; font-size: 12px; }
        .btn-hapus:hover { background: #fecaca; }
        .btn-batal { background: var(--bg-color); color: var(--text-main); }

        /* ================= MODAL & FORM ================= */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(6px); overflow-y: auto; }
        .modal-content { background-color: var(--card-bg); margin: 4% auto; padding: 32px; border-radius: 20px; width: 550px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); animation: zoomIn 0.3s cubic-bezier(0.16, 1, 0.3, 1); position: relative; }
        @keyframes zoomIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: var(--text-main); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px 16px; border: 1.5px solid var(--border); border-radius: 10px; box-sizing: border-box; font-family: inherit; font-size: 14px; transition: all 0.2s; background: #f8fafc; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: var(--primary); background: white; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .icon-sampah { background: #fee2e2; width: 70px; height: 70px; border-radius: 50%; display: inline-flex; justify-content: center; align-items: center; margin: 0 auto 20px; box-shadow: 0 0 0 10px #fef2f2; }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-brand">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path></svg>
        CMS Blog
    </div>
    <div class="sidebar-menu">
        <span class="sidebar-label">Menu</span>
        <ul>
            <li>
                <a href="#" onclick="loadPenulis(event)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    Kelola Penulis
                </a>
            </li>
            <li>
                <a href="#" onclick="loadArtikel(event)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    Kelola Artikel
                </a>
            </li>
            <li>
                <a href="#" onclick="loadKategori(event)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    Kelola Kategori
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="content-wrapper">
    <header class="topbar">
        <h2 class="header-title" id="page-title">Beranda Utama</h2>
        <div class="user-profile">
            <span style="color: #94a3b8; font-weight: 500;">Halo,</span> Admin
            <div class="user-avatar">A</div>
        </div>
    </header>
    
    <main id="main-content">
        <div class="card" style="text-align: center; padding: 60px 20px;">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 20px;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
            <h3 style="font-size: 24px; margin-bottom: 10px;">Selamat Datang di CMS</h3>
            <p style="color: var(--text-muted); font-size: 15px; max-width: 400px; margin: 0 auto;">Pilih menu navigasi di sebelah kiri untuk mulai mengelola penulis, artikel, atau kategori blog Anda.</p>
        </div>
    </main>

    <footer>
        &copy; 2026 Sistem Manajemen Blog
    </footer>
</div>

<div id="modalKategori" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle" style="margin-top:0; font-size: 20px;">Tambah Kategori</h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-top:-10px; margin-bottom:24px;">Lengkapi form di bawah ini untuk mengelola data.</p>
        <form id="formKategori" onsubmit="simpanKategori(event)">
            <input type="hidden" id="kategori_id" name="id">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Teknologi, Gaya Hidup..." required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea id="keterangan" name="keterangan" required rows="4" placeholder="Tuliskan keterangan singkat kategori..."></textarea>
            </div>
            <div style="text-align: right; margin-top: 30px; display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-batal" onclick="tutupModal('modalKategori')">Batal</button>
                <button type="submit" class="btn btn-tambah">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<div id="modalPenulis" class="modal">
    <div class="modal-content">
        <h3 id="modalTitlePenulis" style="margin-top:0; font-size: 20px;">Tambah Penulis</h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-top:-10px; margin-bottom:24px;">Lengkapi informasi profil penulis baru.</p>
        <form id="formPenulis" onsubmit="simpanPenulis(event)" enctype="multipart/form-data">
            <input type="hidden" id="penulis_id" name="id">
            <div class="grid-2">
                <div class="form-group">
                    <label>Nama Depan</label>
                    <input type="text" id="nama_depan" name="nama_depan" placeholder="Contoh: John" required>
                </div>
                <div class="form-group">
                    <label>Nama Belakang</label>
                    <input type="text" id="nama_belakang" name="nama_belakang" placeholder="Contoh: Doe" required>
                </div>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="user_name" name="user_name" placeholder="Pilih username unik" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password kuat">
                <small style="color:var(--danger); font-size:12px; display:none; margin-top:6px; font-weight:500;" id="hintPassword">*Kosongkan jika tidak ingin mengubah password lama.</small>
            </div>
            <div class="form-group">
                <label>Foto Profil <span style="color:#94a3b8; font-weight:normal;">(Opsional, JPG/PNG, Maks 2MB)</span></label>
                <input type="file" id="foto" name="foto" accept="image/*" style="border: 2px dashed var(--border); padding: 15px; background: transparent; cursor:pointer;">
            </div>
            <div style="text-align: right; margin-top: 30px; display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-batal" onclick="tutupModal('modalPenulis')">Batal</button>
                <button type="submit" class="btn btn-tambah">Simpan Penulis</button>
            </div>
        </form>
    </div>
</div>

<div id="modalArtikel" class="modal" style="padding-top: 20px;">
    <div class="modal-content" style="width: 700px;">
        <h3 id="modalTitleArtikel" style="margin-top:0; font-size: 20px;">Tambah Artikel</h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-top:-10px; margin-bottom:24px;">Tuliskan konten artikel blog terbaru Anda.</p>
        <form id="formArtikel" onsubmit="simpanArtikel(event)" enctype="multipart/form-data">
            <input type="hidden" id="artikel_id" name="id">
            
            <div class="form-group">
                <label>Judul Artikel</label>
                <input type="text" id="judul" name="judul" placeholder="Masukkan judul yang menarik..." required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Penulis</label>
                    <select id="id_penulis" name="id_penulis" required>
                        <option value="">-- Pilih Penulis --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select id="id_kategori" name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Isi Artikel</label>
                <textarea id="isi" name="isi" rows="8" placeholder="Mulai menulis konten di sini..." required></textarea>
            </div>

            <div class="form-group">
                <label>Gambar Cover <span style="color:#94a3b8; font-weight:normal;">(Wajib saat Tambah Baru, Maks 2MB)</span></label>
                <input type="file" id="gambar_artikel" name="gambar" accept="image/*" style="border: 2px dashed var(--border); padding: 15px; background: transparent; cursor:pointer;">
                <small style="color:var(--danger); font-size:12px; display:none; margin-top:6px; font-weight:500;" id="hintGambar">*Kosongkan jika tidak ingin mengganti gambar saat Edit.</small>
            </div>

            <div style="text-align: right; margin-top: 30px; display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-batal" onclick="tutupModal('modalArtikel')">Batal</button>
                <button type="submit" class="btn btn-tambah">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div id="modalHapus" class="modal">
    <div class="modal-content" style="width: 400px; text-align: center; padding: 40px 30px;">
        <div class="icon-sampah">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
            </svg>
        </div>
        <h3 style="margin: 0 0 12px 0; color: var(--text-main); font-size: 22px;">Konfirmasi Hapus</h3>
        <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 30px; line-height: 1.6;">Apakah Anda yakin? Data yang sudah dihapus tidak dapat dipulihkan kembali ke dalam sistem.</p>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button class="btn btn-batal" onclick="tutupModalHapus()" style="flex: 1; padding: 12px 0; justify-content:center;">Batalkan</button>
            <button class="btn btn-hapus" onclick="eksekusiHapus()" style="flex: 1; padding: 12px 0; justify-content:center; background:var(--danger); color:white;">Ya, Hapus Data</button>
        </div>
    </div>
</div>

<script>
    // Fungsi umum UI
    function setHeaderTitle(title) {
        document.getElementById('page-title').innerText = title;
    }

    function setActiveMenu(event) {
        if(event) {
            document.querySelectorAll('nav ul li a').forEach(el => el.classList.remove('active'));
            event.currentTarget.classList.add('active'); // pakai currentTarget agar ikon di dalam <a> tidak bermasalah
        }
    }

    function tutupModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    // ==========================================
    // LOGIKA MODAL HAPUS GLOBAL
    // ==========================================
    let targetHapusId = null;
    let targetHapusTipe = null;

    function bukaModalHapus(id, tipe) {
        targetHapusId = id;
        targetHapusTipe = tipe; 
        document.getElementById('modalHapus').style.display = 'block';
    }

    function tutupModalHapus() {
        document.getElementById('modalHapus').style.display = 'none';
        targetHapusId = null;
        targetHapusTipe = null;
    }

    async function eksekusiHapus() {
        if (!targetHapusId || !targetHapusTipe) return;
        const formData = new FormData();
        formData.append('id', targetHapusId);
        
        let url = '';
        if (targetHapusTipe === 'kategori') url = 'hapus_kategori.php';
        else if (targetHapusTipe === 'penulis') url = 'hapus_penulis.php';
        else if (targetHapusTipe === 'artikel') url = 'hapus_artikel.php';

        try {
            const res = await fetch(url, { method: 'POST', body: formData });
            const result = await res.json();
            
            if (result.status === 'success') {
                // 1. UPDATE TABELNYA DULU
                if (targetHapusTipe === 'kategori') fetchDataKategori();
                else if (targetHapusTipe === 'penulis') fetchDataPenulis();
                else if (targetHapusTipe === 'artikel') fetchDataArtikel();
                
                // 2. BARU TUTUP MODALNYA & KOSONGKAN VARIABEL
                tutupModalHapus();
            } else {
                alert('Gagal menghapus: ' + result.message);
                tutupModalHapus();
            }
        } catch (e) {
            console.error(e);
            alert("Terjadi kesalahan pada server saat menghapus data.");
            tutupModalHapus();
            fetchDataArtikel(); 

        }
    }

    // ==========================================
    // FUNGSI KELOLA KATEGORI
    // ==========================================
    function loadKategori(event) {
        setActiveMenu(event);
        setHeaderTitle("Kelola Kategori Artikel");
        document.getElementById('main-content').innerHTML = `
            <div class="card">
                <div class="card-header">
                    <h3>Daftar Kategori</h3>
                    <button class="btn btn-tambah" onclick="bukaModalKategori()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Kategori
                    </button>
                </div>
                <table>
                    <thead><tr><th>Nama Kategori</th><th>Keterangan</th><th width="160">Aksi</th></tr></thead>
                    <tbody id="tabel-kategori"><tr><td colspan="3" style="text-align:center; padding:30px;">Memuat data...</td></tr></tbody>
                </table>
            </div>`;
        fetchDataKategori();
    }

    async function fetchDataKategori() {
        try {
            const response = await fetch('ambil_kategori.php', { cache: 'no-store' });
            const data = await response.json();
            const tbody = document.getElementById('tabel-kategori');
            tbody.innerHTML = data.length === 0 ? '<tr><td colspan="3" align="center" style="color:#94a3b8; padding:40px;">Belum ada data kategori yang ditambahkan.</td></tr>' : '';
            data.forEach(item => {
                tbody.innerHTML += `<tr>
                <td><span style="background:#e0e7ff; color:#4338ca; padding:6px 12px; border-radius:8px; font-weight:700; font-size:12px;">${item.nama_kategori}</span></td>
                <td style="color:var(--text-muted);">${item.keterangan}</td>
                <td>
                    <button class="btn btn-edit" onclick="bukaModalKategori(${item.id})">Edit</button>
                    <button class="btn btn-hapus" onclick="bukaModalHapus(${item.id}, 'kategori')">Hapus</button>
                </td></tr>`;
            });
        } catch (error) { console.error(error); }
    }

    async function bukaModalKategori(id = 0) {
        document.getElementById('modalKategori').style.display = 'block';
        document.getElementById('formKategori').reset();
        document.getElementById('kategori_id').value = '';
        document.getElementById('modalTitle').innerText = id === 0 ? 'Tambah Kategori' : 'Edit Kategori';
        
        if (id !== 0) {
            const res = await fetch(`ambil_satu_kategori.php?id=${id}`);
            const data = await res.json();
            document.getElementById('kategori_id').value = data.id;
            document.getElementById('nama_kategori').value = data.nama_kategori;
            document.getElementById('keterangan').value = data.keterangan;
        }
    }

    async function simpanKategori(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        const url = formData.get('id') ? 'update_kategori.php' : 'simpan_kategori.php';
        const res = await fetch(url, { method: 'POST', body: formData });
        const result = await res.json();
        if(result.status === 'success') { tutupModal('modalKategori'); fetchDataKategori(); }
        else alert('Gagal: ' + result.message);
    }

    // ==========================================
    // FUNGSI KELOLA PENULIS
    // ==========================================
    function loadPenulis(event) {
        setActiveMenu(event);
        setHeaderTitle("Kelola Pengguna & Penulis");
        document.getElementById('main-content').innerHTML = `
            <div class="card">
                <div class="card-header">
                    <h3>Daftar Penulis</h3>
                    <button class="btn btn-tambah" onclick="bukaModalPenulis()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Penulis
                    </button>
                </div>
                <table>
                    <thead>
    <tr>
        <th>FOTO</th>
        <th>NAMA</th>
        <th>USERNAME</th>
        <th>PASSWORD</th>
        <th width="160">AKSI</th>
    </tr>
</thead>
                    <tbody id="tabel-penulis"><tr><td colspan="4" style="text-align:center; padding:30px;">Memuat data...</td></tr></tbody>
                </table>
            </div>`;
        fetchDataPenulis();
    }

    async function fetchDataPenulis() {
        const response = await fetch('ambil_penulis.php', { cache: 'no-store' });
        const data = await response.json();
        const tbody = document.getElementById('tabel-penulis');
        tbody.innerHTML = data.length === 0 ? '<tr><td colspan="4" align="center" style="color:#94a3b8; padding:40px;">Belum ada data penulis.</td></tr>' : '';
        data.forEach(item => {
            const fotoUrl = item.foto ? `uploads_penulis/${item.foto}` : 'uploads_penulis/default.png';
            let passwordTampil = item.password ? item.password.substring(0, 12) + '...' : '-';

            tbody.innerHTML += `<tr>
                <td>
                    <img src="${fotoUrl}" width="48" height="48" style="object-fit:cover; border-radius:8px; border: 1px solid #e2e8f0; background: #f8fafc;">
                </td>
                
                <td>
                    <span style="color:#334155; font-size:15px; font-weight: 500;">${item.nama_depan} ${item.nama_belakang}</span>
                </td>
                
                <td>
                    <span style="color:#3b82f6; background:#eff6ff; padding:4px 10px; border-radius:6px; font-size:13px;">${item.user_name}</span>
                </td>
                
                <td style="color:#94a3b8; font-size:14px;">
                    ${passwordTampil}
                </td>
                
                <td>
                    <button class="btn btn-edit" onclick="bukaModalPenulis(${item.id})">Edit</button>
                    <button class="btn btn-hapus" onclick="bukaModalHapus(${item.id}, 'penulis')">Hapus</button>
                </td>
            </tr>`;
        });
    }

    async function bukaModalPenulis(id = 0) {
        document.getElementById('modalPenulis').style.display = 'block';
        document.getElementById('formPenulis').reset();
        document.getElementById('penulis_id').value = '';
        
        const passInput = document.getElementById('password');
        const passHint = document.getElementById('hintPassword');
        
        if (id === 0) {
            document.getElementById('modalTitlePenulis').innerText = 'Tambah Penulis';
            passInput.required = true; passHint.style.display = 'none';
        } else {
            document.getElementById('modalTitlePenulis').innerText = 'Edit Penulis';
            passInput.required = false; passHint.style.display = 'block';
            const res = await fetch(`ambil_satu_penulis.php?id=${id}`);
            const data = await res.json();
            document.getElementById('penulis_id').value = data.id;
            document.getElementById('nama_depan').value = data.nama_depan;
            document.getElementById('nama_belakang').value = data.nama_belakang;
            document.getElementById('user_name').value = data.user_name;
        }
    }

    async function simpanPenulis(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        const url = formData.get('id') ? 'update_penulis.php' : 'simpan_penulis.php';
        const res = await fetch(url, { method: 'POST', body: formData });
        const result = await res.json();
        if(result.status === 'success') { tutupModal('modalPenulis'); fetchDataPenulis(); }
        else alert('Gagal: ' + result.message);
    }

    // ==========================================
    // FUNGSI KELOLA ARTIKEL
    // ==========================================
    function loadArtikel(event) { 
        setActiveMenu(event);
        setHeaderTitle("Kelola Konten Artikel");
        document.getElementById('main-content').innerHTML = `
            <div class="card">
                <div class="card-header">
                    <h3>Daftar Artikel</h3>
                    <button class="btn btn-tambah" onclick="bukaModalArtikel()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tulis Artikel
                    </button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Judul & Info</th>
                            <th>Kategori</th>
                            <th>Tanggal Publikasi</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-artikel"><tr><td colspan="5" style="text-align:center; padding:30px;">Memuat data...</td></tr></tbody>
                </table>
            </div>`;
        fetchDataArtikel();
    }

    async function fetchDataArtikel() {
        const response = await fetch('ambil_artikel.php', { cache: 'no-store' });
        const data = await response.json();
        const tbody = document.getElementById('tabel-artikel');
        tbody.innerHTML = data.length === 0 ? '<tr><td colspan="5" align="center" style="color:#94a3b8; padding:40px;">Belum ada artikel yang diterbitkan.</td></tr>' : '';
        data.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td><img src="uploads_artikel/${item.gambar}" width="80" height="56" style="object-fit:cover; border-radius:8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;"></td>
                    <td>
                        <div style="font-weight:700; color:var(--text-main); font-size:15px; margin-bottom:4px;">${item.judul}</div>
                        <div style="font-size:12px; color:var(--text-muted); display:flex; align-items:center; gap:4px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            Oleh: ${item.nama_depan} ${item.nama_belakang}
                        </div>
                    </td>
                    <td><span style="background:#e0e7ff; color:#4338ca; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700;">${item.nama_kategori}</span></td>
                    <td style="font-size:13px; color:#64748b;">${item.hari_tanggal}</td>
                    <td>
                        <button class="btn btn-edit" onclick="bukaModalArtikel(${item.id})">Edit</button>
                        <button class="btn btn-hapus" onclick="bukaModalHapus(${item.id}, 'artikel')">Hapus</button>
                    </td>
                </tr>`;
        });
    }

    async function loadDropdowns() {
        try {
            const resPenulis = await fetch('ambil_penulis.php');
            const dataPenulis = await resPenulis.json();
            const selPenulis = document.getElementById('id_penulis');
            selPenulis.innerHTML = '<option value="">-- Pilih Penulis --</option>';
            dataPenulis.forEach(p => { selPenulis.innerHTML += `<option value="${p.id}">${p.nama_depan} ${p.nama_belakang}</option>`; });

            const resKategori = await fetch('ambil_kategori.php');
            const dataKategori = await resKategori.json();
            const selKategori = document.getElementById('id_kategori');
            selKategori.innerHTML = '<option value="">-- Pilih Kategori --</option>';
            dataKategori.forEach(k => { selKategori.innerHTML += `<option value="${k.id}">${k.nama_kategori}</option>`; });
        } catch(e) { console.error("Gagal memuat dropdown", e); }
    }

    async function bukaModalArtikel(id = 0) {
        document.getElementById('modalArtikel').style.display = 'block';
        document.getElementById('formArtikel').reset();
        document.getElementById('artikel_id').value = '';
        
        await loadDropdowns();

        const fileInput = document.getElementById('gambar_artikel');
        const hintGambar = document.getElementById('hintGambar');

        if (id === 0) {
            document.getElementById('modalTitleArtikel').innerText = 'Tulis Artikel Baru';
            fileInput.required = true;
            hintGambar.style.display = 'none';
        } else {
            document.getElementById('modalTitleArtikel').innerText = 'Edit Artikel';
            fileInput.required = false; 
            hintGambar.style.display = 'block';

            const res = await fetch(`ambil_satu_artikel.php?id=${id}`);
            const data = await res.json();
            document.getElementById('artikel_id').value = data.id;
            document.getElementById('judul').value = data.judul;
            document.getElementById('id_penulis').value = data.id_penulis;
            document.getElementById('id_kategori').value = data.id_kategori;
            document.getElementById('isi').value = data.isi;
        }
    }

    async function simpanArtikel(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        const url = formData.get('id') ? 'update_artikel.php' : 'simpan_artikel.php';
        
        try {
            const res = await fetch(url, { method: 'POST', body: formData });
            const result = await res.json();
            if(result.status === 'success') { tutupModal('modalArtikel'); fetchDataArtikel(); } 
            else alert('Gagal: ' + result.message);
        } catch(e) { console.error(e); alert("Terjadi kesalahan pada server saat memproses data."); }
    }
</script>

</body>
</html>