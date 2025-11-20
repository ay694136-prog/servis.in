<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Servis.in - Bengkel Terpercaya</title>
  <style>
    /* Reset and base */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f7f9fc;
      color: #333;
      line-height: 1.6;
    }
    a {
      color: #ff6600;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }

    /* Container */
    .container {
      width: 90%;
      max-width: 1200px;
      margin: auto;
      padding: 20px 0;
    }

    /* Header */
    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 0;
      border-bottom: 1px solid #ddd;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .logo img {
      width: 60px;
      height: 60px;
      object-fit: contain;
    }
    .logo-text {
      font-size: 1.8rem;
      font-weight: 700;
      color: #0057b8; /* biru */
    }
    .logo-text .orange {
      color: #ff6600;
    }
    
    nav {
      font-size: 1rem;
    }
    nav a {
      margin-left: 20px;
      font-weight: 600;
    }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 80px 20px;
      background-color: white;
      margin-top: 40px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .hero h1 {
      font-size: 2.8rem;
      color: #0057b8;
      margin-bottom: 15px;
    }
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      color: #555;
    }
    .hero button {
      background-color: #ff6600;
      color: white;
      font-size: 1.1rem;
      border: none;
      padding: 15px 30px;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .hero button:hover {
      background-color: #e65500;
    }

    /* Footer */
    footer {
      text-align: center;
      font-size: 0.9rem;
      color: #777;
      margin: 50px 0 20px;
    }

  </style>
</head>
<body>

  <header class="container">
    <div class="logo">
      <!-- Icon dari gambar yang diupload -->
      <img src="https://i.imgur.com/icon.png" alt="https://i.imgur.com/icon.png" />
      <div class="logo-text">
        Servis<span class="orange">.in</span>
      </div>
    </div>
    <nav>
      <a href="#services">Layanan</a>
      <a href="#about">Tentang Kami</a>
      <a href="#contact">Kontak</a>
      <a href="a">Instagram</a>
      <a href="z">Whatsapps</a>
      <a href="z">Katalog</a>
    
    </nav>
  </header>

  <section class="hero container" id="hero">
    <h1>Servis.in - Bengkel Terpercaya Anda</h1>
    <p>Melayani perbaikan kendaraan dengan teknisi ahli dan peralatan modern.</p>
    <button onclick="window.location.href='#contact'">Hubungi Kami</button>
  </section>

  <!-- Bagian Layanan (mudah diedit) -->
  <section class="container" id="services" style="margin-top: 60px;">
    <h2 style="color:#0057b8; margin-bottom: 25px;">Layanan Kami</h2>
    <ul style="list-style: none; padding-left: 0; font-size:1.1rem; color:#444;">
      <li>🔧 Servis mesin dan kelistrikan</li>
      <li>🔩 Ganti oli dan tune-up berkala</li>
      <li>🚘 Pemeriksaan rem dan suspensi</li>
      <li>⚙️ Perbaikan transmisi dan kopling</li>
      <li>🔋 Penggantian aki dan komponen listrik</li>
    </ul>
  </section>

  <!-- Bagian Tentang Kami -->
  <section class="container" id="about" style="margin-top: 60px; background: #fff; padding: 20px; border-radius: 8px;">
    <h2 style="color:#0057b8;">Tentang Kami</h2>
    <p style="font-size:1.1rem; color:#444; margin-top: 15px;">
      Servis.in adalah bengkel kendaraan yang berkomitmen memberikan layanan terbaik dengan teknisi berpengalaman dan menggunakan peralatan canggih agar kendaraan Anda selalu dalam kondisi prima.
    </p>
  </section>

  <!-- Bagian Kontak -->
  <section class="container" id="contact" style="margin-top: 60px; margin-bottom: 60px;">
    <h2 style="color:#0057b8; margin-bottom: 25px;">Hubungi Kami</h2>
    <form style="max-width: 500px;">
      <label for="name" style="display: block; margin-bottom: 5px; font-weight: 600;">Nama:</label>
      <input type="text" id="name" name="name" placeholder="Nama lengkap" style="width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc;" />

      <label for="email" style="display: block; margin-bottom: 5px; font-weight: 600;">Email:</label>
      <input type="email" id="email" name="email" placeholder="Email Anda" style="width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc;" />

      <label for="message" style="display: block; margin-bottom: 5px; font-weight: 600;">Pesan:</label>
      <textarea id="message" name="message" placeholder="Tulis pesan Anda..." rows="5" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; margin-bottom: 15px;"></textarea>

      <button type="submit" style="background-color: #ff6600; color: white; border: none; padding: 12px 25px; font-size: 1rem; border-radius: 5px; cursor: pointer;">Kirim Pesan</button>
    </form>
  </section>

  <footer>
    &copy; 2024 Servis.in - Semua Hak Dilindungi
  </footer>

</body>
</html>