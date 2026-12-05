<?php
$title = "Beranda - Immanuel Library";

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?= $title ?>
  </title>
  <link rel="stylesheet" href="styles/index.css">
</head>

<body>
  <?php require_once __DIR__ . "/components/landing/header.php" ?>


  <!-- ============ STATISTIK & FITUR ============ -->
  <section class="section">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">1.240</div>
        <div class="stat-label">Total Judul Buku</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">18</div>
        <div class="stat-label">Kategori Buku</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">64</div>
        <div class="stat-label">Penulis Terdaftar</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">312</div>
        <div class="stat-label">Anggota Aktif</div>
      </div>
    </div>

    <div class="section-title">
      <h2>Kenapa Pakai Perpustakaan Digital?</h2>
      <p>Fitur inti yang akan kita bangun bertahap sepanjang semester ini.</p>
    </div>
    <div class="feature-grid">
      <div class="feature-card">
        <div class="feature-icon"><svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
          </svg></div>
        <h3>Manajemen Buku</h3>
        <p>Tambah, ubah, dan kelola data buku beserta kategorinya dengan mudah.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 20h9" />
            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
          </svg></div>
        <h3>Data Penulis</h3>
        <p>Satu buku dapat memiliki beberapa penulis, dan satu penulis dapat menulis banyak buku.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 19v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1" />
            <circle cx="9" cy="7" r="3.5" />
            <path d="M22 19v-1a3.5 3.5 0 0 0-2.5-3.36" />
            <path d="M15.5 4.14a3.5 3.5 0 0 1 0 6.72" />
          </svg></div>
        <h3>Manajemen Pengguna</h3>
        <p>Setiap pengguna memiliki peran (admin/member) dan profil masing-masing.</p>
      </div>
    </div>
  </section>
  <?php require_once __DIR__ . "/components/landing/footer.php" ?>
</body>

</html>