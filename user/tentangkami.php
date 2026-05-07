<?php
$pageTitle = 'IRONCORE - Tentang Kami';
$basePath = '../';
$cssVersion = '61';

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';
?>

<main class="inner-page">
    <section class="about-page">
        <div class="container">
            <div class="section-title">
                <h2>Tentang Kami</h2>
                <div class="title-line"></div>
            </div>

            <div class="about-layout">
                <div class="about-image">
                    <img src="<?= $basePath; ?>assets/images/slide1.jpg" alt="Tentang IRONCORE">
                </div>

                <div class="about-content">
                    <span class="about-badge">IRONCORE</span>
                    <h3>Solusi Toko Besi Lengkap, Kuat, dan Terpercaya</h3>

                    <p>
                        IRONCORE hadir sebagai toko besi yang menyediakan berbagai material
                        konstruksi berkualitas untuk kebutuhan rumah, bangunan, bengkel,
                        hingga proyek skala besar.
                    </p>

                    <p>
                        Kami berkomitmen memberikan produk terbaik, harga yang kompetitif,
                        dan pelayanan yang cepat serta profesional agar setiap pelanggan
                        mendapatkan pengalaman belanja yang aman dan nyaman.
                    </p>

                    <p>
                        Dengan dukungan supplier terpercaya dan tim yang siap membantu,
                        IRONCORE ingin menjadi partner terbaik untuk memenuhi kebutuhan
                        material bangunan dan konstruksi Anda.
                    </p>

                    <div class="about-features">
                        <div class="about-feature-card">
                            <h4>Produk Berkualitas</h4>
                            <p>Material pilihan dengan mutu yang terjamin untuk berbagai kebutuhan proyek.</p>
                        </div>

                        <div class="about-feature-card">
                            <h4>Harga Kompetitif</h4>
                            <p>Memberikan penawaran terbaik untuk kebutuhan personal maupun proyek besar.</p>
                        </div>

                        <div class="about-feature-card">
                            <h4>Pelayanan Cepat</h4>
                            <p>Tim kami siap membantu dengan respon cepat dan pelayanan yang ramah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>