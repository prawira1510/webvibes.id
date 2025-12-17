<?php
session_start();
$pageTitle = "Layanan";
include 'includes/header.php';
?>

<main style="margin-top: 80px;">
    <!-- Services Hero -->
    <section class="services-hero">
        <div class="container">
            <h1>Layanan Kami</h1>
            <p class="tagline">Solusi Lengkap untuk Transformasi Digital Bisnis Anda</p>
        </div>
    </section>

    <!-- Services List -->
    <section class="services-list">
        <div class="container">
            <div class="services-grid">
                <!-- Web Development -->
                <div class="service-card" id="web-dev">
                    <div class="service-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Website Development</h3>
                    <p>Kami membuat website custom sesuai kebutuhan bisnis Anda dengan teknologi terkini.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Website Company Profile</li>
                        <li><i class="fas fa-check"></i> E-commerce & Marketplace</li>
                        <li><i class="fas fa-check"></i> Sistem Informasi Custom</li>
                        <li><i class="fas fa-check"></i> Landing Page</li>
                    </ul>
                    <div class="service-price">
                        <span>Mulai dari</span>
                        <h4>Rp 5.000.000</h4>
                    </div>
                    <a href="contact.php?service=web-development" class="btn btn-primary">
                        <i class="fas fa-comments"></i> Konsultasi Gratis
                    </a>
                </div>

                <!-- Mobile Apps -->
                <div class="service-card" id="mobile-app">
                    <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobile Apps Development</h3>
                    <p>Kembangkan aplikasi mobile untuk Android dan iOS dengan performa optimal.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Android Apps</li>
                        <li><i class="fas fa-check"></i> iOS Apps</li>
                        <li><i class="fas fa-check"></i> Cross Platform (React Native/Flutter)</li>
                        <li><i class="fas fa-check"></i> Progressive Web Apps</li>
                    </ul>
                    <div class="service-price">
                        <span>Mulai dari</span>
                        <h4>Rp 15.000.000</h4>
                    </div>
                    <a href="contact.php?service=mobile-apps" class="btn btn-primary">
                        <i class="fas fa-comments"></i> Konsultasi Gratis
                    </a>
                </div>

                <!-- SEO -->
                <div class="service-card" id="seo">
                    <div class="service-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>SEO Optimization</h3>
                    <p>Optimasi website Anda untuk peringkat teratas di mesin pencari.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Technical SEO Audit</li>
                        <li><i class="fas fa-check"></i> Keyword Research</li>
                        <li><i class="fas fa-check"></i> Content Optimization</li>
                        <li><i class="fas fa-check"></i> Backlink Building</li>
                    </ul>
                    <div class="service-price">
                        <span>Mulai dari</span>
                        <h4>Rp 3.000.000/bulan</h4>
                    </div>
                    <a href="contact.php?service=seo" class="btn btn-primary">
                        <i class="fas fa-comments"></i> Konsultasi Gratis
                    </a>
                </div>

                <!-- Maintenance -->
                <div class="service-card" id="maintenance">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Website Maintenance</h3>
                    <p>Layanan perawatan dan dukungan teknis untuk website Anda.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check"></i> Regular Updates</li>
                        <li><i class="fas fa-check"></i> Security Monitoring</li>
                        <li><i class="fas fa-check"></i> Backup & Recovery</li>
                        <li><i class="fas fa-check"></i> Technical Support 24/7</li>
                    </ul>
                    <div class="service-price">
                        <span>Mulai dari</span>
                        <h4>Rp 1.500.000/bulan</h4>
                    </div>
                    <a href="contact.php?service=maintenance" class="btn btn-primary">
                        <i class="fas fa-comments"></i> Konsultasi Gratis
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="process-section" style="background-color: #f8f9fa; padding: 80px 0;">
        <div class="container">
            <h2 class="section-title">Proses Kerja Kami</h2>
            <div class="process-steps">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <h4>Konsultasi</h4>
                    <p>Diskusikan kebutuhan dan tujuan proyek Anda</p>
                </div>
                
                <div class="process-step">
                    <div class="step-number">2</div>
                    <h4>Perencanaan</h4>
                    <p>Buat timeline dan rencana detail proyek</p>
                </div>
                
                <div class="process-step">
                    <div class="step-number">3</div>
                    <h4>Desain & Development</h4>
                    <p>Implementasi sesuai spesifikasi yang disepakati</p>
                </div>
                
                <div class="process-step">
                    <div class="step-number">4</div>
                    <h4>Testing & Launch</h4>
                    <p>Uji coba dan peluncuran proyek</p>
                </div>
                
                <div class="process-step">
                    <div class="step-number">5</div>
                    <h4>Support</h4>
                    <p>Dukungan pasca launch dan maintenance</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" style="padding: 80px 0; text-align: center;">
        <div class="container">
            <h2>Siap Mengembangkan Bisnis Anda?</h2>
            <p>Konsultasikan kebutuhan digital Anda dengan tim ahli kami</p>
            <a href="contact.php" class="btn btn-primary" style="margin-top: 30px; font-size: 1.2rem;">
                <i class="fas fa-calendar-check"></i> Jadwalkan Konsultasi
            </a>
        </div>
    </section>
</main>

<style>
    .services-hero {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        padding: 100px 0 60px;
        text-align: center;
    }
    
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        padding: 80px 0;
    }
    
    .service-card {
        background: white;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }
    
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .service-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 20px;
    }
    
    .service-card h3 {
        margin-bottom: 15px;
        color: var(--dark-color);
    }
    
    .service-features {
        list-style: none;
        padding: 0;
        margin: 20px 0;
        flex-grow: 1;
    }
    
    .service-features li {
        margin-bottom: 10px;
        padding-left: 25px;
        position: relative;
    }
    
    .service-features li i {
        position: absolute;
        left: 0;
        color: var(--success-color);
    }
    
    .service-price {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        margin: 20px 0;
    }
    
    .service-price span {
        color: var(--gray-color);
        font-size: 0.9rem;
    }
    
    .service-price h4 {
        color: var(--primary-color);
        font-size: 2rem;
        margin: 10px 0 0;
    }
    
    .process-steps {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        margin-top: 50px;
        position: relative;
    }
    
    .process-steps:before {
        content: '';
        position: absolute;
        top: 40px;
        left: 10%;
        right: 10%;
        height: 3px;
        background: var(--primary-color);
        z-index: 1;
    }
    
    .process-step {
        text-align: center;
        width: 18%;
        position: relative;
        z-index: 2;
    }
    
    .step-number {
        width: 80px;
        height: 80px;
        background: white;
        border: 3px solid var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary-color);
        margin: 0 auto 20px;
    }
    
    .cta-section {
        background: linear-gradient(rgba(74, 111, 165, 0.9), rgba(22, 96, 136, 0.9));
        color: white;
    }
    
    @media (max-width: 992px) {
        .process-steps {
            flex-direction: column;
            gap: 40px;
        }
        
        .process-steps:before {
            display: none;
        }
        
        .process-step {
            width: 100%;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>