<?php
session_start();
include '../includes/config.php';
include '../includes/database.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

// Handle form submission for add/edit
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $category = clean_input($_POST['category']);
    $client = clean_input($_POST['client']);
    $project_date = clean_input($_POST['project_date']);
    
    // Check if editing existing portfolio
    if(isset($_POST['portfolio_id']) && !empty($_POST['portfolio_id'])) {
        $portfolio_id = (int)$_POST['portfolio_id'];
        
        // Handle image upload if new image is provided
        if(!empty($_FILES['image']['name'])) {
            $upload_result = upload_file($_FILES['image'], UPLOAD_DIR);
            
            if($upload_result['success']) {
                $image = $upload_result['filename'];
                
                // Update with new image
                $query = "UPDATE portfolio SET title = ?, description = ?, category = ?, 
                         client = ?, project_date = ?, image = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "ssssssi", $title, $description, $category, 
                                     $client, $project_date, $image, $portfolio_id);
            } else {
                $error = $upload_result['message'];
            }
        } else {
            // Update without changing image
            $query = "UPDATE portfolio SET title = ?, description = ?, category = ?, 
                     client = ?, project_date = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "sssssi", $title, $description, $category, 
                                 $client, $project_date, $portfolio_id);
        }
        
        if(!$error && isset($stmt)) {
            if(mysqli_stmt_execute($stmt)) {
                $message = 'Portfolio berhasil diperbarui!';
            } else {
                $error = 'Gagal memperbarui portfolio!';
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        // Add new portfolio
        if(!empty($_FILES['image']['name'])) {
            $upload_result = upload_file($_FILES['image'], UPLOAD_DIR);
            
            if($upload_result['success']) {
                $image = $upload_result['filename'];
                
                $query = "INSERT INTO portfolio (title, description, category, client, project_date, image, created_at) 
                         VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "ssssss", $title, $description, $category, 
                                     $client, $project_date, $image);
                
                if(mysqli_stmt_execute($stmt)) {
                    $message = 'Portfolio berhasil ditambahkan!';
                } else {
                    $error = 'Gagal menambahkan portfolio!';
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = $upload_result['message'];
            }
        } else {
            $error = 'Silakan pilih gambar untuk portfolio!';
        }
    }
}

// Handle delete request
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    
    // Get image name before deleting
    $query = "SELECT image FROM portfolio WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $image_name);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    
    // Delete from database
    $query = "DELETE FROM portfolio WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    
    if(mysqli_stmt_execute($stmt)) {
        // Delete image file
        if($image_name && file_exists(UPLOAD_DIR . $image_name)) {
            unlink(UPLOAD_DIR . $image_name);
        }
        $message = 'Portfolio berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus portfolio!';
    }
    mysqli_stmt_close($stmt);
}

// Get portfolio for editing
$edit_portfolio = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $query = "SELECT * FROM portfolio WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $edit_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $edit_portfolio = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

// Get all portfolio items
$query = "SELECT * FROM portfolio ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Portfolio - WEBVIBES.ID</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .image-preview {
            max-width: 200px;
            margin-top: 10px;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .image-preview img {
            width: 100%;
            height: auto;
        }
        
        .table-actions {
            display: flex;
            gap: 5px;
        }
        
        .table-actions a {
            padding: 5px 10px;
            border-radius: 3px;
            text-decoration: none;
            font-size: 0.85rem;
        }
        
        .btn-edit {
            background: #ffc107;
            color: #000;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        .btn-view {
            background: #17a2b8;
            color: white;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1><?php echo $edit_portfolio ? 'Edit Portfolio' : 'Kelola Portfolio'; ?></h1>
            <div class="action-buttons">
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="?add=1" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Baru
                </a>
            </div>
        </div>
        
        <?php if($message): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <?php if(isset($_GET['add']) || isset($_GET['edit'])): ?>
            <div class="form-container" style="margin: 0; max-width: 100%;">
                <form method="POST" action="" enctype="multipart/form-data">
                    <?php if($edit_portfolio): ?>
                        <input type="hidden" name="portfolio_id" value="<?php echo $edit_portfolio['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title">Judul Portfolio *</label>
                        <input type="text" id="title" name="title" class="form-control" required 
                               value="<?php echo $edit_portfolio['title'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Deskripsi *</label>
                        <textarea id="description" name="description" class="form-control" rows="5" required><?php echo $edit_portfolio['description'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Kategori *</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Web Development" <?php echo ($edit_portfolio['category'] ?? '') == 'Web Development' ? 'selected' : ''; ?>>Web Development</option>
                            <option value="Mobile App" <?php echo ($edit_portfolio['category'] ?? '') == 'Mobile App' ? 'selected' : ''; ?>>Mobile App</option>
                            <option value="UI/UX Design" <?php echo ($edit_portfolio['category'] ?? '') == 'UI/UX Design' ? 'selected' : ''; ?>>UI/UX Design</option>
                            <option value="E-commerce" <?php echo ($edit_portfolio['category'] ?? '') == 'E-commerce' ? 'selected' : ''; ?>>E-commerce</option>
                            <option value="Company Profile" <?php echo ($edit_portfolio['category'] ?? '') == 'Company Profile' ? 'selected' : ''; ?>>Company Profile</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="client">Klien *</label>
                        <input type="text" id="client" name="client" class="form-control" required
                               value="<?php echo $edit_portfolio['client'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="project_date">Tanggal Proyek *</label>
                        <input type="date" id="project_date" name="project_date" class="form-control" required
                               value="<?php echo $edit_portfolio['project_date'] ?? date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Gambar Portfolio *</label>
                        <input type="file" id="image" name="image" class="form-control" 
                               accept="image/*" <?php echo !$edit_portfolio ? 'required' : ''; ?>>
                        
                        <?php if($edit_portfolio && $edit_portfolio['image']): ?>
                            <div class="image-preview">
                                <p>Gambar saat ini:</p>
                                <img src="../uploads/portfolio/<?php echo $edit_portfolio['image']; ?>" 
                                     alt="<?php echo $edit_portfolio['title']; ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $edit_portfolio ? 'Update' : 'Simpan'; ?>
                        </button>
                        
                        <a href="manage_portfolio.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <!-- Portfolio List Table -->
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Klien</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="../uploads/portfolio/<?php echo $row['image']; ?>" 
                                             alt="<?php echo $row['title']; ?>" 
                                             style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;">
                                    </td>
                                    <td><?php echo $row['title']; ?></td>
                                    <td><?php echo $row['category']; ?></td>
                                    <td><?php echo $row['client']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['project_date'])); ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="?edit=<?php echo $row['id']; ?>" class="btn-edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../portfolio.php" target="_blank" class="btn-view">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="?delete=<?php echo $row['id']; ?>" 
                                               class="btn-delete"
                                               onclick="return confirm('Yakin ingin menghapus portfolio ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Belum ada portfolio.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>