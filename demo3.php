<?php
$hk1 = "";
$hk2 = "";
$dtb = "";
$nhanxet = "";

if (isset($_POST['ok'])) {

    $hk1 = $_POST['hk1'];
    $hk2 = $_POST['hk2'];
    $year = $_POST['year'];

    if ($year == 1) {
        $dtb = ($hk1 + $hk2) / 2;
    } else {
        $dtb = ($hk1 + $hk2 * 2) / 3;
    }

    switch (true) {
        case ($dtb > 9):
            $nhanxet = "Học sinh xuất sắc";
            break;

        case ($dtb > 8):
            $nhanxet = "Học sinh giỏi";
            break;

        case ($dtb >= 7):
            $nhanxet = "Học sinh khá";
            break;

        case ($dtb >= 5):
            $nhanxet = "Học sinh trung bình";
            break;

        default:
            $nhanxet = "Học sinh yếu";
            break;
    }

    $dtb = round($dtb, 2);
}
?>
