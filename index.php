<?php 
session_start();
include 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Selamat Datang di WEBVIBES.ID</h1>
            <p class="tagline">Solusi Digital Inovatif untuk Bisnis Anda</p>
            <a href="services.php" class="btn btn-primary">Lihat Layanan</a>
            <a href="contact.php" class="btn btn-secondary">Konsultasi Gratis</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Mengapa Memilih WEBVIBES.ID?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-rocket"></i>
                    <h3>Website Cepat</h3>
                    <p>Optimasi kecepatan terbaik untuk pengalaman pengguna maksimal</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>Responsive Design</h3>
                    <p>Tampilan optimal di semua perangkat dan ukuran layar</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Keamanan Terjamin</h3>
                    <p>Protokol keamanan terkini untuk melindungi data Anda</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Preview -->
    <section class="portfolio-preview">
        <div class="container">
            <h2 class="section-title">Portfolio Terbaru</h2>
            <div class="portfolio-grid">
                <?php
                include 'includes/database.php';
                $query = "SELECT * FROM portfolio ORDER BY created_at DESC LIMIT 3";
                $result = mysqli_query($conn, $query);
                
                while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="portfolio-item">
                        <img src="uploads/portfolio/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                        <h4><?php echo $row['title']; ?></h4>
                        <p><?php echo substr($row['description'], 0, 100); ?>...</p>
                    </div>
                <?php endwhile; ?>
            </div>
            <a href="portfolio.php" class="btn btn-primary">Lihat Semua Portfolio</a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>