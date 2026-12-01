
<?php

// KHỞI TẠO MẢNG SẢN PHẨM
if (!isset($_SESSION['products'])) {

    $_SESSION['products'] = array(
        array(
            'name' => 'Áo dài thêu họa tiết vtc',
            'price' => 122000,
            'image' => 'https://felywedding.com/wp-content/uploads/2025/11/cac-kieu-co-ao-dai-12.jpg'
        ),
        array(
            'name' => 'Áo dài truyền thống',
            'price' => 120000,
            'image' => 'https://felywedding.com/wp-content/uploads/2025/11/cac-kieu-co-ao-dai-10.jpg'
        ),
        array(
            'name' => 'Áo dài',
            'price' => 350000,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTNDvMr26fl470FTxN2wTrupT6B80uEBgKhVGY1wPtWaIAJxLBtb31TQEQ&s=10'
        ),
        array(
            'name' => 'Áo dài hiện đại',
            'price' => 500000,
            'image' => 'https://lamia.com.vn/storage/ao-dai/ao-dai-cach-tan-tay-coc-phoi-hoa-nguc-ad197.jpg'
        )
    );
}

$products = &$_SESSION['products'];


// THÊM SẢN PHẨM
if (isset($_POST['btnAdd'])) {

    $product = array(
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'image' => $_POST['image']
    );

    array_push($products, $product);

    header("Location: baitap.php");
    exit;
}


// SỬA SẢN PHẨM
if (isset($_POST['btnEdit'])) {

    $id = $_POST['editIndex'];

    $products[$id] = array(
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'image' => $_POST['image']
    );

    header("Location: baitap.php");
    exit;
}


// XÓA SẢN PHẨM
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    if (isset($products[$id])) {

        unset($products[$id]);

        $products = array_values($products);
    }

    header("Location: baitap.php");
    exit;
}


// LẤY SẢN PHẨM CẦN SỬA
$editProduct = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    if (isset($products[$id])) {
        $editProduct = $products[$id];
    }
}

?>
