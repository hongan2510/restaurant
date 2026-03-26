<?php
include 'db.php';

// Thiết lập tiêu đề trang cho header.php gọi
$page_title = "Menu Management";

// Nhúng file Header (đã chứa sidebar và CSS khung)
include 'header.php';

// SQL query: JOIN menu_items and categories
$sql = "SELECT m.id, m.item_name, m.price, m.image_url, m.status, c.category_name 
        FROM menu_items m 
        JOIN categories c ON m.category_id = c.id";
$result = $conn->query($sql);
?>

<style>
    /* --- CSS RIÊNG CHO TRANG MENU --- */
    .action-header { display: flex; justify-content: flex-end; margin-bottom: 25px; }

    .btn-add-premium {
        background-color: var(--primary-accent);
        color: white;
        padding: 12px 25px;
        text-decoration: none;
        border-radius: 30px;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(212, 163, 115, 0.2);
    }

    .btn-add-premium:hover {
        background-color: var(--primary-accent-hover);
        transform: translateY(-2px);
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 30px;
    }

    .menu-card {
        background: var(--card-bg);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        display: flex;
        flex-direction: column;
        opacity: 0;
        animation: cardFadeIn 0.5s ease forwards;
    }

    @keyframes cardFadeIn { to { opacity: 1; transform: translateY(0); } }

    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }

    .card-image-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
        background-color: #eee; /* Màu nền khi ảnh chưa load */
    }

    .card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .menu-card:hover .card-image { transform: scale(1.1); }

    .image-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0) 50%, rgba(0,0,0,0.4) 100%);
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .menu-card:hover .image-overlay { opacity: 1; }

    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        backdrop-filter: blur(5px);
    }
    .status-available { background-color: rgba(46, 213, 115, 0.85); color: white; }
    .status-out { background-color: rgba(255, 71, 87, 0.85); color: white; }

    .card-content { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
    .card-cat { color: var(--primary-accent); font-size: 0.8rem; font-weight: 500; text-transform: uppercase; margin-bottom: 8px; }
    .card-name { font-size: 1.3rem; margin: 0 0 15px 0; color: #333; font-weight: 500; }
    .card-bottom { margin-top: auto; padding-top: 15px; border-top: 1px solid #f0f0f0; }
    .card-price { font-size: 1.2rem; font-weight: 600; color: var(--price-color); }

    .card-actions-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        gap: 15px; opacity: 0; transition: opacity 0.3s; z-index: 2;
    }
    
    .menu-card:hover .card-actions-overlay { opacity: 1; }

    .btn-circle {
        width: 45px; height: 45px;
        border-radius: 50%;
        background-color: white;
        color: #333;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none;
        transition: 0.2s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .btn-circle:hover { transform: scale(1.1); }
</style>

<div class="action-header">
    <a href="add_item.php" class="btn-add-premium"><i class="fas fa-plus"></i> Add New Dish</a>
</div>

<div class="menu-grid">
    <?php
    if ($result->num_rows > 0) {
        $delay = 0;
        while($row = $result->fetch_assoc()) {
            $statusClass = ($row['status'] == 'Available') ? 'status-available' : 'status-out';
            
            // --- LOGIC KIỂM TRA ẢNH ---
            $image_path = $row['image_url'];
            // Nếu đường dẫn trống hoặc file không tồn tại trên server, dùng ảnh tạm
            if (empty($image_path) || !file_exists($image_path)) {
                $image_path = 'https://via.placeholder.com/400x300?text=' . urlencode($row['item_name']);
            }
            ?>
            
            <div class="menu-card" style="animation-delay: <?= $delay ?>s;">
                <div class="card-image-wrapper">
                    <img src="<?= $image_path ?>" class="card-image" alt="<?= htmlspecialchars($row['item_name']) ?>">
                    
                    <div class="image-overlay"></div>
                    <span class="status-badge <?= $statusClass ?>"><?= $row['status'] ?></span>
                    
                    <div class="card-actions-overlay">
                        <a href="edit_item.php?id=<?= $row['id'] ?>" class="btn-circle"><i class="fas fa-edit"></i></a>
                        <a href="delete_item.php?id=<?= $row['id'] ?>" class="btn-circle" onclick="return confirm('Delete this dish?');"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                
                <div class="card-content">
                    <div class="card-cat"><?= htmlspecialchars($row['category_name']) ?></div>
                    <h3 class="card-name"><?= htmlspecialchars($row['item_name']) ?></h3>
                    
                    <div class="card-bottom">
                        <span class="card-price"><?= number_format($row['price'], 0, ',', '.') ?> đ</span>
                    </div>
                </div>
            </div>

            <?php
            $delay += 0.04;
        }
    } else {
        echo "<div style='grid-column: 1/-1; text-align: center; padding: 60px;'>Menu is empty.</div>";
    }
    ?>
</div>

<?php include 'footer.php'; ?>