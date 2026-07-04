<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Kontak - Belajar HTML</title>
</head>

<body>
  <header>
    <h1>Hubungi Kami</h1>
    <p>Silakan kirimkan pesan kepada kami.</p>
  </header>

  <nav>
    <a href="../index.php">Beranda</a> | <a href="profil.php">Profil</a> |
    <a href="kontak.php">Kontak</a>
  </nav>

  <main>
    <section>
      <h2>Form Kontak</h2>

      <form action="#" method="post">
        <p>
          <label for="nama">Nama</label><br />
          <input type="text" id="nama" name="nama" />
        </p>

        <p>
          <label for="email">Email</label><br />
          <input type="email" id="email" name="email" />
        </p>

        <p>
          <label for="pesan">Pesan</label><br />
          <textarea id="pesan" name="pesan" rows="5" cols="40"></textarea>
        </p>

        <p>
          <input type="submit" value="Kirim" />
          <input type="reset" value="Reset" />
        </p>
      </form>
    </section>

    <aside>
      <h3>Informasi Kontak</h3>

      <p>Email: info@example.com</p>

      <p>Telepon: 0812-3456-7890</p>
    </aside>
  </main>

  <footer>
    <p>&copy; 2026 Belajar HTML Dasar</p>
  </footer>
</body>

</html>