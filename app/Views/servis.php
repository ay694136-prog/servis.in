<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Servis.in - Bengkel Online Terpercaya</title>




Set status
"
<style>
  /* --- Reset & Base --- */
  * {
    box-sizing: border-box;
  }
  body {
    margin: 0; 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f7f9fc;
    color: #333;
  }
  a {
    color: #ff6600;
    text-decoration: none;
  }
  a:hover {
    text-decoration: underline;
  }
  button {
    cursor: pointer;
  }
  
  /* --- Container --- */
  .container {
    max-width: 1100px;
    margin: auto;
    padding: 0 20px;
  }
  
  /* --- Header --- */
  header {
    background-color: #0057b8;
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  header h1 {
    font-size: 1.8rem;
    letter-spacing: 1.5px;
    margin: 0;
  }
  header h1 span {
    color: #ff6600;
  }
  nav a {
    margin-left: 20px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 0.1rem;
    transition: color 0.3s ease;
  }
  nav a:hover {
    color: #ffc480;
  }
  
  /* --- Hero Section --- */
  .hero {
    background: url('https://images.unsplash.com/photo-1596495577886-d920f1aa8286?auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
    height: 450px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
    padding: 0 20px;
    position: relative;
  }
  .hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 1;
  }
  .hero-content {
    position: relative;
    z-index: 2;
    max-width: 600px;
  }
  .hero h2 {
    font-size: 3rem;
    margin-bottom: 20px;
    line-height: 1.1;
  }
  .hero p {
    font-size: 1.2rem;
    margin-bottom: 30px;
  }
  .btn-primary {
    background-color: #ff6600;
    padding: 14px 40px;
    border: none;
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    border-radius: 5px;
    box-shadow: 0 5px 10px rgba(255,102,0,0.7);
    transition: background-color 0.3s ease;
  }
  .btn-primary:hover {
    background-color: #e65500;
  }
  
  /* --- Sections --- */
  section {
    margin: 60px 0;
  }
  section h3 {
    color: #0057b8;
    font-size: 2rem;
    margin-bottom: 20px;
    border-bottom: 4px solid #ff6600;
    padding-bottom: 6px;
    max-width: fit-content;
  }
  
  /* --- Bengkel List --- */
  .bengkel-list {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
    gap: 20px;
  }
  .bengkel-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 6px 15px rgb(0 0 0 / 0.1);
    transition: transform 0.3s ease;
  }
  .bengkel-card:hover {
    transform: translateY(-8px);
  }
  .bengkel-card h4 {
    margin-bottom: 12px;
    color: #0057b8;
  }
  .bengkel-info {
    font-size: 0.9rem;
    line-height: 1.3;
    margin-bottom: 12px;
  }
  .bengkel-card button {
    background-color: #ff6600;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    color: white;
    width: 100%;
  }
  .bengkel-card button:hover {
    background-color: #e65500;
  }
  
  /* --- Layanan List --- */
  .layanan-list {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(280px,1fr));
    gap: 20px;
  }
  .layanan-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 6px 15px rgb(0 0 0 / 0.1);
    padding: 20px;
    transition: box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .layanan-card:hover {
    box-shadow: 0 10px 20px rgb(0 0 0 / 0.15);
  }
  .layanan-card h4 {
    margin-bottom: 10px;
    color: #0057b8;
  }
  .layanan-card p {
    font-size: 0.95rem;
    flex-grow: 1;
  }
  .layanan-card .harga {
    margin-top: 12px;
    font-weight: 700;
    color: #ff6600;
  }
  
  .layanan-card button {
    background-color: #ff6600;
    padding: 10px;
    border: none;
    color: white;
    font-weight: 600;
    margin-top: 15px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
    width: 100%;
  }
  .layanan-card button:hover {
    background-color: #e65500;
  }
  
  /* --- Form Pemesanan --- */
  form {
    background: white;
    max-width: 600px;
    margin: auto;
    padding: 25px 35px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgb(0 0 0 / 0.1);
  }
  form h3 {
    margin-bottom: 25px;
    color: #0057b8;
    text-align: center;
  }
  label {
    display: block;
    font-weight: 600;
    margin: 15px 0 8px;
  }
  input[type="text"],
  input[type="email"],
  input[type="datetime-local"],
  select,
  textarea {
    width: 100%;
    padding: 10px 12px;
    font-size: 1rem;
    border-radius: 6px;
    border: 1.5px solid #ccc;
    transition: border-color 0.3s ease;
    resize: vertical;
  }
  input[type="text"]:focus,
  input[type="email"]:focus,
  input[type="datetime-local"]:focus,
  select:focus,
  textarea:focus {
    outline: none;
    border-color: #ff6600;
  }
  textarea {
    min-height: 90px;
  }
  form button[type="submit"] {
    margin-top: 25px;
    background-color: #ff6600;
    border: none;
    color: white;
    padding: 13px 0;
    width: 100%;
    font-weight: 700;
    font-size: 1.1rem;
    border-radius: 8px;
    transition: background-color 0.3s ease;
  }
  form button[type="submit"]:hover {
    background-color: #e65500;
  }
  
  /* --- Riwayat Layanan (contoh) --- */
  .riwayat-list {
    max-width: 700px;
    margin: auto;
  }
  .riwayat-item {
    background: white;
    box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
    border-radius: 8px;
    margin-bottom: 16px;
    padding: 18px;
  }
  .riwayat-item h5 {
    margin: 0 0 8px;
    color: #0057b8;
  }
  .riwayat-meta {
    font-size: 0.875rem;
    color: #777;
    margin-bottom: 8px;
  }
  .riwayat-note {
    font-size: 0.95rem;
  }
  
  /* --- Ulasan Pelanggan --- */
  .ulasan-list {
    max-width: 800px;
    margin: auto;
  }
  .ulasan-item {
    background: white;
    box-shadow: 0 4px 12px rgb(0 0 0 / 0.05);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 18px;
  }
  .ulasan-rating {
    color: #ff6600;
    font-weight: 700;
    margin-bottom: 6px;
  }
  .ulasan-komentar {
    font-size: 1rem;
    color: #444;
  }
  
  /* --- Footer --- */
  footer {
    background-color: #0057b8;
    color: white;
    text-align: center;
    padding: 18px 20px;
    font-size: 0.9rem;
    letter-spacing: 0.05rem;
  }

  /* Responsive */
  @media screen and (max-width: 768px) {
    .hero h2 {
      font-size: 2.3rem;
    }
    .hero p {
      font-size: 1rem;
    }
  }
</style>
</head>
<body>

<header class="container">
  <h1>Servis.<span>in</span></h1>
  <nav>
    <a href="#bengkel">Bengkel</a>
    <a href="#layanan">Layanan</a>
    <a href="#pemesanan">Pesan Servis</a>
    <a href="#riwayat">Riwayat</a>
    <a href="#ulasan">Ulasan</a>
  </nav>
</header>

<section class="hero">
  <div class="hero-content container">
    <h2>Solusi Praktis Servis Kendaraan Terpercaya</h2>
    <p>Pesan servis dari bengkel dan mekanik terbaik dengan mudah, cepat, dan aman.</p>
    <button class="btn-primary" onclick="document.getElementById('pemesanan').scrollIntoView({behavior:'smooth'})">Pesan Sekarang</button>
  </div>
</section>

<section id="bengkel" class="container">
  <h3>Bengkel Terdekat</h3>
  <div class="bengkel-list" id="bengkel-list">
    <!-- Bengkel akan dimuat JS -->
  </div>
</section>

<section id="layanan" class="container">
  <h3>Daftar Layanan Populer</h3>
  <div class="layanan-list" id="layanan-list">
    <!-- Layanan akan dimuat JS -->
  </div>
</section>

<section id="pemesanan" class="container">
  <form id="form-pemesanan">
    <h3>Formulir Pemesanan Servis</h3>
    <label for="pelanggan">Pilih Pengguna (Pelanggan)</label>
    <select id="pelanggan" required></select>

    <label for="kendaraan">Pilih Kendaraan</label>
    <select id="kendaraan" required></select>

    <label for="bengkel-pesan">Pilih Bengkel</label>
    <select id="bengkel-pesan" required></select>

    <label for="layanan-pesan">Pilih Layanan</label>
    <select id="layanan-pesan" required></select>

    <label for="tanggal-waktu">Pilih Waktu Servis</label>
    <input type="datetime-local" id="tanggal-waktu" required />

    <label for="catatan">Catatan Tambahan</label>
    <textarea id="catatan" placeholder="Opsional" rows="4"></textarea>

    <button type="submit">Kirim Pesanan</button>
  </form>
  <p id="status-pemesanan" style="text-align:center; margin-top:15px; color: green; font-weight: 600;"></p>
</section>

<section id="riwayat" class="container">
  <h3>Riwayat Layanan</h3>
  <div class="riwayat-list" id="riwayat-list">
    <!-- Riwayat layanan contoh -->
  </div>
</section>

<section id="ulasan" class="container">
  <h3>Ulasan Pelanggan</h3>
  <div class="ulasan-list" id="ulasan-list">
    <!-- Ulasan contoh -->
  </div>
</section>

<footer>
  &copy; 2024 Servis.in - Bengkel Online Terpercaya
</footer>

<script>
  /********************
   * Dummy Data Simulasi
   ********************/
  const pengguna = [
    {id: 1, nama: "Rizky Ahmad"},
    {id: 2, nama: "Sari Dewi"},
    {id: 3, nama: "Budi Santoso"},
  ];

  const kendaraan = [
    {id: 1, id_pengguna: 1, merek: "Honda", model:"Vario 150", tahun:2021, plat_nomor:"B1234XYZ"},
    {id: 2, id_pengguna: 1, merek: "Toyota", model:"Avanza", tahun:2017, plat_nomor:"B5678ABC"},
    {id: 3, id_pengguna: 2, merek: "Yamaha", model:"NMAX", tahun:2020, plat_nomor:"D4321HJU"},
  ];

  const bengkel = [
    {id: 1, nama:"Bengkel Motor Riang", alamat:"Jl. Melati No.12", telepon:"0812-3456-7890"},
    {id: 2, nama:"Sentra Servis Mobil", alamat:"Jl. Merdeka No.45", telepon:"0813-9988-7766"},
  ];

  const layanan = [
    {id:1, id_bengkel:1, nama:"Servis Mesin", deskripsi:"Perbaikan dan perawatan mesin motor kendaraan.", harga:150000, kategori:"perawatan"},
    {id:2, id_bengkel:1, nama:"Ganti Oli", deskripsi:"Penggantian oli kendaraan berkualitas.", harga:60000, kategori:"perawatan"},
    {id:3, id_bengkel:2, nama:"Perbaikan Rem", deskripsi:"Servis dan perbaikan sistem rem mobil.", harga:200000, kategori:"perbaikan"},
    {id:4, id_bengkel:2, nama:"Tune-Up Berkala", deskripsi:"Tune-up mesin mobil secara menyeluruh.", harga:250000, kategori:"perawatan"},
  ];

  const riwayat = [
    {id: 1, id_kendaraan:1, id_pemesanan: 101, layanan_dilakukan:"Ganti oli, cek mesin", kilometer:5000, tanggal_layanan:"2023-12-15 10:00", catatan:"Semua berjalan lancar"},
    {id: 2, id_kendaraan:2, id_pemesanan: 102, layanan_dilakukan:"Perbaikan rem belakang", kilometer:12000, tanggal_layanan:"2023-11-02 14:30", catatan:"Rem sudah normal"},
  ];

  const ulasan = [
    {id:1, id_pemesanan:101, id_pengguna:1, peringkat:5, komentar:"Servis cepat dan mekanik sangat ramah."},
    {id:2, id_pemesanan:102, id_pengguna:2, peringkat:4, komentar:"Hasil baik, harga masuk akal."}
  ];

  /********************
   * DOM Element Ref
   ********************/
  const elBengkelList = document.getElementById('bengkel-list');
  const elLayananList = document.getElementById('layanan-list');
  const elPelanggan = document.getElementById('pelanggan');
  const elKendaraan = document.getElementById('kendaraan');
  const elBengkelPesan = document.getElementById('bengkel-pesan');
  const elLayananPesan = document.getElementById('layanan-pesan');
  const elRiwayatList = document.getElementById('riwayat-list');
  const elUlasanList = document.getElementById('ulasan-list');
  const elFormPemesanan = document.getElementById('form-pemesanan');
  const elStatusPemesanan = document.getElementById('status-pemesanan');

  /********************
   * Fungsi Render
   ********************/
  // Render Bengkel
  function renderBengkel() {
    elBengkelList.innerHTML = '';
    bengkel.forEach(b => {
      elBengkelList.innerHTML += `
        <div class="bengkel-card">
          <h4>${b.nama}</h4>
          <p class="bengkel-info"><strong>Alamat:</strong> ${b.alamat}</p>
          <p class="bengkel-info"><strong>Telepon:</strong> ${b.telepon}</p>
          <button onclick="alert('Detail bengkel: ${b.nama}')">Lihat Detail</button>
        </div>`;
    });
  }
  
  // Render Layanan
  function renderLayanan() {
    elLayananList.innerHTML = '';
    layanan.forEach(l => {
      const bengkelName = bengkel.find(b => b.id === l.id_bengkel)?.nama || 'Bengkel Tidak Diketahui';
      elLayananList.innerHTML += `
        <div class="layanan-card">
          <h4>${l.nama}</h4>
          <p>${l.deskripsi}</p>
          <p><strong>Bengkel:</strong> ${bengkelName}</p>
          <p class="harga">Rp ${l.harga.toLocaleString()}</p>
          <button onclick="selectLayanan(${l.id}, ${l.id_bengkel})">Pesan Layanan</button>
        </div>`;
    });
  }
  
  // Render dropdown pengguna & kendaraannya
  function renderPelanggan() {
    elPelanggan.innerHTML = '<option value="">-- Pilih Pengguna --</option>';
    pengguna.forEach(p => {
      elPelanggan.innerHTML += `<option value="${p.id}">${p.nama}</option>`;
    });
  }
  
  function renderKendaraanByPengguna(idPengguna) {
    elKendaraan.innerHTML = '<option value="">-- Pilih Kendaraan --</option>';
    kendaraan.filter(k => k.id_pengguna == idPengguna).forEach(k => {
      elKendaraan.innerHTML += `<option value="${k.id}">${k.merek} ${k.model} (${k.plat_nomor})</option>`;
    });
  }
  
  // Render dropdown bengkel (pilihan di form pesan)
  function renderBengkelDropdown() {
    elBengkelPesan.innerHTML = '<option value="">-- Pilih Bengkel --</option>';
    bengkel.forEach(b => {
      elBengkelPesan.innerHTML += `<option value="${b.id}">${b.nama}</option>`;
    });
  }
  
  // Render layanan dropdown sesuai bengkel dipilih di form pesan
  function renderLayananByBengkel(idBengkel) {
    elLayananPesan.innerHTML = '<option value="">-- Pilih Layanan --</option>';
    layanan.filter(l => l.id_bengkel == idBengkel).forEach(l => {
      elLayananPesan.innerHTML += `<option value="${l.id}">${l.nama} (Rp ${l.harga.toLocaleString()})</option>`;
    });
  }
  
  // Render riwayat layanan
  function renderRiwayat() {
    elRiwayatList.innerHTML = '';
    if (riwayat.length === 0) {
      elRiwayatList.innerHTML = '<p>Tidak ada riwayat layanan.</p>';
      return;
    }
    riwayat.forEach(r => {
      const kendaraanData = kendaraan.find(k => k.id === r.id_kendaraan);
      elRiwayatList.innerHTML += `
        <div class="riwayat-item">
          <h5>${kendaraanData?.merek} ${kendaraanData?.model} (${kendaraanData?.plat_nomor})</h5>
          <div class="riwayat-meta">Tanggal: ${new Date(r.tanggal_layanan).toLocaleString()} | Kilometer: ${r.kilometer.toLocaleString()} km</div>
          <div class="riwayat-note"><strong>Layanan:</strong> ${r.layanan_dilakukan}</div>
          <div class="riwayat-note"><em>${r.catatan}</em></div>
        </div>
      `;
    });
  }
  
  // Render ulasan
  function renderUlasan() {
    elUlasanList.innerHTML = '';
    if (ulasan.length === 0) {
      elUlasanList.innerHTML = '<p>Belum ada ulasan untuk saat ini.</p>';
      return;
    }
    ulasan.forEach(u => {
      const penggunaData = pengguna.find(p => p.id === u.id_pengguna);
      elUlasanList.innerHTML += `
      <div class="ulasan-item">
        <div class="ulasan-rating">Rating: ${'⭐'.repeat(u.peringkat)} (${u.peringkat} / 5)</div>
        <div><strong>${penggunaData?.nama || 'Anonim'}</strong></div>
        <p class="ulasan-komentar">"${u.komentar}"</p>
      </div>
      `;
    });
  }
  
  /********************
   * Event Handlers
   ********************/
  
  // Ketika pengguna dipilih, muat kendaraannya
  elPelanggan.addEventListener('change', () => {
    const idPelanggan = elPelanggan.value;
    renderKendaraanByPengguna(idPelanggan);
  });
  
  // Ketika bengkel dipilih, muat layanan terkait
  elBengkelPesan.addEventListener('change', () => {
    renderLayananByBengkel(elBengkelPesan.value);
  });
  
  // Ketika tombol pesan layanan di daftar layanan diklik, isi form otomatis
  function selectLayanan(layananId, bengkelId) {
    // Set bengkel dan layanan di form pemesanan
    elBengkelPesan.value = bengkelId;
    renderLayananByBengkel(bengkelId);
    elLayananPesan.value = layananId;
    elLayananPesan.focus();
    window.scrollTo({top: document.getElementById('pemesanan').offsetTop, behavior: 'smooth'});
  }
  
  // Form submit : validasi sederhana dan simulasi proses pemesanan
  elFormPemesanan.addEventListener('submit', e => {
    e.preventDefault();
    const pelangganId = elPelanggan.value;
    const kendaraanId = elKendaraan.value;
    const bengkelId = elBengkelPesan.value;
    const layananId = elLayananPesan.value;
    const waktu = document.getElementById('tanggal-waktu').value;
    const catatan = document.getElementById('catatan').value.trim();
    
    if (!pelangganId || !kendaraanId || !bengkelId || !layananId || !waktu) {
      alert("Harap lengkapi semua form pemesanan!");
      return;
    }
    
    // Simulasi data pemesanan berhasil
    elStatusPemesanan.textContent = "Pesanan berhasil dikirim. Terima kasih!";
    
    // Reset form
    e.target.reset();
    // Kosongkan kendaraan (karena pilih pengguna baru)
    elKendaraan.innerHTML = '<option value="">-- Pilih Kendaraan --</option>';
    
    // Scroll ke bagian atas form untuk lihat status
    window.scrollTo({top: elFormPemesanan.offsetTop, behavior: "smooth"});
  });
  
  /********************
   * Init Page
   ********************/
  function init() {
    renderBengkel();
    renderLayanan();
    renderPelanggan();
    renderBengkelDropdown();
    renderRiwayat();
    renderUlasan();
  }
  
  init();
</script>
</body>
</html>