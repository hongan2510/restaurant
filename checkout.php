<?php
include 'db.php';

// 1. KIỂM TRA BÀN
if (!isset($_GET['table_id'])) {
    header("Location: tables.php");
    exit();
}

$table_id = intval($_GET['table_id']);

// Lấy tên bàn
$table_sql = $conn->query("SELECT table_name FROM dining_tables WHERE id = $table_id");
if ($table_sql->num_rows == 0) die("Bàn không tồn tại!");
$table_name = $table_sql->fetch_assoc()['table_name'];

// 2. TÌM HÓA ĐƠN CHƯA THANH TOÁN CỦA BÀN NÀY
$order_sql = $conn->query("SELECT * FROM orders WHERE table_id = $table_id AND status = 'Unpaid'");

if ($order_sql->num_rows == 0) {
    echo "<script>
            alert('Bàn này trống hoặc không có hóa đơn nào cần thanh toán!');
            window.location.href = 'tables.php';
          </script>";
    exit();
}

$order = $order_sql->fetch_assoc();
$order_id = $order['id'];
$total_amount = $order['total_amount'];

// 3. XỬ LÝ KHI BẤM XÁC NHẬN THANH TOÁN (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_payment'])) {
    
    // --- BẮT ĐẦU LOGIC TỰ ĐỘNG TRỪ KHO ---
    // Lấy danh sách các món ăn khách đã gọi trong hóa đơn này
    $items_query = $conn->query("SELECT item_id, quantity FROM order_details WHERE order_id = $order_id");

    while($item = $items_query->fetch_assoc()) {
        $item_id = $item['item_id'];
        $sold_qty = $item['quantity'];

        // Tìm công thức (recipe) cho món này
        $recipe_query = $conn->query("SELECT ingredient_id, quantity_needed FROM recipes WHERE menu_item_id = $item_id");
        
        while($recipe = $recipe_query->fetch_assoc()) {
            $ing_id = $recipe['ingredient_id'];
            // Tổng lượng trừ = Lượng cần cho 1 món * Số lượng món khách gọi
            $total_deduct = $recipe['quantity_needed'] * $sold_qty;

            // Cập nhật bảng ingredients (trừ kho)
            $conn->query("UPDATE ingredients SET stock_quantity = stock_quantity - $total_deduct WHERE id = $ing_id");
        }
    }
    // --- KẾT THÚC LOGIC TRỪ KHO ---
    
    // Cập nhật trạng thái hóa đơn thành Đã thanh toán và lưu giờ ra
    $conn->query("UPDATE orders SET status = 'Paid', paid_at = NOW() WHERE id = $order_id");
    
    // Đổi trạng thái bàn về Trống (Available)
    $conn->query("UPDATE dining_tables SET status = 'Available' WHERE id = $table_id");

    echo "<script>
            alert('Thanh toán thành công! Kho hàng đã được cập nhật và bàn đã dọn dẹp.');
            window.location.href = 'tables.php';
          </script>";
    exit();
}

// 4. LẤY CHI TIẾT MÓN ĐỂ HIỂN THỊ HÓA ĐƠN
$bill_sql = $conn->query("SELECT od.quantity, od.price_at_purchase, m.item_name 
                          FROM order_details od 
                          JOIN menu_items m ON od.item_id = m.id 
                          WHERE od.order_id = $order_id");

// Thiết lập header
$page_title = "Checkout - " . $table_name;
include 'header.php';
?>

<style>
    /* CSS CHO TRANG HÓA ĐƠN TÍNH TIỀN (Giữ nguyên giao diện đẹp của bạn) */
    .checkout-container {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding-top: 20px;
    }

    .receipt-card {
        background: #fff;
        width: 100%;
        max-width: 500px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        padding: 40px;
        position: relative;
        background-image: radial-gradient(circle at 10px 0, transparent 10px, #fff 11px);
        background-size: 20px 20px;
        background-repeat: repeat-x;
        background-position: top;
        margin-top: 10px;
    }

    .receipt-header {
        text-align: center;
        border-bottom: 2px dashed #ddd;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .receipt-header h2 {
        font-family: 'Playfair Display', serif;
        color: var(--secondary-color);
        margin: 0 0 5px 0;
        font-size: 2rem;
    }

    .receipt-header p {
        color: #777;
        margin: 0;
        font-size: 0.9rem;
    }

    .receipt-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .receipt-table th {
        text-align: left;
        padding-bottom: 10px;
        border-bottom: 2px solid #eee;
        color: #555;
    }

    .receipt-table td {
        padding: 12px 0;
        border-bottom: 1px solid #f9f9f9;
        font-size: 0.95rem;
    }

    .text-right { text-align: right !important; }
    .text-center { text-align: center !important; }

    .receipt-total {
        border-top: 2px solid var(--secondary-color);
        padding-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.4rem;
        font-weight: bold;
        color: var(--price-color);
        margin-bottom: 30px;
    }

    .btn-confirm {
        background: #2ed573;
        color: white;
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(46, 213, 115, 0.3);
    }

    .btn-confirm:hover {
        background: #26b962;
        transform: translateY(-2px);
    }

    .btn-back {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #777;
        text-decoration: none;
        transition: 0.2s;
    }
    .btn-back:hover { color: var(--secondary-color); }
</style>

<div class="checkout-container">
    <div class="receipt-card">
        <div class="receipt-header">
            <h2>Receipt / Hóa Đơn</h2>
            <p><?= $table_name ?> | Bill ID: #<?= str_pad($order_id, 5, '0', STR_PAD_LEFT) ?></p>
            <p>Time: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
        </div>

        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Items</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($bill_sql->num_rows > 0) {
                    while($bill = $bill_sql->fetch_assoc()) {
                        $thanh_tien = $bill['quantity'] * $bill['price_at_purchase'];
                        echo "<tr>";
                        echo "<td><strong>" . $bill['item_name'] . "</strong><br><small style='color:#888'>" . number_format($bill['price_at_purchase'], 0, ',', '.') . " đ</small></td>";
                        echo "<td class='text-center'>x" . $bill['quantity'] . "</td>";
                        echo "<td class='text-right'>" . number_format($thanh_tien, 0, ',', '.') . " đ</td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>

        <div class="receipt-total">
            <span>TOTAL:</span>
            <span><?= number_format($total_amount, 0, ',', '.') ?> đ</span>
        </div>

        <form method="POST" action="checkout.php?table_id=<?= $table_id ?>">
            <button type="submit" name="confirm_payment" class="btn-confirm">
                <i class="fas fa-check-circle"></i> Confirm Payment
            </button>
        </form>

        <a href="order.php?table_id=<?= $table_id ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Order
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>