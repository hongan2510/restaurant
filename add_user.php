<?php
include 'db.php';

// --- XỬ LÝ DỮ LIỆU KHI BẤM NÚT LƯU ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password']; // Thực tế khi làm dự án thực, mật khẩu cần được mã hóa bằng hàm password_hash()
    $role = $_POST['role'];

    // Kiểm tra xem tên đăng nhập đã tồn tại chưa
    $check_sql = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check_sql->bind_param("s", $username);
    $check_sql->execute();
    $check_result = $check_sql->get_result();

    if ($check_result->num_rows > 0) {
        echo "<script>alert('Tên đăng nhập này đã tồn tại! Vui lòng chọn tên khác.');</script>";
    } else {
        // Nếu chưa tồn tại thì thêm vào CSDL
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $role);
        
        if ($stmt->execute()) {
            echo "<script>
                    alert('Đã tạo tài khoản thành công!');
                    window.location.href = 'users.php';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Có lỗi xảy ra: " . $conn->error . "');</script>";
        }
    }
}

// Nhúng Giao diện Header
$page_title = "Create New Account";
include 'header.php';
?>

<style>
    /* CSS RIÊNG CHO FORM THÊM USER (Đồng bộ với form thêm món) */
    .form-wrapper {
        background: var(--card-bg);
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        max-width: 500px;
        margin: 0 auto;
        animation: slideUp 0.4s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-group { margin-bottom: 25px; }
    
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
        margin-top: 10px;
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

    .back-link:hover { color: var(--sidebar-bg); }
</style>

<div class="form-wrapper">
    <div style="text-align: center; margin-bottom: 30px;">
        <i class="fas fa-user-circle" style="font-size: 4rem; color: var(--primary-accent);"></i>
    </div>

    <form action="add_user.php" method="POST">
        
        <div class="form-group">
            <label><i class="fas fa-user"></i> Tên đăng nhập (Username)</label>
            <input type="text" name="username" class="form-control" required placeholder="Ví dụ: nhanvien01" autocomplete="off">
        </div>

        <div class="form-group">
            <label><i class="fas fa-lock"></i> Mật khẩu (Password)</label>
            <input type="password" name="password" class="form-control" required placeholder="Nhập mật khẩu..." autocomplete="new-password">
        </div>

        <div class="form-group">
            <label><i class="fas fa-id-badge"></i> Phân quyền (Role)</label>
            <select name="role" class="form-control" required>
                <option value="Staff">Nhân Viên (Staff) - Có thể gọi món, thanh toán</option>
                <option value="Admin">Quản Trị Viên (Admin) - Toàn quyền quản lý</option>
            </select>
        </div>

        <button type="submit" class="btn-submit"><i class="fas fa-check-circle"></i> Tạo Tài Khoản</button>
        <a href="users.php" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại danh sách nhân sự</a>
    </form>
</div>

<?php include 'footer.php'; ?>