<?php
include 'db.php';

// Thiết lập tiêu đề trang
$page_title = "Staff & User Management";
include 'header.php';

// Câu lệnh SQL lấy danh sách người dùng
$sql = "SELECT id, username, role FROM users";
$result = $conn->query($sql);
?>

<style>
    .action-header {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 25px;
    }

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

    /* Vùng chứa bảng nhân viên */
    .users-container {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        animation: slideUp 0.5s ease-out forwards;
        opacity: 0;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .custom-table th {
        text-align: left;
        padding: 15px;
        background-color: #f8f9fa;
        color: var(--text-muted);
        font-weight: 600;
        border-bottom: 2px solid #eaeaea;
    }

    .custom-table td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
        color: var(--text-dark);
        vertical-align: middle;
    }

    .custom-table tr:hover {
        background-color: #fafafa;
    }

    /* Style cho cột Username có kèm icon */
    .user-name-cell {
        display: flex;
        align-items: center;
        gap: 15px;
        font-weight: 500;
        font-size: 1.05rem;
        color: var(--secondary-color);
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    /* Nhãn Chức vụ (Role Badges) */
    .badge-role {
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .role-admin { background-color: rgba(231, 76, 60, 0.1); color: #e74c3c; }
    .role-staff { background-color: rgba(52, 152, 219, 0.1); color: #3498db; }

    /* Nút thao tác (Sửa/Xóa) */
    .action-links a {
        color: #94a3b8;
        font-size: 1.1rem;
        margin-right: 15px;
        transition: 0.2s;
    }
    .action-links a.edit-btn:hover { color: #f59e0b; }
    .action-links a.del-btn:hover { color: #ef4444; }

</style>

<div class="action-header">
    <a href="add_user.php" class="btn-add-premium"><i class="fas fa-user-plus"></i> Thêm Tài Khoản</a>
</div>

<div class="users-container">
    <table class="custom-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên Đăng Nhập</th>
                <th>Phân Quyền (Role)</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // Cài đặt class và icon dựa theo role
                    $role_class = ($row['role'] == 'Admin') ? 'role-admin' : 'role-staff';
                    $role_icon = ($row['role'] == 'Admin') ? 'fa-user-tie' : 'fa-user';
                    ?>
                    <tr>
                        <td style="color: var(--text-muted);">#<?= $row['id'] ?></td>
                        <td>
                            <div class="user-name-cell">
                                <div class="user-avatar">
                                    <i class="fas <?= $role_icon ?>"></i>
                                </div>
                                <?= $row['username'] ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge-role <?= $role_class ?>"><?= $row['role'] ?></span>
                        </td>
                        <td class="action-links">
                            <a href="edit_user.php?id=<?= $row['id'] ?>" class="edit-btn" title="Chỉnh sửa"><i class="fas fa-edit"></i></a>
                            
                            <?php if ($row['username'] != 'admin'): ?>
                                <a href="delete_user.php?id=<?= $row['id'] ?>" class="del-btn" title="Xóa tài khoản" onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này không? Hành động này không thể hoàn tác!');"><i class="fas fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='4' style='text-align: center; color: #999; padding: 20px;'>Chưa có dữ liệu người dùng.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>