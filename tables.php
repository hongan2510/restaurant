<?php
include 'db.php';

// Thiết lập tiêu đề cho Header
$page_title = "Table Management";
include 'header.php';

// Lấy danh sách toàn bộ bàn ăn
$sql = "SELECT * FROM dining_tables";
$result = $conn->query($sql);
?>

<style>
    /* Nút thêm bàn (dùng chung style với trang menu) */
    .action-header { display: flex; justify-content: flex-end; margin-bottom: 25px; }
    .btn-add-premium {
        background-color: var(--primary-accent); color: white; padding: 12px 25px;
        text-decoration: none; border-radius: 30px; font-weight: 500; font-size: 0.9rem;
        transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(212, 163, 115, 0.2);
    }
    .btn-add-premium:hover { background-color: var(--primary-accent-hover); transform: translateY(-2px); }

    /* Lưới hiển thị Sơ đồ bàn */
    .table-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 25px;
    }

    /* Thẻ Bàn ăn */
    .table-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        border: 2px solid transparent;
        animation: cardFadeIn 0.4s ease forwards;
        opacity: 0;
    }

    @keyframes cardFadeIn { to { opacity: 1; transform: translateY(0); } }

    .table-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); }

    /* Icon bàn ăn */
    .table-icon { font-size: 3.5rem; margin-bottom: 15px; transition: transform 0.3s; }
    .table-card:hover .table-icon { transform: scale(1.1); }

    .table-name { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--secondary-color); margin: 0 0 10px 0; }
    
    .table-status { font-size: 0.8rem; font-weight: 600; padding: 6px 15px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 20px; }

    /* Nút hành động */
    .btn-action { display: block; padding: 10px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; }

    /* STYLE CHO BÀN TRỐNG (MÀU XANH) */
    .status-available { border-color: rgba(46, 213, 115, 0.2); }
    .status-available .table-icon { color: #2ed573; }
    .status-available .table-status { background-color: rgba(46, 213, 115, 0.1); color: #2ed573; }
    .btn-available { background-color: #2ed573; color: white; box-shadow: 0 4px 10px rgba(46, 213, 115, 0.2); }
    .btn-available:hover { background-color: #26b962; }

    /* STYLE CHO BÀN ĐANG PHỤC VỤ (MÀU ĐỎ) */
    .status-occupied { border-color: rgba(255, 71, 87, 0.2); }
    .status-occupied .table-icon { color: #ff4757; }
    .status-occupied .table-status { background-color: rgba(255, 71, 87, 0.1); color: #ff4757; }
    .btn-occupied { background-color: #fff; color: #ff4757; border: 2px solid #ff4757; }
    .btn-occupied:hover { background-color: #ff4757; color: white; }

</style>

<div class="action-header">
    <a href="#" class="btn-add-premium"><i class="fas fa-plus"></i> Thêm Bàn Mới</a>
</div>

<div class="table-grid">
    <?php
    if ($result->num_rows > 0) {
        $delay = 0;
        while($row = $result->fetch_assoc()) {
            // Kiểm tra trạng thái để gán class CSS và Nút bấm phù hợp
            $is_available = ($row['status'] == 'Available');
            
            $status_class = $is_available ? 'status-available' : 'status-occupied';
            $status_text = $is_available ? 'Bàn Trống' : 'Đang Phục Vụ';
            
            // Nút bấm: Nếu trống thì "Mở Bàn", nếu có khách thì "Xem Order"
            $btn_text = $is_available ? '<i class="fas fa-concierge-bell"></i> Mở Bàn' : '<i class="fas fa-receipt"></i> Xem Order';
            $btn_class = $is_available ? 'btn-available' : 'btn-occupied';
            $link = $is_available ? "order.php?table_id=" . $row['id'] : "checkout.php?table_id=" . $row['id'];

            ?>
            <div class="table-card <?= $status_class ?>" style="animation-delay: <?= $delay ?>s; transform: translateY(15px);">
                <div class="table-icon">
                    <i class="fas fa-chair"></i>
                </div>
                <h3 class="table-name"><?= $row['table_name'] ?></h3>
                <span class="table-status"><?= $status_text ?></span>
                
                <a href="<?= $link ?>" class="btn-action <?= $btn_class ?>"><?= $btn_text ?></a>
            </div>
            <?php
            $delay += 0.05;
        }
    } else {
        echo "<p style='grid-column: 1/-1; text-align: center; color: #777;'>Chưa có bàn nào được thiết lập.</p>";
    }
    ?>
</div>

<?php include 'footer.php'; ?>