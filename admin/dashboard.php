<?php
session_start();
include '../includes/config.php';
include '../includes/database.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get statistics
$stats = [
    'total_visits' => 1245,
    'portfolio_count' => mysqli_num_rows(mysqli_query($conn, "SELECT id FROM portfolio")),
    'messages' => mysqli_num_rows(mysqli_query($conn, "SELECT id FROM messages")),
    'projects' => 8
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - WEBVIBES.ID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <?php echo $_SESSION['admin_username']; ?>!</p>
        
        <!-- Stats Cards -->
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Total Kunjungan</h3>
                <div class="number"><?php echo $stats['total_visits']; ?></div>
            </div>
            
            <div class="dashboard-card">
                <h3>Portfolio</h3>
                <div class="number"><?php echo $stats['portfolio_count']; ?></div>
            </div>
            
            <div class="dashboard-card">
                <h3>Pesan Baru</h3>
                <div class="number"><?php echo $stats['messages']; ?></div>
            </div>
            
            <div class="dashboard-card">
                <h3>Proyek Aktif</h3>
                <div class="number"><?php echo $stats['projects']; ?></div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-grid">
                <a href="manage_portfolio.php" class="action-card">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Portfolio</span>
                </a>
                
                <a href="#" class="action-card">
                    <i class="fas fa-envelope"></i>
                    <span>Lihat Pesan</span>
                </a>
                
                <a href="#" class="action-card">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analytics</span>
                </a>
                
                <a href="logout.php" class="action-card">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- Recent Messages Table -->
        <div class="table-responsive" style="margin-top: 40px;">
            <h3>Pesan Terbaru</h3>
            <?php
            $query = "SELECT * FROM messages ORDER BY created_at DESC LIMIT 5";
            $result = mysqli_query($conn, $query);
            
            if(mysqli_num_rows($result) > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo substr($row['message'], 0, 50); ?>...</td>
                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Belum ada pesan.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <style>
        .quick-actions {
            margin-top: 40px;
        }
        
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .action-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--dark-color);
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            color: var(--primary-color);
        }
        
        .action-card i {
            font-size: 2.5rem;
            color: var(--primary-color);
        }
        
        .action-card span {
            font-weight: 600;
        }
    </style>
</body>
</html>