<style> 
:root {
  --accent:#0b6e4f;
  --muted:#666;
  --card:#f8f9fa;
  --maxw:1100px;
  font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
}

.logo {
  font-weight:700;
  color:var(--accent);
  font-size:20px;
  padding:0 55% 0 0;
}

header {
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:12px 0;
  transition: 0.3s all ease-in-out;
}

header a:hover {
  color:var(--accent);
}

.img-logo {
  width:80px;
}

nav a {
    margin-left:18px;
    text-decoration:none;
    color:#222;
    font-weight:500;
    font-size:16px;
    letter-spacing:1px;         /* kasih jarak antar huruf */
}

.tentang-kami p {
  line-height:1.7;
  margin-bottom:12px;
  text-align:justify; /* Rata kanan kiri */
}

/* Footer */
footer {
  background:none;
  color:#222;
  padding:10px 10px;
  margin-top:40px;
  text-align:center;
}

.footer-container {
  max-width:var(--maxw);
  margin:0 auto;
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:10px;
  border-top:1px solid #eee; /* pindahkan garis ke dalam container */
  padding-top:20px;          /* beri jarak agar teks tidak terlalu mepet garis */
}

.footer-left h3 {
  margin-bottom:8px;
  font-size:18px;
  color:var(--accent);
}

.footer-left p {
  font-size:14px;
  line-height:1.6;
}

.footer-bottom {
  margin-top:20px;
  font-size:13px;
  color:var(--muted);
}

</style>


<div style="max-width: 1100px; margin:0 auto;padding:24px 0 0 0; border-bottom:1px solid #eee;">
  <header>
    <img src="{{ asset('assets/13.png')}}" class="img-logo">
    <div class="logo">Bengkel Berkat Yakin</div>
    <nav>
      <a href="{{route('welcome')}}">Beranda</a>
      <a href="{{ route('pelayanan.index')}}">Pelayanan</a>
    </nav>
  </header>
</div>

<section id="tentang-kami" style="padding:60px 20px;background:#fff">
  <div style="max-width:1100px;margin:0 auto;display:flex;flex-wrap:wrap;align-items:center;gap:30px">

    <!-- Gambar -->
    <div style="flex:1;min-width:300px">
      <img src="{{ asset('assets/12.png')}}" alt="Foto Bengkel" style="width:100%;border-radius:12px">
    </div>

    <!-- Teks -->
    <div style="flex:1;min-width:300px" class="tentang-kami">
      <h2 style="color:#0b6e4f;margin-bottom:16px">Tentang Kami</h2>
      <p>
        Bengkel <strong>Berkat Yakin</strong> merupakan usaha yang berdiri sejak tahun <strong>2004</strong> dengan tujuan memberikan layanan perawatan dan perbaikan kendaraan yang dapat dipercaya oleh masyarakat.
      </p>
      <p>
        Berawal dari bengkel sederhana dengan fasilitas terbatas, bengkel ini terus berkembang hingga mampu menyediakan layanan yang lebih lengkap, meliputi servis rutin, penggantian oli, perawatan komponen, hingga penggantian sparepart sesuai standar kualitas. Didukung oleh tenaga mekanik yang berpengalaman lebih dari 20 tahun di bidang otomotif, setiap pekerjaan dilaksanakan dengan penuh ketelitian, tanggung jawab, serta berorientasi pada keselamatan dan kepuasan pelanggan. Hingga kini, Bengkel Berkat Yakin tetap konsisten mempertahankan eksistensinya sebagai mitra terpercaya bagi pemilik kendaraan melalui profesionalisme, pelayanan ramah, serta pemanfaatan peralatan yang terus diperbarui untuk memastikan performa kendaraan pelanggan tetap optimal dan aman digunakan.
      </p>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="footer-container">
    <div class="footer-left">
      <h3>Bengkel Berkat Yakin</h3>
      <p>
        Jl. Professor Moh. Yamin SH <br>
        Telp: 0821 - 7259 - 1419 <br>
      </p>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; 2025 Bengkel Berkat Yakin. 
  </div>
</footer>
