<?php
include 'db.php';
$page_title = "Inventory Management";
include 'header.php';

// Handle Restock (Update stock)
if(isset($_POST['restock'])) {
    $id = intval($_POST['ing_id']);
    $add_qty = floatval($_POST['add_qty']);
    $conn->query("UPDATE ingredients SET stock_quantity = stock_quantity + $add_qty WHERE id = $id");
    echo "<script>alert('Stock updated successfully!'); window.location.href='inventory.php';</script>";
}

// Thống kê nhanh cho phần header của kho
$total_items = $conn->query("SELECT COUNT(*) as count FROM ingredients")->fetch_assoc()['count'];
$low_stock_items = $conn->query("SELECT COUNT(*) as count FROM ingredients WHERE stock_quantity <= min_stock")->fetch_assoc()['count'];

$sql = "SELECT * FROM ingredients ORDER BY stock_quantity ASC";
$result = $conn->query($sql);
?>

<style>
    /* Tổng quan các thẻ thống kê kho */
    .inventory-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-box {
        background: white;
        padding: 20px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .stat-box i {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 1.2rem;
        color: white;
    }

    /* Bảng dữ liệu chính */
    .inventory-wrapper {
        background: white;
        padding: 0; /* Để bảng tràn viền card */
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .table-header {
        padding: 25px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-header h3 {
        margin: 0;
        font-family: 'Playfair Display', serif;
        color: var(--sidebar-bg);
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        background: #f8f9fa;
        padding: 15px 25px;
        text-align: left;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #7f8c8d;
    }

    .custom-table td {
        padding: 18px 25px;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }

    .custom-table tr:last-child td { border-bottom: none; }

    .custom-table tr:hover { background-color: #fafafa; }

    /* Trạng thái */
    .low-stock-row { background-color: rgba(231, 76, 60, 0.02); }
    
    .status-badge {
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-danger { background: rgba(231, 76, 60, 0.1); color: #e74c3c; }
    .badge-success { background: rgba(46, 213, 115, 0.1); color: #2ed573; }

    /* Input & Button */
    .restock-form {
        display: flex;
        gap: 8px;
        background: #f8f9fa;
        padding: 5px;
        border-radius: 10px;
        width: fit-content;
    }

    .input-qty {
        width: 70px;
        border: none;
        background: transparent;
        padding: 5px 10px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        outline: none;
    }

    .btn-restock {
        background: var(--primary-accent);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-restock:hover {
        background: var(--primary-accent-hover);
        transform: scale(1.05);
    }

    .ingredient-name {
        font-weight: 600;
        color: var(--sidebar-bg);
        display: block;
    }

    .unit-text {
        font-size: 0.8rem;
        color: #95a5a6;
    }
</style>

<div class="inventory-stats">
    <div class="stat-box">
        <i class="fas fa-boxes bg-1" style="background: #3498db;"></i>
        <div>
            <small style="color:#888;">Total Items</small>
            <h3 style="margin:0;"><?= $total_items ?></h3>
        </div>
    </div>
    <div class="stat-box">
        <i class="fas fa-exclamation-triangle" style="background: #e74c3c;"></i>
        <div>
            <small style="color:#888;">Low Stock Alert</small>
            <h3 style="margin:0; color: #e74c3c;"><?= $low_stock_items ?></h3>
        </div>
    </div>
</div>

<div class="inventory-wrapper">
    <div class="table-header">
        <h3>Stock Level List</h3>
        <button class="btn-add-premium" onclick="location.reload();"><i class="fas fa-sync"></i> Refresh</button>
    </div>

    <table class="custom-table">
        <thead>
            <tr>
                <th>Ingredient</th>
                <th>Status</th>
                <th>Quantity Left</th>
                <th>Quick Restock</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): 
                $is_low = ($row['stock_quantity'] <= $row['min_stock']);
            ?>
            <tr class="<?= $is_low ? 'low-stock-row' : '' ?>">
                <td>
                    <span class="ingredient-name"><?= htmlspecialchars($row['ingredient_name']) ?></span>
                    <span class="unit-text">Unit: <?= $row['unit'] ?></span>
                </td>
                <td>
                    <?php if($is_low): ?>
                        <span class="status-badge badge-danger"><i class="fas fa-arrow-down"></i> Low Stock</span>
                    <?php else: ?>
                        <span class="status-badge badge-success"><i class="fas fa-check"></i> In Stock</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div style="font-size: 1.1rem; font-weight: 600; color: <?= $is_low ? '#e74c3c' : '#2c3e50' ?>;">
                        <?= number_format($row['stock_quantity'], 1) ?> 
                        <span style="font-size: 0.8rem; font-weight: 400; color: #7f8c8d;"><?= $row['unit'] ?></span>
                    </div>
                </td>
                <td>
                    <form method="POST" class="restock-form">
                        <input type="hidden" name="ing_id" value="<?= $row['id'] ?>">
                        <input type="number" name="add_qty" class="input-qty" placeholder="Qty" required step="0.1">
                        <button type="submit" name="restock" class="btn-restock">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>