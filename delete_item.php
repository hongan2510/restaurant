<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Xóa trong CSDL
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Đã xóa món ăn thành công!');
                window.location.href = 'menu.php';
              </script>";
    } else {
        echo "<script>
                alert('Lỗi khi xóa: " . $conn->error . "');
                window.location.href = 'menu.php';
              </script>";
    }
} else {
    header("Location: menu.php");
}
?>