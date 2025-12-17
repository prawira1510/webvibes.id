<?php
// File installer untuk setup database
session_start();

// Cek jika sudah diinstall
if(file_exists('includes/config.php')) {
    include 'includes/config.php';
    
    if(defined('DB_HOST') && defined('DB_NAME')) {
        header('Location: index.php');
        exit;
    }
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db_host = $_POST['db_host'];
    $db_name = $_POST['db_name'];
    $db_user = $_POST['db_user'];
    $db_pass = $_POST['db_pass'];
    
    // Coba koneksi ke database
    try {
        $conn = mysqli_connect($db_host, $db_user, $db_pass);
        
        if(!$conn) {
            $error = 'Koneksi ke database gagal: ' . mysqli_connect_error();
        } else {
            // Coba buat database jika belum ada
            $create_db = mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db_name");
            
            if(!$create_db) {
                $error = 'Gagal membuat database: ' . mysqli_error($conn);
            } else {
                // Pilih database
                mysqli_select_db($conn, $db_name);
                
                // Buat tabel-tabel
                $sql = file_get_contents('webvibes.sql');
                $queries = explode(';', $sql);
                
                foreach($queries as $query) {
                    $query = trim($query);
                    if(!empty($query)) {
                        mysqli_query($conn, $query);
                    }
                }
                
                // Buat file config
                $config_content = "<?php
// Konfigurasi Database
define('DB_HOST', '$db_host');
define('DB_USER', '$db_user');
define('DB_PASS', '$db_pass');
define('DB_NAME', '$db_name');

// Konfigurasi Situs
define('SITE_NAME', 'WEBVIBES.ID');
define('SITE_URL', '" . (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . "');
define('ADMIN_EMAIL', 'admin@webvibes.id');

// Konfigurasi Upload
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf']);
define('UPLOAD_DIR', 'uploads/portfolio/');

// Mulai session
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Jakarta');
?>";
                
                file_put_contents('includes/config.php', $config_content);
                
                // Buat folder uploads jika belum ada
                if(!file_exists('uploads/portfolio')) {
                    mkdir('uploads/portfolio', 0755, true);
                }
                
                $success = 'Instalasi berhasil!';
                
                // Redirect setelah 3 detik
                header('refresh:3;url=index.php');
            }
        }
    } catch(Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Instalasi WEBVIBES.ID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .install-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            padding: 40px;
        }
        
        .install-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .install-header h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .install-header p {
            color: #666;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }
        
        .btn:hover {
            background: #764ba2;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .requirements {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .requirements h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .requirements ul {
            list-style: none;
            padding-left: 0;
        }
        
        .requirements li {
            margin-bottom: 10px;
            padding-left: 25px;
            position: relative;
        }
        
        .requirements li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
        }
        
        .requirements li.error:before {
            content: '✗';
            color: #dc3545;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-indicator:before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: #ddd;
            z-index: 1;
        }
        
        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            background: white;
            padding: 0 10px;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: white;
            font-weight: bold;
        }
        
        .step.active .step-number {
            background: #667eea;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-header">
            <h1><i class="fas fa-rocket"></i> WEBVIBES.ID</h1>
            <p>Instalasi Website</p>
        </div>
        
        <div class="step-indicator">
            <div class="step active">
                <div class="step-number">1</div>
                <div>Database</div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div>Config</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div>Selesai</div>
            </div>
        </div>
        
        <?php if($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <p>Anda akan dialihkan ke halaman utama dalam 3 detik...</p>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="requirements">
            <h3>Persyaratan Sistem</h3>
            <ul>
                <li class="<?php echo version_compare(PHP_VERSION, '7.4.0') >= 0 ? '' : 'error'; ?>">
                    PHP 7.4 atau lebih tinggi (<?php echo PHP_VERSION; ?>)
                </li>
                <li>MySQL 5.6 atau lebih tinggi</li>
                <li>Mod_rewrite enabled</li>
                <li>GD Library enabled</li>
            </ul>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="db_host">Database Host</label>
                <input type="text" id="db_host" name="db_host" value="localhost" required>
            </div>
            
            <div class="form-group">
                <label for="db_name">Database Name</label>
                <input type="text" id="db_name" name="db_name" value="webvibes_db" required>
            </div>
            
            <div class="form-group">
                <label for="db_user">Database Username</label>
                <input type="text" id="db_user" name="db_user" value="root" required>
            </div>
            
            <div class="form-group">
                <label for="db_pass">Database Password</label>
                <input type="password" id="db_pass" name="db_pass" value="">
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-database"></i> Install Database
            </button>
        </form>
    </div>
</body>
</html>