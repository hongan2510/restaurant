<?php
// 1. KHỞI TẠO SESSION & BẢO MẬT
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra nếu chưa đăng nhập thì đẩy ra trang login
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user_id']) && $current_page != 'login.php') {
    header("Location: login.php");
    exit();
}

// 2. TỰ ĐỘNG XỬ LÝ HIỂN THỊ
$display_name = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'La Table - Premium Admin'; ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-bg: #2c3e50;
            --sidebar-text: #ecf0f1;
            --primary-accent: #d4a373;
            --primary-accent-hover: #b98a5c;
            --body-bg: #f4f7f6;
            --card-bg: #ffffff;
            --text-dark: #333;
            --text-muted: #7f8c8d;
            --price-color: #e74c3c;
            
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0; padding: 0;
            background-color: var(--body-bg);
            color: var(--text-dark);
            overflow-x: hidden;
            display: flex;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            position: fixed;
            top: 0; left: 0;
            display: flex; flex-direction: column;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex; align-items: center; justify-content: center;
            background-color: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-header h2 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-accent);
            margin: 0; font-size: 1.5rem;
            letter-spacing: 1px;
        }

        .sidebar-menu { list-style: none; padding: 20px 0; margin: 0; flex-grow: 1; }

        .sidebar-menu li a {
            display: flex; align-items: center;
            padding: 15px 25px;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all 0.3s;
            opacity: 0.8;
            border-left: 4px solid transparent;
        }

        .sidebar-menu li a i { margin-right: 15px; width: 20px; text-align: center; font-size: 1.1rem; }

        .sidebar-menu li a:hover,
        .sidebar-menu li.active a {
            background-color: rgba(255,255,255,0.05);
            opacity: 1;
            color: var(--primary-accent);
            border-left-color: var(--primary-accent);
        }

        .sidebar-footer { padding: 15px; border-top: 1px solid rgba(255,255,255,0.05); font-size: 0.8rem; text-align: center; color: var(--text-muted); }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        .top-header {
            height: var(--header-height);
            background-color: var(--card-bg);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
            position: sticky; top: 0; z-index: 999;
        }

        .user-profile { display: flex; align-items: center; gap: 15px; }
        .user-info { display: flex; align-items: center; gap: 10px; font-weight: 500; }

        .logout-link {
            color: #e74c3c;
            text-decoration: none;
            font-size: 1.2rem;
            transition: transform 0.2s;
            display: flex; align-items: center;
        }
        .logout-link:hover { transform: scale(1.1); }

        .content-body { padding: 30px; flex-grow: 1; animation: fadeInBody 0.4s ease-out; }
        @keyframes fadeInBody { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-crown" style="font-size: 1.2rem; margin-right: 8px;"></i>La Table</h2>
    </div>
    <ul class="sidebar-menu">
        <li class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <a href="index.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        </li>
        
        <li class="<?= in_array($current_page, ['menu.php', 'add_item.php', 'edit_item.php']) ? 'active' : '' ?>">
            <a href="menu.php"><i class="fas fa-utensils"></i> Menu Management</a>
        </li>
        
        <li class="<?= in_array($current_page, ['tables.php', 'order.php', 'checkout.php']) ? 'active' : '' ?>">
            <a href="tables.php"><i class="fas fa-chair"></i> Table Map</a>
        </li>

        <li class="<?= ($current_page == 'inventory.php') ? 'active' : '' ?>">
            <a href="inventory.php"><i class="fas fa-boxes-stacked"></i> Inventory</a>
        </li>
        
        <li class="<?= in_array($current_page, ['users.php', 'add_user.php', 'edit_user.php']) ? 'active' : '' ?>">
            <a href="users.php"><i class="fas fa-users"></i> Staff / Users</a>
        </li>
        
        <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
    </ul>
    <div class="sidebar-footer">
        &copy; <?= date('Y') ?> La Table Admin
    </div>
</div>

<div class="main-content">
    <div class="top-header">
        <div class="page-title">
            <h1 style="margin:0; font-size:1.3rem;"><?= isset($page_title) ? $page_title : 'Admin Panel'; ?></h1>
        </div>
        
        <div class="user-profile">
            <div class="user-info">
                <i class="fas fa-user-circle" style="font-size: 1.8rem; color: var(--primary-accent);"></i> 
                <span><?= htmlspecialchars($display_name) ?></span>
            </div>
            
            <a href="logout.php" class="logout-link" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
    <div class="content-body">