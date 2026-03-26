<?php
// BẮT ĐẦU SESSION ĐỂ LƯU TRẠNG THÁI ĐĂNG NHẬP
session_start();
include 'db.php';

// Nếu đã đăng nhập rồi thì tự động đẩy thẳng vào trang chủ, không bắt đăng nhập lại
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error_msg = "";

// XỬ LÝ KHI BẤM NÚT ĐĂNG NHẬP
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Tìm tài khoản trong database
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // So sánh mật khẩu (Đang dùng text thường cho đồ án cơ bản)
        if ($password === $user['password']) {
            // Đăng nhập thành công -> Lưu thông tin vào Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            // Chuyển hướng vào trang quản trị
            header("Location: index.php");
            exit();
        } else {
            $error_msg = "Mật khẩu không chính xác!";
        }
    } else {
        $error_msg = "Tài khoản không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - La Table Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Nền sang trọng cho trang đăng nhập */
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        }

        .login-container {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo-area {
            margin-bottom: 30px;
        }

        .logo-area i {
            font-size: 3.5rem;
            color: #d4a373;
            margin-bottom: 10px;
        }

        .logo-area h1 {
            font-family: 'Playfair Display', serif;
            color: #2c3e50;
            margin: 0;
            font-size: 2rem;
        }

        .logo-area p {
            color: #7f8c8d;
            margin: 5px 0 0 0;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        .form-group i {
            position: absolute;
            top: 15px;
            left: 15px;
            color: #95a5a6;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s;
            box-sizing: border-box;
            background-color: #f9f9f9;
        }

        .form-control:focus {
            border-color: #d4a373;
            outline: none;
            box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.2);
            background-color: #fff;
        }

        .btn-login {
            background-color: #d4a373;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(212, 163, 115, 0.3);
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: #b98a5c;
            transform: translateY(-2px);
        }

        .error-message {
            color: #e74c3c;
            background: rgba(231, 76, 60, 0.1);
            padding: 10px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: <?= ($error_msg != "") ? "block" : "none" ?>;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo-area">
        <i class="fas fa-crown"></i>
        <h1>La Table</h1>
        <p>Hệ Thống Quản Trị Nhà Hàng</p>
    </div>

    <div class="error-message">
        <i class="fas fa-exclamation-circle"></i> <?= $error_msg ?>
    </div>

    <form action="login.php" method="POST">
        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" class="form-control" required placeholder="Tên đăng nhập" autocomplete="off">
        </div>

        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" class="form-control" required placeholder="Mật khẩu">
        </div>

        <button type="submit" class="btn-login">Đăng Nhập Khám Phá</button>
    </form>
</div>

</body>
</html>