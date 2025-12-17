<?php
// Fungsi untuk generate pagination
function pagination($total_items, $items_per_page, $current_page, $url) {
    $total_pages = ceil($total_items / $items_per_page);
    
    if($total_pages <= 1) return '';
    
    $pagination = '<div class="pagination">';
    
    // Previous button
    if($current_page > 1) {
        $pagination .= '<a href="' . $url . '?page=' . ($current_page - 1) . '">&laquo; Prev</a>';
    }
    
    // Page numbers
    for($i = 1; $i <= $total_pages; $i++) {
        if($i == $current_page) {
            $pagination .= '<a href="#" class="active">' . $i . '</a>';
        } else {
            $pagination .= '<a href="' . $url . '?page=' . $i . '">' . $i . '</a>';
        }
    }
    
    // Next button
    if($current_page < $total_pages) {
        $pagination .= '<a href="' . $url . '?page=' . ($current_page + 1) . '">Next &raquo;</a>';
    }
    
    $pagination .= '</div>';
    
    return $pagination;
}

// Fungsi untuk mengirim email
function send_email($to, $subject, $message, $from = null) {
    if($from === null) {
        $from = ADMIN_EMAIL;
    }
    
    $headers = "From: " . $from . "\r\n";
    $headers .= "Reply-To: " . $from . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Fungsi untuk format tanggal Indonesia
function indonesian_date($date) {
    $month = array (
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    
    $split = explode('-', $date);
    return $split[2] . ' ' . $month[ (int)$split[1] ] . ' ' . $split[0];
}

// Fungsi untuk log aktivitas
function log_activity($activity, $user_id = null) {
    global $conn;
    
    $user_id = $user_id ?? (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0);
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    $query = "INSERT INTO activity_logs (user_id, activity, ip_address, created_at) 
              VALUES (?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iss", $user_id, $activity, $ip_address);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
?>