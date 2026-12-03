<?php
/**
 * Homepage - Cashoes
 */
$current_page = 'home';
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashoes - Jasa Cuci Sepatu Profesional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-content">
            <span class="hero-eyebrow">Jasa Cuci Sepatu Semarang</span>
            <h1 class="hero-title">Sepatu Kotor Kembali Bersih & Terawat</h1>
            <p class="hero-subtitle">Layanan cuci sepatu, unyellowing, hingga repaint dengan cairan khusus yang aman untuk bahan kanvas, kulit, maupun suede.</p>
            <div class="hero-buttons">
                <a href="order.php" class="btn btn-primary btn-lg">
                    Pesan Sekarang
                </a>
                <a href="#layanan" class="btn btn-secondary btn-lg">
                    Lihat Layanan
                </a>
            </div>
            <div class="hero-highlights">
                <span><i class="fas fa-check"></i> Mulai Rp25.000</span>
                <span><i class="fas fa-check"></i> Bisa Antar-Jemput</span>
                <span><i class="fas fa-check"></i> Order Langsung via WA</span>
            </div>
        </div>

        <div class="hero-media">
            <div class="hero-image-wrap">
                <img src="assets/img/jordan-style.jpg" alt="Sepatu sneakers bersih setelah perawatan di Cashoes">
            </div>
        </div>
    </div>
</section>

<!-- ===== KEUNGGULAN ===== -->
<section class="section" id="keunggulan">
    <div class="container">
        <div class="section-header centered">
            <h2 class="section-title">Kenapa Memilih Cashoes</h2>
            <p class="section-subtitle">Proses pengerjaan teliti dengan perlengkapan khusus sesuai jenis material sepatu.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-clock"></i></div>
                <h3>Proses Cepat</h3>
                <p>Layanan Fast Clean selesai dalam 1 hari kerja untuk sepatu harian yang butuh bersih segera.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                <h3>Aman di Material</h3>
                <p>Menggunakan cleaner khusus dan sikat berbulu lembut agar warna dan tekstur sepatu tetap terjaga.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-truck"></i></div>
                <h3>Layanan Antar-Jemput</h3>
                <p>Tidak sempat datang ke toko? Kami siap jemput dan antar sepatu langsung ke alamat Anda.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-tag"></i></div>
                <h3>Harga Transparan</h3>
                <p>Tarif jelas sejak awal tanpa biaya tersembunyi, mulai dari Rp25.000 per pasang.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== LAYANAN ===== -->
<section class="section section-white" id="layanan">
    <div class="container">
        <div class="section-header centered">
            <h2 class="section-title">Layanan Kami</h2>
            <p class="section-subtitle">Pilih perawatan yang paling sesuai dengan kondisi sepatu Anda saat ini.</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-thumb">
                    <img src="assets/img/service-fast-clean.jpg" alt="Fast Clean">
                </div>
                <div class="service-body">
                    <h3>Fast Clean</h3>
                    <p>Pembersihan cepat bagian upper dan midsole luar. Cocok untuk sepatu yang tidak terlalu kotor.</p>
                    <div class="service-meta">
                        <span class="service-duration"><i class="far fa-clock"></i> 1 hari</span>
                        <span class="service-price">Rp25.000</span>
                    </div>
                </div>
            </div>

            <div class="service-card">
                <div class="service-thumb">
                    <img src="assets/img/nike-detail.jpg" alt="Deep Clean">
                    <span class="service-badge">Populer</span>
                </div>
                <div class="service-body">
                    <h3>Deep Clean</h3>
                    <p>Pembersihan menyeluruh bagian luar dan dalam, termasuk insole, lidah, dan tali sepatu.</p>
                    <div class="service-meta">
                        <span class="service-duration"><i class="far fa-clock"></i> 2–3 hari</span>
                        <span class="service-price">Rp40.000</span>
                    </div>
                </div>
            </div>

            <div class="service-card">
                <div class="service-thumb">
                    <img src="assets/img/service-unyellowing.jpg" alt="Unyellowing">
                </div>
                <div class="service-body">
                    <h3>Unyellowing</h3>
                    <p>Perawatan khusus untuk mengurangi noda oksidasi kuning pada midsole dan outsole putih.</p>
                    <div class="service-meta">
                        <span class="service-duration"><i class="far fa-clock"></i> 3–5 hari</span>
                        <span class="service-price">Rp60.000</span>
                    </div>
                </div>
            </div>

            <div class="service-card">
                <div class="service-thumb">
                    <img src="assets/img/hero-sneakers.jpg" alt="Repaint">
                </div>
                <div class="service-body">
                    <h3>Repaint</h3>
                    <p>Pengecatan ulang bagian sepatu yang pudar agar warna kembali solid dan terlihat segar.</p>
                    <div class="service-meta">
                        <span class="service-duration"><i class="far fa-clock"></i> 5–7 hari</span>
                        <span class="service-price">Rp100.000</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-cta">
            <a href="order.php" class="btn btn-primary btn-lg">
                Lihat Semua Layanan &amp; Order
            </a>
        </div>
    </div>
</section>

<!-- ===== CARA ORDER ===== -->
<section class="section" id="cara-order">
    <div class="container">
        <div class="section-header centered">
            <h2 class="section-title">Cara Order</h2>
            <p class="section-subtitle">Cukup 4 langkah mudah tanpa perlu registrasi ribet.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Pilih Layanan</h3>
                <p>Buka halaman Order dan tambahkan layanan yang dibutuhkan ke keranjang.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Isi Data Diri</h3>
                <p>Lengkapi nama, nomor HP, alamat, serta pilih antar sendiri atau jemput kurir.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Kirim ke WhatsApp</h3>
                <p>Klik tombol Pesan via WhatsApp untuk mengirim ringkasan pesanan ke admin.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Konfirmasi &amp; Proses</h3>
                <p>Admin akan mengonfirmasi jadwal penjemputan dan estimasi selesai sepatu Anda.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONI ===== -->
<section class="section section-white">
    <div class="container">
        <div class="section-header centered">
            <h2 class="section-title">Ulasan Pelanggan</h2>
            <p class="section-subtitle">Pengalaman pelanggan yang sudah menggunakan layanan Cashoes.</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Sepatu putih yang solnya sudah menguning jadi jauh lebih cerah lagi. Wangi dan rapi pas diterima."</p>
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">AS</div>
                    <div>
                        <strong>Andi Setiawan</strong>
                        <span>Deep Clean + Unyellowing</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Layanan antar jemputnya membantu banget buat yang sibuk kerja. Pesan lewat WA langsung diproses."</p>
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">DP</div>
                    <div>
                        <strong>Dina Pratiwi</strong>
                        <span>Fast Clean</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div>
                    <div class="testimonial-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                    </div>
                    <p class="testimonial-text">"Hasil repaint halus dan warnanya merata, tidak kaku di bahan. Harga sebanding sama kualitas pengerjaannya."</p>
                </div>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">RH</div>
                    <div>
                        <strong>Rizky Hakim</strong>
                        <span>Repaint</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
