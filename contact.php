<?php
session_start();
include 'includes/config.php';
include 'includes/database.php';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $subject = clean_input($_POST['subject']);
    $message = clean_input($_POST['message']);
    
    // Validate email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email tidak valid!';
    } else {
        // Save to database
        $query = "INSERT INTO messages (name, email, phone, subject, message, created_at) 
                  VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $subject, $message);
        
        if(mysqli_stmt_execute($stmt)) {
            $success = 'Pesan berhasil dikirim! Kami akan menghubungi Anda segera.';
            
            // Clear form
            $_POST = [];
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="form-container" style="margin-top: 100px;">
    <h1 style="text-align: center; margin-bottom: 30px;">Hubungi Kami</h1>
    
    <?php if($success): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" id="contactForm">
        <div class="form-group">
            <label for="name">Nama Lengkap *</label>
            <input type="text" id="name" name="name" class="form-control" required 
                   value="<?php echo $_POST['name'] ?? ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" class="form-control" required
                   value="<?php echo $_POST['email'] ?? ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="phone">Nomor Telepon</label>
            <input type="tel" id="phone" name="phone" class="form-control"
                   value="<?php echo $_POST['phone'] ?? ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="subject">Subjek *</label>
            <input type="text" id="subject" name="subject" class="form-control" required
                   value="<?php echo $_POST['subject'] ?? ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="message">Pesan *</label>
            <textarea id="message" name="message" class="form-control" rows="6" required><?php echo $_POST['message'] ?? ''; ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Kirim Pesan
        </button>
    </form>
    
    <div style="margin-top: 50px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
        <div class="contact-info">
            <h3><i class="fas fa-map-marker-alt"></i> Alamat</h3>
            <p>Jl. Digital No. 123<br>Jakarta Selatan 12345</p>
        </div>
        
        <div class="contact-info">
            <h3><i class="fas fa-phone"></i> Telepon</h3>
            <p>(021) 1234-5678<br>0812-3456-7890</p>
        </div>
        
        <div class="contact-info">
            <h3><i class="fas fa-envelope"></i> Email</h3>
            <p>info@webvibes.id<br>support@webvibes.id</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>