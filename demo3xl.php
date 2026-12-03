
<?php
$hk1 = "";
$hk2 = "";
$year = "";
$dtb = "";
$nhanxet = "";
$loi = "";

if (isset($_POST['ok'])) {

    $hk1 = trim($_POST['hk1'] ?? "");
    $hk2 = trim($_POST['hk2'] ?? "");
    $year = $_POST['year'] ?? "";

    // Validate dữ liệu đầu vào

    if ($hk1 == "" || $hk2 == "") {
        $loi = "Vui lòng nhập đầy đủ điểm!";
    }
    elseif (!is_numeric($hk1) || !is_numeric($hk2)) {
        $loi = "Điểm phải là số!";
    }
    elseif ($hk1 < 0 || $hk1 > 10 || $hk2 < 0 || $hk2 > 10) {
        $loi = "Điểm phải từ 0 đến 10!";
    }
    elseif ($year != "1" && $year != "2") {
        $loi = "Vui lòng chọn năm học!";
    }
    else {

        // Tính điểm trung bình

        if ($year == 1) {
            $dtb = ($hk1 + $hk2) / 2;
        }
        else {
            $dtb = ($hk1 + $hk2 * 2) / 3;
        }

        $dtb = round($dtb, 2);

        // Xếp loại bằng switch case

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
    }
}
?>
