<?php
$pageTitle = 'IRONCORE - Kontak Kami';
$basePath = '../';
$cssVersion = '61';

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/navbar.php';
?>

<main class="inner-page">
    <section class="contact-page">
        <div class="container">
            <div class="section-title">
                <h2>Kontak Kami</h2>
                <div class="title-line"></div>
            </div>

            <div class="contact-layout">
                <div class="contact-info">
                    <span class="contact-badge">Hubungi Kami</span>
                    <h3>Siap Membantu Kebutuhan Anda</h3>
                    <p>
                        Hubungi tim IRONCORE untuk informasi stok, harga, ukuran,
                        konsultasi produk, maupun kerja sama. Kami siap melayani
                        Anda dengan cepat dan profesional.
                    </p>

                    <div class="contact-list">
                        <div class="contact-item">
                            <h4>WhatsApp</h4>
                            <p>
                                <a href="https://wa.me/628885977930" target="_blank">
                                    0888-5977-930
                                </a>
                            </p>
                        </div>

                        <div class="contact-item">
                            <h4>Email</h4>
                            <p>
                                <a href="mailto:info@ironcore.com">info@ironcore.com</a>
                            </p>
                        </div>

                        <div class="contact-item">
                            <h4>Alamat</h4>
                            <p>Alamat toko belum diatur</p>
                        </div>

                        <div class="contact-item">
                            <h4>Jam Operasional</h4>
                            <p>Senin - Sabtu, 08.00 - 17.00 WIB</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form-wrap">
                    <form class="contact-form" id="contactForm">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                placeholder="Masukkan nama Anda"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="email">Email Anda</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Masukkan email Anda"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="subjek">Subjek</label>
                            <input
                                type="text"
                                id="subjek"
                                name="subjek"
                                placeholder="Masukkan subjek"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="pesan">Pesan</label>
                            <textarea
                                id="pesan"
                                name="pesan"
                                rows="5"
                                placeholder="Tulis pesan Anda"
                                required
                            ></textarea>
                        </div>

                        <div class="contact-action-buttons">
                            <button type="button" class="contact-btn whatsapp-btn" id="sendWhatsapp">
                                Kirim ke WhatsApp
                            </button>

                            <button type="button" class="contact-btn email-btn" id="sendEmail">
                                Kirim ke Email
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sendWhatsapp = document.getElementById('sendWhatsapp');
    const sendEmail = document.getElementById('sendEmail');

    function getFormData() {
        const nama = document.getElementById('nama').value.trim();
        const email = document.getElementById('email').value.trim();
        const subjek = document.getElementById('subjek').value.trim();
        const pesan = document.getElementById('pesan').value.trim();

        if (!nama || !email || !subjek || !pesan) {
            alert('Mohon lengkapi semua field terlebih dahulu.');
            return null;
        }

        return { nama, email, subjek, pesan };
    }

    if (sendWhatsapp) {
        sendWhatsapp.addEventListener('click', function () {
            const data = getFormData();
            if (!data) return;

            const nomorWhatsApp = '628885977930';

            const pesanWA =
`Halo IRONCORE,

Saya ingin menghubungi Anda dengan detail berikut:

Nama: ${data.nama}
Email: ${data.email}
Subjek: ${data.subjek}
Pesan: ${data.pesan}`;

            const url = `https://wa.me/${nomorWhatsApp}?text=${encodeURIComponent(pesanWA)}`;
            window.open(url, '_blank');
        });
    }

    if (sendEmail) {
        sendEmail.addEventListener('click', function () {
            const data = getFormData();
            if (!data) return;

            const emailTujuan = 'info@ironcore.com';
            const emailSubject = `Pesan Kontak IRONCORE - ${data.subjek}`;
            const emailBody =
`Halo IRONCORE,

Saya ingin menghubungi Anda dengan detail berikut:

Nama: ${data.nama}
Email: ${data.email}
Subjek: ${data.subjek}
Pesan: ${data.pesan}`;

            const mailtoUrl = `mailto:${emailTujuan}?subject=${encodeURIComponent(emailSubject)}&body=${encodeURIComponent(emailBody)}`;
            window.location.href = mailtoUrl;
        });
    }
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>