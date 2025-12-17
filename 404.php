<?php
session_start();
http_response_code(404);
$pageTitle = "Halaman Tidak Ditemukan";
include 'includes/header.php';
?>

<div style="text-align: center; padding: 100px 0; min-height: 60vh;">
    <div class="container">
        <i class="fas fa-exclamation-triangle" style="font-size: 5rem; color: #ffc107; margin-bottom: 30px;"></i>
        <h1>404 - Halaman Tidak Ditemukan</h1>
        <p style="font-size: 1.2rem; margin-bottom: 30px;">
            Maaf, halaman yang Anda cari tidak ditemukan atau telah dipindahkan.
        </p>
        <div style="margin-top: 30px;">
            <a href="index.php" class="btn btn-primary" style="margin-right: 10px;">
                <i class="fas fa-home"></i> Kembali ke Home
            </a>
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Halaman Sebelumnya
            </a>
        </div>
        
        <div style="margin-top: 50px; max-width: 600px; margin-left: auto; margin-right: auto;">
            <h3 style="margin-bottom: 20px;">Mungkin yang Anda cari:</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <a href="services.php" style="padding: 15px; background: #f8f9fa; border-radius: 5px; text-decoration: none; color: var(--dark-color);">
                    <i class="fas fa-concierge-bell"></i> Layanan
                </a>
                <a href="portfolio.php" style="padding: 15px; background: #f8f9fa; border-radius: 5px; text-decoration: none; color: var(--dark-color);">
                    <i class="fas fa-briefcase"></i> Portfolio
                </a>
                <a href="about.php" style="padding: 15px; background: #f8f9fa; border-radius: 5px; text-decoration: none; color: var(--dark-color);">
                    <i class="fas fa-info-circle"></i> Tentang Kami
                </a>
                <a href="contact.php" style="padding: 15px; background: #f8f9fa; border-radius: 5px; text-decoration: none; color: var(--dark-color);">
                    <i class="fas fa-envelope"></i> Kontak
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>