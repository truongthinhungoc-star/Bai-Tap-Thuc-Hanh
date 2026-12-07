
<?php
session_start();

// Khởi tạo mảng sản phẩm nếu chưa có
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// Lấy hành động từ form
$action = $_POST['action'] ?? '';

if ($action == "add") {

    // Lấy thông tin sản phẩm
    $productName = $_POST['productName'];
    $productPrice = $_POST['productPrice'];

    // Thêm sản phẩm mới
    array_push($_SESSION['products'], [
        'name' => $productName,
        'price' => $productPrice
    ]);

}
elseif ($action == "edit") {

    // Lấy vị trí sản phẩm cần sửa
    $index = (int)$_POST['index'];

    if (isset($_SESSION['products'][$index])) {

        // Cập nhật thông tin sản phẩm
        $_SESSION['products'][$index]['name'] = $_POST['productName'];
        $_SESSION['products'][$index]['price'] = $_POST['productPrice'];
    }

}
elseif ($action == "delete") {

    // Lấy vị trí sản phẩm cần xóa
    $index = (int)$_POST['index'];

    if (isset($_SESSION['products'][$index])) {

        // Xóa sản phẩm
        unset($_SESSION['products'][$index]);

        // Sắp xếp lại vị trí mảng
        $_SESSION['products'] = array_values($_SESSION['products']);
    }

}

// Quay lại trang chính
header('Location: baitap3.php');
exit;
?>
