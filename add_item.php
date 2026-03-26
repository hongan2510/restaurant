<?php
include 'db.php';

// --- XỬ LÝ DỮ LIỆU KHI BẤM NÚT LƯU ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = $_POST['item_name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $image_url = 'uploads/default.jpg'; 

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file; 
        }
    }

    $stmt = $conn->prepare("INSERT INTO menu_items (category_id, item_name, price, image_url, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiss", $category_id, $item_name, $price, $image_url, $status);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Món ăn đã được thêm thành công vào thực đơn!');
                window.location.href = 'menu.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Có lỗi xảy ra: " . $conn->error . "');</script>";
    }
}

// --- LẤY DANH SÁCH DANH MỤC ---
$cat_sql = "SELECT * FROM categories";
$cat_result = $conn->query($cat_sql);

// --- NHÚNG GIAO DIỆN HEADER ---
$page_title = "Add New Dish";
include 'header.php';
?>

<style>
    /* CSS RIÊNG CHO FORM THÊM MÓN */
    .form-wrapper {
        background: var(--card-bg);
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        max-width: 650px;
        margin: 0 auto;
        animation: slideUp 0.4s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--sidebar-bg);
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s;
        box-sizing: border-box;
        background-color: #fafafa;
    }

    .form-control:focus {
        border-color: var(--primary-accent);
        outline: none;
        box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.2);
        background-color: #fff;
    }

    /* Tùy biến input file cho đẹp hơn */
    input[type="file"] {
        padding: 10px;
        background-color: #fff;
        cursor: pointer;
    }

    .btn-submit {
        background-color: var(--primary-accent);
        color: white;
        border: none;
        padding: 15px;
        width: 100%;
        border-radius: 8px;
        font-size: 1.05rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 15px;
        box-shadow: 0 4px 10px rgba(212, 163, 115, 0.3);
    }

    .btn-submit:hover {
        background-color: var(--primary-accent-hover);
        transform: translateY(-2px);
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.2s;
    }

    .back-link:hover {
        color: var(--sidebar-bg);
    }
</style>

<div class="form-wrapper">
    <form action="add_item.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label><i class="fas fa-signature"></i> Tên món ăn / Thức uống</label>
            <input type="text" name="item_name" class="form-control" required placeholder="Ví dụ: Bò Bít Tết Sốt Tiêu Xanh...">
        </div>

        <div class="form-group">
            <label><i class="fas fa-list"></i> Danh mục</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Chọn danh mục --</option>
                <?php
                if ($cat_result->num_rows > 0) {
                    while($row = $cat_result->fetch_assoc()) {
                        echo "<option value='" . $row['id'] . "'>" . $row['category_name'] . "</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fas fa-tag"></i> Giá bán (VNĐ)</label>
            <input type="number" name="price" class="form-control" required placeholder="Ví dụ: 150000">
        </div>

        <div class="form-group">
            <label><i class="fas fa-info-circle"></i> Trạng thái</label>
            <select name="status" class="form-control">
                <option value="Available">Còn hàng (Available)</option>
                <option value="Out of stock">Hết hàng (Out of stock)</option>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fas fa-image"></i> Hình ảnh minh họa</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Lưu Vào Thực Đơn</button>
        <a href="menu.php" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại danh sách</a>
    </form>
</div>

<?php
// --- NHÚNG GIAO DIỆN FOOTER ---
include 'footer.php';
?>