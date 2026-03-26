<?php
include 'db.php';

// 1. KIỂM TRA ID BÀN TRUYỀN VÀO
if (!isset($_GET['table_id'])) {
    die("<script>alert('Vui lòng chọn một bàn để gọi món!'); window.location.href='tables.php';</script>");
}

$table_id = intval($_GET['table_id']);

// Lấy tên bàn để hiển thị
$table_sql = $conn->query("SELECT table_name FROM dining_tables WHERE id = $table_id");
if ($table_sql->num_rows == 0) die("Bàn không tồn tại!");
$table_name = $table_sql->fetch_assoc()['table_name'];

// 2. KHỞI TẠO HOẶC LẤY HÓA ĐƠN HIỆN TẠI
// Kiểm tra xem bàn này đã có hóa đơn nào chưa thanh toán không
$order_check = $conn->query("SELECT id FROM orders WHERE table_id = $table_id AND status = 'Unpaid'");

if ($order_check->num_rows > 0) {
    // Nếu đang ăn dở, lấy ID hóa đơn cũ
    $order_id = $order_check->fetch_assoc()['id'];
} else {
    // Nếu là khách mới vào, tạo hóa đơn mới
    $conn->query("INSERT INTO orders (table_id) VALUES ($table_id)");
    $order_id = $conn->insert_id;
    // Đổi trạng thái bàn thành Đang phục vụ
    $conn->query("UPDATE dining_tables SET status = 'Occupied' WHERE id = $table_id");
}

// 3. XỬ LÝ KHI BẤM THÊM MÓN VÀO BÀN (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $item_id = intval($_POST['item_id']);
    
    // Lấy giá hiện tại của món ăn
    $item_info = $conn->query("SELECT price FROM menu_items WHERE id = $item_id")->fetch_assoc();
    $price = $item_info['price'];

    // Kiểm tra xem món này đã có trong bill chưa
    $detail_check = $conn->query("SELECT id, quantity FROM order_details WHERE order_id = $order_id AND item_id = $item_id");
    
    if ($detail_check->num_rows > 0) {
        // Có rồi thì cộng thêm 1 vào số lượng
        $conn->query("UPDATE order_details SET quantity = quantity + 1 WHERE order_id = $order_id AND item_id = $item_id");
    } else {
        // Chưa có thì thêm dòng mới
        $conn->query("INSERT INTO order_details (order_id, item_id, quantity, price_at_purchase) VALUES ($order_id, $item_id, 1, $price)");
    }

    // Cộng tiền vào tổng hóa đơn
    $conn->query("UPDATE orders SET total_amount = total_amount + $price WHERE id = $order_id");
    
    // Tải lại trang để tránh lỗi gửi lại form khi F5
    header("Location: order.php?table_id=$table_id");
    exit();
}

// Thiết lập header
$page_title = "Order - " . $table_name;
include 'header.php';

// Lấy danh sách thực đơn (Chỉ lấy món Còn hàng)
$menu_sql = $conn->query("SELECT * FROM menu_items WHERE status = 'Available'");

// Lấy chi tiết các món đã gọi trong hóa đơn này
$bill_sql = $conn->query("SELECT od.quantity, od.price_at_purchase, m.item_name 
                          FROM order_details od 
                          JOIN menu_items m ON od.item_id = m.id 
                          WHERE od.order_id = $order_id");

// Lấy tổng tiền hiện tại
$total_amount = $conn->query("SELECT total_amount FROM orders WHERE id = $order_id")->fetch_assoc()['total_amount'];
?>

<style>
    /* CSS CHO MÀN HÌNH POS GỌI MÓN */
    .pos-container {
        display: flex;
        gap: 25px;
        height: calc(100vh - 120px);
    }

    /* CỘT TRÁI: DANH SÁCH MÓN ĂN */
    .pos-menu-section {
        flex: 7; /* Chiếm 7 phần */
        background: var(--card-bg);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        overflow-y: auto;
    }

    .pos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
    }

    .pos-item-card {
        border: 1px solid #eee;
        border-radius: 12px;
        overflow: hidden;
        text-align: center;
        transition: transform 0.2s;
        background: #fff;
    }

    .pos-item-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        border-color: var(--primary-accent);
    }

    .pos-item-img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .pos-item-info { padding: 10px; }
    .pos-item-name { font-size: 0.95rem; font-weight: 600; margin: 0 0 5px 0; color: var(--secondary-color); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;}
    .pos-item-price { color: var(--price-color); font-weight: 600; font-size: 0.9rem; margin-bottom: 10px; }

    .btn-add-item {
        width: 100%;
        background: var(--primary-accent);
        color: white;
        border: none;
        padding: 8px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        transition: 0.3s;
    }
    .btn-add-item:hover { background: var(--primary-accent-hover); }

    /* CỘT PHẢI: HÓA ĐƠN (BILL) */
    .pos-bill-section {
        flex: 3; /* Chiếm 3 phần */
        background: var(--card-bg);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        display: flex;
        flex-direction: column;
        border-top: 5px solid var(--secondary-color);
    }

    .bill-header {
        text-align: center;
        border-bottom: 2px dashed #ddd;
        padding-bottom: 15px;
        margin-bottom: 15px;
    }

    .bill-header h3 { margin: 0; font-family: 'Playfair Display', serif; color: var(--secondary-color); font-size: 1.5rem;}
    .bill-header p { margin: 5px 0 0 0; color: #777; font-size: 0.85rem; }

    .bill-items {
        flex-grow: 1;
        overflow-y: auto;
    }

    .bill-item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #f9f9f9;
        font-size: 0.9rem;
    }

    .bill-item-name { flex: 2; font-weight: 500; }
    .bill-item-qty { flex: 1; text-align: center; color: #555; }
    .bill-item-total { flex: 1; text-align: right; font-weight: 600; }

    .bill-footer {
        border-top: 2px dashed #ddd;
        padding-top: 15px;
        margin-top: 15px;
    }

    .bill-total-row {
        display: flex;
        justify-content: space-between;
        font-size: 1.2rem;
        font-weight: bold;
        color: var(--price-color);
        margin-bottom: 20px;
    }

    .btn-checkout {
        display: block;
        text-align: center;
        background: #2ed573;
        color: white;
        text-decoration: none;
        padding: 15px;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(46, 213, 115, 0.3);
        transition: 0.3s;
    }
    .btn-checkout:hover { background: #26b962; transform: translateY(-2px); }

</style>

<div class="pos-container">
    
    <div class="pos-menu-section">
        <h3 style="margin-top: 0; color: var(--secondary-color);"><i class="fas fa-utensils"></i> Chọn món ăn</h3>
        <div class="pos-grid">
            <?php
            if ($menu_sql->num_rows > 0) {
                while($item = $menu_sql->fetch_assoc()) {
                    ?>
                    <div class="pos-item-card">
                        <img src="<?= $item['image_url'] ?>" class="pos-item-img" alt="Ảnh">
                        <div class="pos-item-info">
                            <h4 class="pos-item-name" title="<?= $item['item_name'] ?>"><?= $item['item_name'] ?></h4>
                            <div class="pos-item-price"><?= number_format($item['price'], 0, ',', '.') ?> đ</div>
                            
                            <form method="POST" action="order.php?table_id=<?= $table_id ?>">
                                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                <button type="submit" name="add_item" class="btn-add-item"><i class="fas fa-plus"></i> Thêm</button>
                            </form>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p>Thực đơn trống hoặc đã hết hàng.</p>";
            }
            ?>
        </div>
    </div>

    <div class="pos-bill-section">
        <div class="bill-header">
            <h3><?= $table_name ?></h3>
            <p>Mã Hóa Đơn: #<?= str_pad($order_id, 5, '0', STR_PAD_LEFT) ?></p>
        </div>

        <div class="bill-items">
            <?php
            if ($bill_sql->num_rows > 0) {
                while($bill = $bill_sql->fetch_assoc()) {
                    $thanh_tien = $bill['quantity'] * $bill['price_at_purchase'];
                    ?>
                    <div class="bill-item-row">
                        <div class="bill-item-name"><?= $bill['item_name'] ?></div>
                        <div class="bill-item-qty">x<?= $bill['quantity'] ?></div>
                        <div class="bill-item-total"><?= number_format($thanh_tien, 0, ',', '.') ?> đ</div>
                    </div>
                    <?php
                }
            } else {
                echo "<div style='text-align:center; color:#999; margin-top: 50px;'><i class='fas fa-receipt' style='font-size:3rem; opacity:0.3; margin-bottom:10px;'></i><br>Chưa có món nào được gọi</div>";
            }
            ?>
        </div>

        <div class="bill-footer">
            <div class="bill-total-row">
                <span>Tổng cộng:</span>
                <span><?= number_format($total_amount, 0, ',', '.') ?> đ</span>
            </div>
            <a href="checkout.php?table_id=<?= $table_id ?>" class="btn-checkout"><i class="fas fa-money-bill-wave"></i> Thanh Toán Ngay</a>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>