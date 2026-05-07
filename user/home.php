<?php
$pageTitle = 'IRONCORE - Home';
$basePath = '../';
$cssVersion = '61';

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';
?>

<main class="home-page">

<?php
include '../config/database.php';
$featuredProducts = fetchAll("SELECT id, nama_produk, deskripsi, gambar_utama FROM produk WHERE status = 'aktif' ORDER BY tanggal_dibuat DESC LIMIT 5");
?>

    <section class="hero-section">
        <div class="container">
            <div class="hero-slider-shell">
                <button class="hero-arrow left" id="heroPrev" aria-label="Slide sebelumnya">&#10094;</button>

                <div class="hero-track" id="heroTrack">

                    <div class="hero-slide" data-real-index="0">
                        <div class="hero-media">
                            <img src="../assets/images/slide1.jpg" alt="Tentang Kami">
                            <div class="hero-overlay"></div>
                        </div>
                        <div class="hero-content-wrap">
                            <div class="hero-content">
                                <span class="hero-badge">IRONCORE</span>
                                <h2 class="hero-title">Tentang Kami</h2>
                                <p class="hero-desc">
                                    IRONCORE hadir sebagai toko besi yang menyediakan material kuat,
                                    kokoh, dan terpercaya untuk kebutuhan rumah, bangunan, bengkel,
                                    hingga proyek konstruksi skala besar.
                                </p>
                                <a href="tentangkami.php" class="hero-btn">Tentang Kami</a>
                            </div>
                        </div>
                    </div>

                    <div class="hero-slide" data-real-index="1">
                        <div class="hero-media">
                            <img src="../assets/images/slide2.jpg" alt="Kontak Kami">
                            <div class="hero-overlay"></div>
                        </div>
                        <div class="hero-content-wrap">
                            <div class="hero-content">
                                <span class="hero-badge">IRONCORE</span>
                                <h2 class="hero-title">Kontak Kami</h2>
                                <p class="hero-desc">
                                    Hubungi tim IRONCORE untuk tanya stok, ukuran, harga, konsultasi proyek,
                                    dan kebutuhan material terbaik sesuai rencana pembangunan Anda.
                                </p>
                                <a href="kontakkami.php" class="hero-btn">Kontak Kami</a>
                            </div>
                        </div>
                    </div>

                    <div class="hero-slide" data-real-index="2">
                        <div class="hero-media">
                            <img src="../assets/images/slide3.jpg" alt="Lihat Produk">
                            <div class="hero-overlay"></div>
                        </div>
                        <div class="hero-content-wrap">
                            <div class="hero-content">
                                <span class="hero-badge">IRONCORE</span>
                                <h2 class="hero-title">Lihat Produk</h2>
                                <p class="hero-desc">
                                    Jelajahi berbagai produk unggulan IRONCORE mulai dari besi hollow,
                                    besi beton, plat strip, hingga material pendukung konstruksi lainnya.
                                </p>
                                <a href="katalog.php" class="hero-btn">Ke Produk</a>
                            </div>
                        </div>
                    </div>

                </div>

                <button class="hero-arrow right" id="heroNext" aria-label="Slide berikutnya">&#10095;</button>
            </div>

            <div class="hero-dots">
                <button class="hero-dot" data-slide="0" aria-label="Slide 1"></button>
                <button class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
                <button class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
            </div>
        </div>
    </section>

    <section class="products-highlight">
        <div class="container">
            <div class="section-title">
                <h2>Products Center</h2>
                <div class="title-line"></div>
            </div>

            <div class="products-layout">
                <div class="promo-card">
                    <div class="promo-overlay-box">
                        <h3>PRODUK APA YANG INGIN ANDA LIHAT?</h3>
                        <div class="mini-line"></div>
                        <p>
                            Produk IRONCORE digunakan untuk berbagai kebutuhan seperti konstruksi,
                            fabrikasi, kanopi, pagar, plafon, hingga kebutuhan industri.
                            Pilih produk terbaik sesuai kebutuhan Anda.
                        </p>
                        <a href="katalog.php" class="promo-btn">Learn More</a>
                    </div>
                </div>

                <div class="products-slider-wrap">
                    <button class="product-arrow left" id="productPrev" aria-label="Produk sebelumnya">&#10094;</button>

                    <div class="products-slider" id="productsSlider">
                        <?php if (!empty($featuredProducts)): ?>
                            <?php foreach ($featuredProducts as $product): ?>
                                <div class="product-card-home">
                                    <img src="<?php echo !empty($product['gambar_utama']) ? '../uploads/produk/' . htmlspecialchars($product['gambar_utama']) : '../assets/images/hollow.jfif'; ?>" alt="<?php echo htmlspecialchars($product['nama_produk']); ?>">
                                    <h4><?php echo htmlspecialchars($product['nama_produk']); ?></h4>
                                    <div class="card-line"></div>
                                    <p><?php echo htmlspecialchars(mb_strimwidth($product['deskripsi'] ?: 'Deskripsi produk tidak tersedia.', 0, 90, '...')); ?></p>
                                    <a href="detail.php?id=<?php echo intval($product['id']); ?>">SEE MORE</a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="product-card-home">
                                <img src="../assets/images/hollow.jfif" alt="Besi Hollow">
                                <h4>Besi Hollow</h4>
                                <div class="card-line"></div>
                                <p>Cocok untuk pagar, plafon, kanopi, partisi, dan rangka bangunan modern.</p>
                                <a href="katalog.php">SEE MORE</a>
                            </div>

                            <div class="product-card-home">
                                <img src="../assets/images/plat strip.jfif" alt="Plat Strip">
                                <h4>Plat Strip</h4>
                                <div class="card-line"></div>
                                <p>Digunakan untuk kebutuhan fabrikasi, pengikat konstruksi, dan berbagai pekerjaan bengkel.</p>
                                <a href="katalog.php">SEE MORE</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button class="product-arrow right" id="productNext" aria-label="Produk berikutnya">&#10095;</button>
                </div>
            </div>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const heroTrack = document.getElementById('heroTrack');
    const heroPrev = document.getElementById('heroPrev');
    const heroNext = document.getElementById('heroNext');
    const heroDots = document.querySelectorAll('.hero-dot');

    const originalSlides = Array.from(heroTrack.querySelectorAll('.hero-slide'));
    const totalRealSlides = originalSlides.length;

    const firstClone = originalSlides[0].cloneNode(true);
    const lastClone = originalSlides[totalRealSlides - 1].cloneNode(true);

    firstClone.classList.add('clone-slide');
    lastClone.classList.add('clone-slide');

    heroTrack.insertBefore(lastClone, originalSlides[0]);
    heroTrack.appendChild(firstClone);

    const allSlides = () => heroTrack.querySelectorAll('.hero-slide');

    let currentIndex = 1;
    let isAnimating = false;

    function setTrackPosition(index, withTransition = true) {
        heroTrack.style.transition = withTransition
            ? 'transform 0.75s cubic-bezier(0.22, 1, 0.36, 1)'
            : 'none';
        heroTrack.style.transform = `translateX(-${index * 100}%)`;
    }

    function restartTextAnimation(realIndex) {
        allSlides().forEach(slide => slide.classList.remove('active'));

        const currentRealSlide = Array.from(allSlides()).find(slide =>
            !slide.classList.contains('clone-slide') &&
            parseInt(slide.dataset.realIndex, 10) === realIndex
        );

        if (currentRealSlide) {
            void currentRealSlide.offsetWidth;
            currentRealSlide.classList.add('active');
        }
    }

    function updateDots(realIndex) {
        heroDots.forEach((dot, index) => {
            dot.classList.toggle('active', index === realIndex);
        });
    }

    function getRealIndex(index) {
        if (index === 0) return totalRealSlides - 1;
        if (index === totalRealSlides + 1) return 0;
        return index - 1;
    }

    function updateUI() {
        const realIndex = getRealIndex(currentIndex);
        updateDots(realIndex);
        restartTextAnimation(realIndex);
    }

    function goNext() {
        if (isAnimating) return;
        isAnimating = true;
        currentIndex++;
        setTrackPosition(currentIndex, true);
    }

    function goPrev() {
        if (isAnimating) return;
        isAnimating = true;
        currentIndex--;
        setTrackPosition(currentIndex, true);
    }

    heroNext.addEventListener('click', goNext);
    heroPrev.addEventListener('click', goPrev);

    heroDots.forEach(dot => {
        dot.addEventListener('click', function () {
            const targetRealIndex = parseInt(this.dataset.slide, 10);
            const targetTrackIndex = targetRealIndex + 1;

            if (isAnimating || targetTrackIndex === currentIndex) return;

            isAnimating = true;
            currentIndex = targetTrackIndex;
            setTrackPosition(currentIndex, true);
        });
    });

    heroTrack.addEventListener('transitionend', function (e) {
        if (e.target !== heroTrack || e.propertyName !== 'transform') return;

        if (currentIndex === totalRealSlides + 1) {
            currentIndex = 1;
            setTrackPosition(currentIndex, false);
        } else if (currentIndex === 0) {
            currentIndex = totalRealSlides;
            setTrackPosition(currentIndex, false);
        }

        updateUI();
        isAnimating = false;
    });

    setTrackPosition(currentIndex, false);
    updateUI();

    const productsSlider = document.getElementById('productsSlider');
    const productPrev = document.getElementById('productPrev');
    const productNext = document.getElementById('productNext');

    productNext.addEventListener('click', function () {
        productsSlider.scrollBy({
            left: 320,
            behavior: 'smooth'
        });
    });

    productPrev.addEventListener('click', function () {
        productsSlider.scrollBy({
            left: -320,
            behavior: 'smooth'
        });
    });
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>