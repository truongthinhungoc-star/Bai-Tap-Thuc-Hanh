
<?php
session_start();

include("baitapxl.php");
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sản phẩm bán chạy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-3 p-3">

    <!-- HIỂN THỊ SẢN PHẨM -->
    <h6 class="text-start mb-4">
        Sản phẩm bán chạy
    </h6>

    <div class="row justify-content-center g-3">

        <?php foreach ($products as $product) { ?>

            <div class="col-6 col-md-3">

                <div class="border rounded-2 p-1 text-center h-100">

                    <img src="<?php echo $product['image']; ?>"
                         class="img-fluid w-100"
                         alt="Áo dài">

                    <p class="small mb-1 mt-1">
                        <?php echo $product['name']; ?>
                    </p>

                    <p class="small mb-1">
                        <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
                    </p>

                    <button class="btn btn-outline-warning btn-sm">
                        🛒
                    </button>

                </div>

            </div>

        <?php } ?>

    </div>

    <hr class="my-5">

    <!-- FORM THÊM VÀ SỬA -->
    <h4 class="mb-3">QUẢN LÝ SẢN PHẨM</h4>

    <form method="post" action="baitap.php">

        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>

            <input type="text" name="name"
                   class="form-control"
                   value="<?php echo $editProduct['name'] ?? ''; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Giá sản phẩm</label>

            <input type="number" name="price"
                   class="form-control"
                   value="<?php echo $editProduct['price'] ?? ''; ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Hình ảnh</label>

            <input type="text" name="image"
                   class="form-control"
                   value="<?php echo $editProduct['image'] ?? ''; ?>"
                   required>
        </div>

        <?php if ($editProduct != null) { ?>

            <input type="hidden" name="editIndex"
                   value="<?php echo $_GET['edit']; ?>">

            <button type="submit" name="btnEdit"
                    class="btn btn-warning">
                Cập nhật
            </button>

            <a href="baitap.php" class="btn btn-secondary">
                Hủy
            </a>

        <?php } else { ?>

            <button type="submit" name="btnAdd"
                    class="btn btn-primary">
                Thêm sản phẩm
            </button>

        <?php } ?>

    </form>

    <hr class="my-4">

    <!-- BẢNG DANH SÁCH SẢN PHẨM -->
    <h4 class="mb-3">DANH SÁCH SẢN PHẨM</h4>

    <table class="table table-bordered text-center">

        <thead>
            <tr>
                <th>STT</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Hình ảnh</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($products as $key => $product) { ?>

                <tr>

                    <td><?php echo $key + 1; ?></td>

                    <td><?php echo $product['name']; ?></td>

                    <td>
                        <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
                    </td>

                    <td>
                        <img src="<?php echo $product['image']; ?>"
                             width="100">
                    </td>

                    <td>

                        <a href="baitap.php?edit=<?php echo $key; ?>"
                           class="btn btn-warning btn-sm">
                            Sửa
                        </a>

                        <a href="baitap.php?delete=<?php echo $key; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Bạn có muốn xóa sản phẩm này không?')">
                            Xóa
                        </a>

                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>
