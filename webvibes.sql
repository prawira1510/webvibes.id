-- Database: webvibes_db
-- PHP Version: 7.4+

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS `webvibes_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `webvibes_db`;

-- --------------------------------------------------------
-- Struktur tabel `portfolio`
CREATE TABLE `portfolio` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `client` varchar(100) DEFAULT NULL,
  `project_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `portfolio`
INSERT INTO `portfolio` (`id`, `title`, `description`, `image`, `category`, `client`, `project_date`, `created_at`) VALUES
(1, 'Website E-commerce Fashion Store', 'Pengembangan website e-commerce dengan fitur lengkap untuk toko fashion online. Termasuk sistem pembayaran, manajemen produk, dan dashboard admin.', 'ecommerce-fashion.jpg', 'E-commerce', 'Fashion Store Indonesia', '2024-01-15', '2024-01-15 08:00:00'),
(2, 'Mobile App Food Delivery', 'Aplikasi mobile untuk layanan pesan antar makanan dengan fitur GPS tracking, pembayaran digital, dan sistem rating.', 'foodapp-delivery.jpg', 'Mobile App', 'FoodExpress', '2024-02-20', '2024-02-20 10:30:00'),
(3, 'Website Company Profile', 'Website perusahaan dengan desain modern dan responsif untuk perusahaan teknologi.', 'company-profile-tech.jpg', 'Company Profile', 'Tech Solutions Indonesia', '2024-03-10', '2024-03-10 14:15:00'),
(4, 'Sistem Manajemen Inventory', 'Sistem web-based untuk manajemen inventory dengan fitur barcode scanning dan reporting.', 'inventory-system.jpg', 'Web Development', 'Retail Corp', '2024-01-30', '2024-01-30 09:45:00'),
(5, 'UI/UX Design E-learning Platform', 'Desain user interface dan user experience untuk platform e-learning dengan fokus pada user experience.', 'elearning-uiux.jpg', 'UI/UX Design', 'EduTech Startup', '2024-02-15', '2024-02-15 11:20:00'),
(6, 'Landing Page Campaign', 'Landing page untuk kampanye produk baru dengan optimasi conversion rate.', 'landing-page-campaign.jpg', 'Web Design', 'Marketing Agency', '2024-03-05', '2024-03-05 16:00:00');

-- --------------------------------------------------------
-- Struktur tabel `messages`
CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `messages`
INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `created_at`) VALUES
(1, 'Budi Santoso', 'budi@email.com', '081234567890', 'Konsultasi Website', 'Saya ingin konsultasi tentang pembuatan website perusahaan. Mohon informasikan jadwal yang tersedia.', 1, '2024-03-01 09:30:00'),
(2, 'Sari Dewi', 'sari@email.com', '082345678901', 'Mobile App Development', 'Apakah Anda bisa membuat aplikasi mobile untuk bisnis retail?', 1, '2024-03-02 14:15:00'),
(3, 'Ahmad Rizki', 'ahmad@email.com', '083456789012', 'Maintenance Website', 'Website saya perlu maintenance dan update keamanan. Bisa membantu?', 0, '2024-03-03 11:00:00');

-- --------------------------------------------------------
-- Struktur tabel `users`
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','editor') DEFAULT 'editor',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `users`
-- Password untuk admin: admin123
INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `role`, `last_login`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@webvibes.id', 'Administrator', 'admin', '2024-03-03 10:00:00', '2024-01-01 00:00:00'),
(2, 'editor', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'editor@webvibes.id', 'Content Editor', 'editor', NULL, '2024-01-01 00:00:00');

-- --------------------------------------------------------
-- Struktur tabel `activity_logs`
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `activity_logs`
INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `created_at`) VALUES
(1, 1, 'Login ke sistem', '127.0.0.1', '2024-03-03 10:00:00'),
(2, 1, 'Menambah portfolio baru', '127.0.0.1', '2024-03-03 10:15:00'),
(3, 1, 'Mengupdate portfolio ID 1', '127.0.0.1', '2024-03-03 11:30:00');

-- --------------------------------------------------------
-- Struktur tabel `settings`
CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `settings`
INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'site_title', 'WEBVIBES.ID'),
(2, 'site_description', 'Solusi Digital Inovatif untuk Bisnis Anda'),
(3, 'site_keywords', 'web development, mobile app, seo, digital agency'),
(4, 'contact_email', 'info@webvibes.id'),
(5, 'contact_phone', '(021) 1234-5678'),
(6, 'contact_address', 'Jl. Digital No. 123, Jakarta Selatan 12345'),
(7, 'facebook_url', 'https://facebook.com/webvibesid'),
(8, 'instagram_url', 'https://instagram.com/webvibesid'),
(9, 'twitter_url', 'https://twitter.com/webvibesid'),
(10, 'linkedin_url', 'https://linkedin.com/company/webvibesid'),
(11, 'whatsapp_number', '6281234567890'),
(12, 'working_hours', 'Senin - Jumat: 09:00 - 17:00');

-- --------------------------------------------------------
-- Struktur tabel `testimonials`
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_position` varchar(100) DEFAULT NULL,
  `client_company` varchar(100) DEFAULT NULL,
  `testimonial` text NOT NULL,
  `client_image` varchar(255) DEFAULT NULL,
  `rating` int(1) DEFAULT 5,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `testimonials`
INSERT INTO `testimonials` (`id`, `client_name`, `client_position`, `client_company`, `testimonial`, `client_image`, `rating`, `is_active`, `created_at`) VALUES
(1, 'Rina Wijaya', 'Marketing Manager', 'Fashion Store Indonesia', 'Website e-commerce yang dibuat oleh WEBVIBES.ID sangat membantu meningkatkan penjualan online kami. Tim yang profesional dan responsif!', 'client1.jpg', 5, 1, '2024-02-15 09:00:00'),
(2, 'Hendra Kurniawan', 'CEO', 'Tech Solutions', 'Pelayanan yang luar biasa! Website company profile kami dibuat dengan sangat baik dan sesuai dengan kebutuhan bisnis.', 'client2.jpg', 5, 1, '2024-02-20 14:30:00'),
(3, 'Dewi Lestari', 'Founder', 'EduTech Startup', 'UI/UX design yang dibuat sangat user-friendly. Pengguna memberikan feedback yang positif tentang kemudahan penggunaan platform kami.', 'client3.jpg', 4, 1, '2024-03-01 11:15:00');

-- --------------------------------------------------------
-- Struktur tabel `blog_posts`
CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `excerpt` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT 1,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `published_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data untuk tabel `blog_posts`
INSERT INTO `blog_posts` (`id`, `title`, `slug`, `content`, `excerpt`, `featured_image`, `author_id`, `category`, `tags`, `is_published`, `views`, `created_at`) VALUES
(1, 'Tips Memilih Layanan Web Development Terbaik', 'tips-memilih-layanan-web-development-terbaik', '<p>Dalam era digital seperti sekarang, memiliki website yang profesional dan fungsional menjadi kebutuhan penting bagi setiap bisnis. Namun, memilih penyedia layanan web development yang tepat bisa menjadi tantangan tersendiri. Berikut adalah beberapa tips yang dapat membantu Anda:</p>\r\n\r\n<h3>1. Evaluasi Portofolio</h3>\r\n<p>Periksa hasil kerja sebelumnya dari penyedia layanan. Lihat apakah gaya dan kualitasnya sesuai dengan yang Anda harapkan.</p>\r\n\r\n<h3>2. Perhatikan Teknologi yang Digunakan</h3>\r\n<p>Pastikan penyedia layanan menggunakan teknologi terkini dan sesuai dengan kebutuhan website Anda.</p>\r\n\r\n<h3>3. Cek Testimoni Klien</h3>\r\n<p>Baca pengalaman klien sebelumnya untuk mengetahui kualitas layanan dan profesionalisme tim.</p>\r\n\r\n<h3>4. Pertimbangkan Harga dan Nilai</h3>\r\n<p>Jangan hanya melihat harga termurah, tetapi pertimbangkan juga nilai yang Anda dapatkan untuk investasi tersebut.</p>\r\n\r\n<h3>5. Layanan Purna Jual</h3>\r\n<p>Pastikan ada layanan maintenance dan dukungan setelah website diluncurkan.</p>', 'Panduan lengkap untuk memilih penyedia layanan web development yang tepat untuk bisnis Anda.', 'blog1.jpg', 1, 'Web Development', 'web development, tips, bisnis', 1, 156, '2024-02-10 08:00:00'),
(2, 'Mengapa SEO Penting untuk Bisnis Online?', 'mengapa-seo-penting-untuk-bisnis-online', '<p>SEO (Search Engine Optimization) adalah strategi penting untuk meningkatkan visibilitas website di mesin pencari seperti Google. Berikut alasan mengapa SEO sangat penting:</p>\r\n\r\n<h3>1. Meningkatkan Traffic Organik</h3>\r\n<p>SEO membantu website Anda muncul di halaman pertama hasil pencarian, yang akan meningkatkan traffic organik secara signifikan.</p>\r\n\r\n<h3>2. Meningkatkan Kredibilitas</h3>\r\n<p>Website yang muncul di halaman pertama Google dianggap lebih kredibel oleh pengguna.</p>\r\n\r\n<h3>3. ROI yang Tinggi</h3>\r\n<p>Meskipun memerlukan waktu, SEO memberikan return on investment yang tinggi dalam jangka panjang.</p>\r\n\r\n<h3>4. Pengalaman Pengguna yang Lebih Baik</h3>\r\n<p>SEO tidak hanya tentang keyword, tetapi juga tentang memberikan pengalaman terbaik bagi pengguna.</p>\r\n\r\n<h3>5. Kompetitif di Pasar</h3>\r\n<p>Dengan SEO yang baik, Anda dapat bersaing dengan bisnis yang lebih besar di industri yang sama.</p>', 'Artikel tentang pentingnya SEO untuk kesuksesan bisnis online di era digital.', 'blog2.jpg', 1, 'SEO', 'seo, digital marketing, bisnis online', 1, 203, '2024-02-15 10:30:00');

-- --------------------------------------------------------
-- Struktur tabel `subscribers`
CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `unsubscribed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Index untuk tabel `portfolio`
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category` (`category`),
  ADD KEY `project_date` (`project_date`);

-- Index untuk tabel `messages`
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `is_read` (`is_read`);

-- Index untuk tabel `users`
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

-- Index untuk tabel `activity_logs`
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `created_at` (`created_at`);

-- Index untuk tabel `settings`
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

-- Index untuk tabel `testimonials`
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `is_active` (`is_active`);

-- Index untuk tabel `blog_posts`
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `category` (`category`),
  ADD KEY `is_published` (`is_published`),
  ADD KEY `created_at` (`created_at`);

-- Index untuk tabel `subscribers`
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `is_active` (`is_active`);

-- AUTO_INCREMENT untuk tabel `portfolio`
ALTER TABLE `portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- AUTO_INCREMENT untuk tabel `messages`
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- AUTO_INCREMENT untuk tabel `users`
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- AUTO_INCREMENT untuk tabel `activity_logs`
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- AUTO_INCREMENT untuk tabel `settings`
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

-- AUTO_INCREMENT untuk tabel `testimonials`
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- AUTO_INCREMENT untuk tabel `blog_posts`
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- AUTO_INCREMENT untuk tabel `subscribers`
ALTER TABLE `subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- Kunci asing untuk tabel `activity_logs`
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

-- Kunci asing untuk tabel `blog_posts`
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;