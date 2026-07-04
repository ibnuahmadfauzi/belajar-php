<?php

$header = "<h1>Belajar HTML Dasar</h1><p>Website sederhana menggunakan Semantic HTML.</p>";
$footer = "<p>&copy; 2026 Belajar HTML Dasar</p>";

$judul = "Selamat Datang";
$artikel = "<article>
<p>Selamat datang di website sederhana yang dibuat menggunakan HTML.Website ini terdiri dari tiga halaman yang saling terhubung melaluimenu navigasi.</p>
<p>Seluruh struktur halaman menggunakan Semantic HTML agar kode lebihrapi dan mudah dipahami.</p>
</article>";
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Beranda - Belajar HTML</title>
</head>

<body>
  <header>
    <?php echo $header; ?>
  </header>

  <nav>
    <a href="index.php">Beranda</a> |
    <a href="pages/profil.php">Profil</a> |
    <a href="pages/kontak.php">Kontak</a>
  </nav>

  <main>
    <section>
      <h2><?php echo $judul; ?></h2>

      <?php echo $artikel; ?>

    </section>

    <aside>
      <h3>Menu Cepat</h3>

      <ul>
        <li>Beranda</li>
        <li>Profil</li>
        <li>Kontak</li>
      </ul>
    </aside>
  </main>

  <footer>
    <?php echo $footer; ?>
  </footer>
</body>

</html>