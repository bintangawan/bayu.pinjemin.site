<!DOCTYPE html>
<html>
<head>
    <title>Layout Mockup Dengan Semantik HTML</title>
    <link rel="stylesheet" href="css/modul3.css">
</head>
<body>
    <div id="wrapper">
        <div id="container">
            <header>
                <h1>STATIONERY BAYU</h1>
                <p>Inovasi alat tulis untuk produktivitas dan kreativitas Anda</p>
            </header>
            
            <nav>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="#">Katalog</a></li>
                    <li><a href="#">Profil</a>
                        <ul class="submenu">
                            <li><a href="#">Kontak Kami</a></li>
                            <li><a href="#">Tentang Kami</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="lihat-produk">LIHAT PRODUK</div>
            </nav>

            <article>
                <div class="single">
                    <div class="logo-section">
                        <img src="images/gambar1.jpg" alt="Logo Stationery Bayu">
                    </div>
                    <h2>Tren Alat Tulis Modern 2025</h2>
                    <p>Perkembangan dunia alat tulis kini tak hanya berfokus pada fungsi, tetapi juga estetika dan kenyamanan. Produk seperti pena ergonomis, buku catatan ramah lingkungan, dan highlighter pastel menjadi favorit di kalangan pelajar dan profesional muda. Stationery Bayu hadir menghadirkan berbagai produk berkualitas yang dirancang untuk menunjang efisiensi belajar dan kerja sehari-hari.</p>
                    <div class="more"><a href="detail.php?id=1">Baca selengkapnya</a></div>
                </div>

                <div class="single">
                    <div class="logo-section">
                        <img src="images/gambar2.jpg" alt="Produk Kreatif">
                    </div>
                    <h2>Kreasi DIY dengan Alat Tulis Unik</h2>
                    <p>Kegiatan DIY (Do It Yourself) semakin digemari sebagai sarana menyalurkan kreativitas. Dengan alat tulis seperti washi tape, spidol brush, dan sticky notes warna-warni, pengguna dapat membuat jurnal, scrapbook, hingga dekorasi personal. Stationery Bayu menyediakan paket DIY lengkap bagi pecinta seni dan journaling agar setiap ide dapat dituangkan dengan gaya unik.</p>
                    <div class="more"><a href="detail.php?id=2">Baca selengkapnya</a></div>
                </div>

                <div class="single">
                    <div class="logo-section">
                        <img src="images/gambar3.jpg" alt="Teknologi Stationery">
                    </div>
                    <h2>Transformasi Digital dalam Dunia Stationery</h2>
                    <p>Era digital turut mengubah cara kita menulis. Smart pen dan tablet khusus menulis menjadi alternatif baru yang menggabungkan pengalaman menulis manual dengan kepraktisan digital. Stationery Bayu berkomitmen mendukung transisi ini dengan menghadirkan produk-produk hybrid yang memudahkan pengguna berpindah antara dunia analog dan digital tanpa kehilangan kenyamanan.</p>
                    <div class="more"><a href="detail.php?id=3">Baca selengkapnya</a></div>
                </div>
            </article>

            <aside>
                <div class="widget">
                    <h2>Berita Populer</h2>
                    <ul>
                        <li><a href="#">Smart Pen Terbaru Bayu Series</a></li>
                        <li><a href="#">Inspirasi Journaling 2025</a></li>
                        <li><a href="#">Pameran Stationery di Medan</a></li>
                    </ul>
                </div>
                <div class="widget">
                    <h2>Artikel Populer</h2>
                    <ul>
                        <li><a href="#">Cara Memilih Pena Nyaman untuk Menulis Lama</a></li>
                        <li><a href="#">5 Produk Stationery Ramah Lingkungan</a></li>
                        <li><a href="#">Mengenal Konsep Minimalist Office Desk</a></li>
                    </ul>
                </div>
                <div class="widget">
                    <h2>Berita Selanjutnya</h2>
                    <ul>
                        <li><a href="#">UINSU Luncurkan Aplikasi EduTools</a></li>
                        <li><a href="#">Tren Stationery Ramah Lingkungan di Indonesia</a></li>
                        <li><a href="#">Cuaca Cerah, Waktu Tepat untuk Kreatif!</a></li>
                    </ul>
                </div>
            </aside>

            <footer>
                <div class="column">
                    <h2>LAYANAN</h2>
                    <p>Pemesanan Online<br>
                    Custom Alat Tulis<br>
                    Pengiriman Cepat<br>
                    Diskon Pelajar<br>
                    Konsultasi Produk<br>
                    Program Reseller<br>
                    Layanan Garansi<br>
                    Dukungan Teknis</p>
                </div>
                <div class="column">
                    <h2>Jam Operasional</h2>
                    <p>Senin - Jumat : 08.00 - 17.00 WIB<br>
                    Sabtu : 09.00 - 15.00 WIB<br>
                    Email : <a href="#">support@stationerybayu.com</a></p>
                </div>
                <div class="column">
                    <h2>Kantor Pusat</h2>
                    <p>Jl. Medan Johor No.45, Medan<br>
                    Tel : +62-813-4567-8900<br>
                    Email : info@stationerybayu.com</p>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
