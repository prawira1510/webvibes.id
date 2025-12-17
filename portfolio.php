<?php
session_start();
include 'includes/config.php';
include 'includes/database.php';
include 'includes/functions.php';

$pageTitle = "Portfolio";

// Pagination
$items_per_page = 6;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $items_per_page;

// Get total items
$total_query = "SELECT COUNT(*) as total FROM portfolio";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_items = $total_row['total'];

// Get portfolio items with pagination
$query = "SELECT * FROM portfolio ORDER BY project_date DESC LIMIT $offset, $items_per_page";
$result = mysqli_query($conn, $query);

// Get categories for filter
$category_query = "SELECT DISTINCT category FROM portfolio WHERE category IS NOT NULL";
$category_result = mysqli_query($conn, $category_query);

// Filter by category if selected
if(isset($_GET['category']) && !empty($_GET['category'])) {
    $category = clean_input($_GET['category']);
    $query = "SELECT * FROM portfolio WHERE category = '$category' ORDER BY project_date DESC LIMIT $offset, $items_per_page";
    $result = mysqli_query($conn, $query);
}

include 'includes/header.php';
?>

<main style="margin-top: 80px;">
    <!-- Portfolio Hero -->
    <section class="portfolio-hero">
        <div class="container">
            <h1>Portfolio Kami</h1>
            <p class="tagline">Lihat proyek-proyek terbaik yang telah kami selesaikan</p>
        </div>
    </section>

    <!-- Filter -->
    <section class="portfolio-filter">
        <div class="container">
            <div class="filter-container">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <?php while($cat = mysqli_fetch_assoc($category_result)): ?>
                    <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $cat['category'])); ?>">
                        <?php echo $cat['category']; ?>
                    </button>
                <?php endwhile; ?>
                
                <!-- Search Form -->
                <form method="GET" class="portfolio-search" style="margin-left: auto;">
                    <input type="text" name="search" placeholder="Cari portfolio..." 
                           value="<?php echo $_GET['search'] ?? ''; ?>" class="form-control" style="display: inline-block; width: auto;">
                    <button type="submit" class="btn btn-primary" style="margin-left: 10px;">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="portfolio-full">
        <div class="container">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="portfolio-grid-full" id="portfolioGrid">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <div class="portfolio-item-full" 
                             data-category="<?php echo strtolower(str_replace(' ', '-', $row['category'])); ?>">
                            <div class="portfolio-image">
                                <img src="uploads/portfolio/<?php echo $row['image']; ?>" 
                                     alt="<?php echo $row['title']; ?>">
                                <div class="portfolio-overlay">
                                    <a href="#" class="view-btn" 
                                       data-id="<?php echo $row['id']; ?>"
                                       data-title="<?php echo $row['title']; ?>"
                                       data-description="<?php echo $row['description']; ?>"
                                       data-image="uploads/portfolio/<?php echo $row['image']; ?>"
                                       data-category="<?php echo $row['category']; ?>"
                                       data-client="<?php echo $row['client']; ?>"
                                       data-date="<?php echo date('F Y', strtotime($row['project_date'])); ?>">
                                        <i class="fas fa-expand"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portfolio-info">
                                <span class="portfolio-category"><?php echo $row['category']; ?></span>
                                <h4><?php echo $row['title']; ?></h4>
                                <p><?php echo substr($row['description'], 0, 100); ?>...</p>
                                <div class="portfolio-meta">
                                    <span><i class="fas fa-user"></i> <?php echo $row['client']; ?></span>
                                    <span><i class="fas fa-calendar"></i> <?php echo date('M Y', strtotime($row['project_date'])); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <?php echo pagination($total_items, $items_per_page, $current_page, 'portfolio.php'); ?>
            <?php else: ?>
                <div class="no-portfolio">
                    <i class="fas fa-folder-open" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                    <h3>Belum ada portfolio</h3>
                    <p>Portfolio akan segera ditambahkan</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Portfolio Modal -->
    <div id="portfolioDetailModal" class="modal">
        <div class="modal-content portfolio-modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-body">
                <div class="modal-image">
                    <img id="modalDetailImage" src="" alt="">
                </div>
                <div class="modal-info">
                    <span class="modal-category" id="modalCategory"></span>
                    <h2 id="modalTitle"></h2>
                    <p id="modalDescription"></p>
                    
                    <div class="modal-details">
                        <div class="detail-item">
                            <i class="fas fa-user"></i>
                            <div>
                                <strong>Klien</strong>
                                <p id="modalClient"></p>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-calendar"></i>
                            <div>
                                <strong>Tanggal</strong>
                                <p id="modalDate"></p>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-tag"></i>
                            <div>
                                <strong>Kategori</strong>
                                <p id="modalCategoryText"></p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="contact.php" class="btn btn-primary" style="margin-top: 30px;">
                        <i class="fas fa-paper-plane"></i> Pesan Proyek Serupa
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .portfolio-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 100px 0 60px;
        text-align: center;
    }
    
    .portfolio-filter {
        background: white;
        padding: 30px 0;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        position: sticky;
        top: 70px;
        z-index: 100;
    }
    
    .filter-container {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .filter-btn {
        padding: 8px 20px;
        background: #f8f9fa;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .filter-btn:hover,
    .filter-btn.active {
        background: var(--primary-color);
        color: white;
    }
    
    .portfolio-search {
        display: flex;
        align-items: center;
    }
    
    .portfolio-grid-full {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        padding: 80px 0;
    }
    
    .portfolio-item-full {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    
    .portfolio-item-full:hover {
        transform: translateY(-10px);
    }
    
    .portfolio-image {
        position: relative;
        height: 250px;
        overflow: hidden;
    }
    
    .portfolio-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .portfolio-item-full:hover .portfolio-image img {
        transform: scale(1.1);
    }
    
    .portfolio-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .portfolio-item-full:hover .portfolio-overlay {
        opacity: 1;
    }
    
    .view-btn {
        width: 60px;
        height: 60px;
        background: var(--primary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 1.5rem;
        transition: background 0.3s;
    }
    
    .view-btn:hover {
        background: var(--secondary-color);
        color: white;
    }
    
    .portfolio-info {
        padding: 25px;
    }
    
    .portfolio-category {
        display: inline-block;
        background: #f0f7ff;
        color: var(--primary-color);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        margin-bottom: 15px;
    }
    
    .portfolio-info h4 {
        margin-bottom: 10px;
        color: var(--dark-color);
    }
    
    .portfolio-meta {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        color: var(--gray-color);
        font-size: 0.9rem;
    }
    
    .portfolio-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .portfolio-meta i {
        color: var(--primary-color);
    }
    
    /* Pagination Styles */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 50px;
    }
    
    .pagination a {
        padding: 10px 20px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 5px;
        text-decoration: none;
        color: var(--dark-color);
        transition: all 0.3s;
    }
    
    .pagination a:hover,
    .pagination a.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    
    /* Portfolio Detail Modal */
    .portfolio-modal-content {
        max-width: 1000px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .modal-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        padding: 20px 0;
    }
    
    .modal-image {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .modal-image img {
        width: 100%;
        height: auto;
        border-radius: 10px;
    }
    
    .modal-info h2 {
        margin: 10px 0 20px;
        color: var(--dark-color);
    }
    
    .modal-category {
        display: inline-block;
        background: #f0f7ff;
        color: var(--primary-color);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
    }
    
    .modal-details {
        margin-top: 30px;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
    }
    
    .detail-item i {
        font-size: 1.5rem;
        color: var(--primary-color);
    }
    
    .detail-item strong {
        display: block;
        color: var(--gray-color);
        font-size: 0.9rem;
    }
    
    .no-portfolio {
        text-align: center;
        padding: 100px 0;
        color: var(--gray-color);
    }
    
    @media (max-width: 768px) {
        .modal-body {
            grid-template-columns: 1fr;
        }
        
        .filter-container {
            flex-direction: column;
            align-items: stretch;
        }
        
        .portfolio-search {
            margin-left: 0;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item-full');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            
            // Show/hide portfolio items
            portfolioItems.forEach(item => {
                if(filter === 'all' || item.dataset.category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Portfolio detail modal
    const viewBtns = document.querySelectorAll('.view-btn');
    const modal = document.getElementById('portfolioDetailModal');
    const closeModal = modal.querySelector('.close-modal');
    
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Get data from clicked item
            document.getElementById('modalDetailImage').src = this.dataset.image;
            document.getElementById('modalDetailImage').alt = this.dataset.title;
            document.getElementById('modalTitle').textContent = this.dataset.title;
            document.getElementById('modalDescription').textContent = this.dataset.description;
            document.getElementById('modalCategory').textContent = this.dataset.category;
            document.getElementById('modalCategoryText').textContent = this.dataset.category;
            document.getElementById('modalClient').textContent = this.dataset.client;
            document.getElementById('modalDate').textContent = this.dataset.date;
            
            // Show modal
            modal.style.display = 'block';
        });
    });
    
    // Close modal
    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', (e) => {
        if(e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>