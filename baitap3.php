
<?php
session_start();

// Khởi tạo mảng sản phẩm
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

// Kiểm tra có đang sửa sản phẩm không
$editIndex = isset($_GET['edit']) ? (int)$_GET['edit'] : -1;
$isEditing = isset($_SESSION['products'][$editIndex]);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>
<body>

    <h1><?php echo $isEditing ? "Sửa sản phẩm" : "Thêm sản phẩm mới"; ?></h1>

    <form action="baitap3xl.php" method="post">

        <?php if ($isEditing) { ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="index" value="<?php echo $editIndex; ?>">
        <?php } else { ?>
            <input type="hidden" name="action" value="add">
        <?php } ?>

        <label>Tên sản phẩm:</label>

        <input type="text" name="productName"
            value="<?php echo $isEditing ? htmlspecialchars($_SESSION['products'][$editIndex]['name']) : ''; ?>"
            required>

        <br><br>

        <label>Giá sản phẩm:</label>

        <input type="number" name="productPrice"
            value="<?php echo $isEditing ? htmlspecialchars($_SESSION['products'][$editIndex]['price']) : ''; ?>"
            min="0" required>

        <br><br>

        <button type="submit">
            <?php echo $isEditing ? "Cập nhật sản phẩm" : "Thêm sản phẩm"; ?>
        </button>

        <?php if ($isEditing) { ?>
            <a href="baitap3.php">Hủy sửa</a>
        <?php } ?>

    </form>

    <h2>Danh sách sản phẩm</h2>

    <ul>
        <?php
        if (count($_SESSION['products']) > 0) {

            foreach ($_SESSION['products'] as $index => $product) {

                echo "<li>";
                echo htmlspecialchars($product['name']) . " - ";
                echo htmlspecialchars($product['price']) . " VNĐ ";

                echo "<a href='baitap3.php?edit=$index'>Sửa</a> ";

                echo "<form action='baitap3xl.php' method='post' style='display:inline;'>";
                echo "<input type='hidden' name='action' value='delete'>";
                echo "<input type='hidden' name='index' value='$index'>";
                echo "<button type='submit'>Xóa</button>";
                echo "</form>";

                echo "</li>";
            }

        } else {
            echo "<li>Chưa có sản phẩm nào.</li>";
        }
        ?>
    </ul>

</body>
</html>
