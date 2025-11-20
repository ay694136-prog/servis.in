<!-- Bagian Katalog Layanan -->
<section class="container" id="katalog" style="margin-top: 60px;">
  <h2 style="color:#0057b8; text-align: center; margin-bottom: 40px; font-size: 2.2rem;">Katalog Layanan Servis.in</h2>
  
  <!-- Grid untuk katalog (responsif) -->
  <div class="katalog-grid">
    <!-- Item Katalog 1: Servis Mesin -->
    <div class="katalog-item">
      <img src="https://via.placeholder.com/300x200/0057b8/ffffff?text=Servis+Mesin" alt="Servis Mesin" class="katalog-img" />
      <h3 class="katalog-title">Servis Mesin</h3>
      <p class="katalog-desc">Perbaikan dan pemeliharaan mesin kendaraan untuk performa optimal. Harga mulai dari Rp 150.000.</p>
      <button class="katalog-btn" onclick="window.open('https://wa.me/6281338100171?text=Halo%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20Servis%20Mesin', '_blank')">Pesan Sekarang</button>
    </div>
    
    <!-- Item Katalog 2: Ganti Oli -->
    <div class="katalog-item">
      <img src="https://via.placeholder.com/300x200/ff6600/ffffff?text=Ganti+Oli" alt="Ganti Oli" class="katalog-img" />
      <h3 class="katalog-title">Ganti Oli</h3>
      <p class="katalog-desc">Penggantian oli berkala dengan oli berkualitas tinggi. Harga mulai dari Rp 50.000.</p>
      <button class="katalog-btn" onclick="window.open('https://wa.me/6281338100171?text=Halo%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20Ganti%20Oli', '_blank')">Pesan Sekarang</button>
    </div>
    
    <!-- Item Katalog 3: Perbaikan Rem -->
    <div class="katalog-item">
      <img src="https://via.placeholder.com/300x200/0057b8/ffffff?text=Perbaikan+Rem" alt="Perbaikan Rem" class="katalog-img" />
      <h3 class="katalog-title">Perbaikan Rem</h3>
      <p class="katalog-desc">Pemeriksaan dan perbaikan sistem rem untuk keselamatan maksimal. Harga mulai dari Rp 100.000.</p>
      <button class="katalog-btn" onclick="window.open('https://wa.me/6281338100171?text=Halo%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20Perbaikan%20Rem', '_blank')">Pesan Sekarang</button>
    </div>
    
    <!-- Item Katalog 4: Tune-Up Berkala -->
    <div class="katalog-item">
      <img src="https://via.placeholder.com/300x200/ff6600/ffffff?text=Tune-Up+Berkala" alt="Tune-Up Berkala" class="katalog-img" />
      <h3 class="katalog-title">Tune-Up Berkala</h3>
      <p class="katalog-desc">Servis rutin untuk menjaga kondisi kendaraan tetap prima. Harga mulai dari Rp 200.000.</p>
      <button class="katalog-btn" onclick="window.open('https://wa.me/6281338100171?text=Halo%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20Tune-Up%20Berkala', '_blank')">Pesan Sekarang</button>
    </div>
    
    <!-- Tambah item baru di sini jika perlu -->
  </div>
</section>

<!-- CSS untuk Katalog (Tambahkan di bagian <style> di head) -->
<style>
  .katalog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    justify-items: center;
  }
  
  .katalog-item {
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    overflow: hidden;
    max-width: 300px;
    text-align: center;
    transition: transform 0.3s ease;
  }
  
  .katalog-item:hover {
    transform: translateY(-5px);
  }
  
  .katalog-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }
  
  .katalog-title {
    font-size: 1.4rem;
    color: #0057b8;
    margin: 15px 0 10px;
    font-weight: 700;
  }
  
  .katalog-desc {
    font-size: 1rem;
    color: #555;
    padding: 0 15px;
    margin-bottom: 20px;
  }
  
  .katalog-btn {
    background-color: #ff6600;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 1rem;
    border-radius: 5px;
    cursor: pointer;
    margin-bottom: 20px;
    transition: background-color 0.3s ease;
  }
  
  .katalog-btn:hover {
    background-color: #e65500;
  }
</style>