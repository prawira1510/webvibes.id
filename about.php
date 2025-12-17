<?php
session_start();
$pageTitle = "Tentang Kami";
include 'includes/header.php';
?>

<main style="margin-top: 80px;">
    <!-- Hero About -->
    <section class="hero-about">
        <div class="container">
            <h1>Tentang WEBVIBES.ID</h1>
            <p class="tagline">Membangun Solusi Digital Sejak 2020</p>
        </div>
    </section>

    <!-- Company Story -->
    <section class="company-story">
        <div class="container">
            <div class="story-grid">
                <div class="story-content">
                    <h2 class="section-title">Kisah Kami</h2>
                    <p>WEBVIBES.ID didirikan pada tahun 2020 dengan visi untuk memberikan solusi digital terbaik bagi UMKM dan perusahaan di Indonesia. Kami percaya bahwa setiap bisnis layak memiliki kehadiran digital yang kuat dan profesional.</p>
                    
                    <p>Dengan tim yang terdiri dari developer, designer, dan digital marketer berpengalaman, kami telah membantu lebih dari 100 klien dalam mengembangkan bisnis mereka melalui solusi digital yang inovatif.</p>
                    
                    <div class="stats-grid">
                        <div class="stat-item">
                            <h3>100+</h3>
                            <p>Proyek Selesai</p>
                        </div>
                        <div class="stat-item">
                            <h3>50+</h3>
                            <p>Klien Puas</p>
                        </div>
                        <div class="stat-item">
                            <h3>3+</h3>
                            <p>Tahun Pengalaman</p>
                        </div>
                        <div class="stat-item">
                            <h3>10+</h3>
                            <p>Tim Ahli</p>
                        </div>
                    </div>
                </div>
                
                <div class="story-image">
                    <img src="images/about-team.jpg" alt="Tim WEBVIBES.ID" style="border-radius: 10px; width: 100%;">
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="vision-mission" style="background-color: #f8f9fa; padding: 80px 0;">
        <div class="container">
            <div class="vm-grid">
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Visi</h3>
                    <p>Menjadi partner digital terpercaya bagi bisnis di Indonesia dengan menyediakan solusi teknologi yang inovatif, andal, dan berkelanjutan.</p>
                </div>
                
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Misi</h3>
                    <ul>
                        <li>Menyediakan solusi digital yang sesuai kebutuhan bisnis</li>
                        <li>Memberikan layanan berkualitas dengan harga kompetitif</li>
                        <li>Selalu berinovasi dengan teknologi terkini</li>
                        <li>Membangun hubungan jangka panjang dengan klien</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="team-section" style="padding: 80px 0;">
        <div class="container">
            <h2 class="section-title">Tim Kami</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="images/team1.jpg" alt="CEO" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover;">
                    <h4>Ahmad Rizki</h4>
                    <p class="position">CEO & Founder</p>
                    <p>Pengalaman 10 tahun di bidang web development</p>
                </div>
                
                <div class="team-member">
                    <img src="images/team2.jpg" alt="CTO" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover;">
                    <h4>Sari Dewi</h4>
                    <p class="position">CTO</p>
                    <p>Spesialis sistem dan keamanan</p>
                </div>
                
                <div class="team-member">
                    <img src="images/team3.jpg" alt="Lead Designer" style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover;">
                    <h4>Budi Santoso</h4>
                    <p class="position">Lead Designer</p>
                    <p>Ahli UI/UX dengan sertifikasi internasional</p>
                </div>
            </div>
        </div>
    </section>

</main>

<style>
    .hero-about {
        background: linear-gradient(rgba(74, 111, 165, 0.9), rgba(22, 96, 136, 0.9)), url('images/about-bg.jpg');
        background-size: cover;
        color: white;
        padding: 120px 0 80px;
        text-align: center;
    }
    
    .story-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        padding: 80px 0;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-top: 40px;
    }
    
    .stat-item {
        text-align: center;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
    }
    
    .stat-item h3 {
        color: var(--primary-color);
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    
    .vm-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
    }
    
    .vm-card {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .vm-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 20px;
    }
    
    .vm-card ul {
        list-style: none;
        padding-left: 0;
    }
    
    .vm-card ul li {
        margin-bottom: 10px;
        padding-left: 25px;
        position: relative;
    }
    
    .vm-card ul li:before {
        content: '✓';
        position: absolute;
        left: 0;
        color: var(--success-color);
        font-weight: bold;
    }
    
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
        margin-top: 50px;
    }
    
    .team-member {
        text-align: center;
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .position {
        color: var(--primary-color);
        font-weight: 600;
        margin: 10px 0;
    }
    
    @media (max-width: 768px) {
        .story-grid,
        .vm-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<?php include 'includes/footer.php'; ?>