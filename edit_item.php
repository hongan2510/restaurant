<?php
include 'db.php';

// --- 1. XỬ LÝ KHI BẤM NÚT CẬP NHẬT (POST) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $item_name = $_POST['item_name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    
    // Lấy đường dẫn ảnh cũ từ form ẩn
    $image_url = $_POST['old_image']; 

    // Nếu có chọn ảnh mới thì xử lý upload và ghi đè đường dẫn
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file; 
        }
    }

    // Cập nhật vào CSDL
    $stmt = $conn->prepare("UPDATE menu_items SET category_id=?, item_name=?, price=?, image_url=?, status=? WHERE id=?");
    $stmt->bind_param("isissi", $category_id, $item_name, $price, $image_url, $status, $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Cập nhật món ăn thành công!');
                window.location.href = 'menu.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Lỗi: " . $conn->error . "');</script>";
    }
}

// --- 2. LẤY DỮ LIỆU CŨ ĐỂ HIỂN THỊ VÀO FORM (GET) ---
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        die("Không tìm thấy món ăn!");
    }
    $item = $result->fetch_assoc();
} else {
    header("Location: menu.php");
    exit();
}

$cat_sql = "SELECT * FROM categories";
$cat_result = $conn->query($cat_sql);

// Nhúng Giao diện
$page_title = "Edit Dish";
include 'header.php';
?>

<style>
    /* Dùng chung style chuẩn Premium của trang add_item.php */
    .form-wrapper { background: var(--card-bg); padding: 40px; border-radius: 16px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); max-width: 650px; margin: 0 auto; animation: slideUp 0.4s ease-out; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .form-group { margin-bottom: 25px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 500; color: var(--sidebar-bg); }
    .form-control { width: 100%; padding: 12px 15px; border: 1px solid #e1e1e1; border-radius: 8px; font-family: 'Poppins', sans-serif; transition: all 0.3s; box-sizing: border-box; background-color: #fafafa; }
    .form-control:focus { border-color: var(--primary-accent); outline: none; box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.2); background-color: #fff; }
    .btn-submit { background-color: #28a745; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 1.05rem; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-top: 15px; }
    .btn-submit:hover { background-color: #218838; transform: translateY(-2px); }
    .back-link { display: block; text-align: center; margin-top: 20px; color: var(--text-muted); text-decoration: none; }
    .back-link:hover { color: var(--sidebar-bg); }
    .current-img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-top: 10px; border: 2px solid #ddd; }
</style>

<div class="form-wrapper">
    <form action="edit_item.php" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="id" value="<?= $item['id'] ?>">
        <input type="hidden" name="old_image" value="<?= $item['image_url'] ?>">

        <div class="form-group">
            <label><i class="fas fa-signature"></i> Tên món ăn</label>
            <input type="text" name="item_name" class="form-control" required value="<?= htmlspecialchars($item['item_name']) ?>">
        </div>

        <div class="form-group">
            <label><i class="fas fa-list"></i> Danh mục</label>
            <select name="category_id" class="form-control" required>
                <?php
                if ($cat_result->num_rows > 0) {
                    while($row = $cat_result->fetch_assoc()) {
                        // Kiểm tra nếu id danh mục khớp với món đang sửa thì thêm chữ 'selected'
                        $selected = ($row['id'] == $item['category_id']) ? "selected" : "";
                        echo "<option value='" . $row['id'] . "' $selected>" . $row['category_name'] . "</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fas fa-tag"></i> Giá bán (VNĐ)</label>
            <input type="number" name="price" class="form-control" required value="<?= $item['price'] ?>">
        </div>

        <div class="form-group">
            <label><i class="fas fa-info-circle"></i> Trạng thái</label>
            <select name="status" class="form-control">
                <option value="Available" <?= ($item['status'] == 'Available') ? "selected" : "" ?>>Còn hàng</option>
                <option value="Out of stock" <?= ($item['status'] == 'Out of stock') ? "selected" : "" ?>>Hết hàng</option>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fas fa-image"></i> Đổi hình ảnh mới (Bỏ trống nếu giữ nguyên)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <div style="margin-top: 10px; font-size: 0.85rem; color: #777;">Ảnh hiện tại:</div>
            <img src="<?= $item['image_url'] ?>" class="current-img" alt="Current Image">
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Cập Nhật Món Ăn</button>
        <a href="menu.php" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại danh sách</a>
    </form>
</div>

<?php include 'footer.php'; ?>