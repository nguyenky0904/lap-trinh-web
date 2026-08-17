<?php
$hoten = "";
$email = "";
$noidung = "";
$thongbao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $hoten = trim($_POST["hoten"]);
    $email = trim($_POST["email"]);
    $noidung = trim($_POST["noidung"]);

    // Kiểm tra 3 điều kiện bắt buộc
    if ($hoten == "") {
        $thongbao = "Họ tên không được để trống.";
    } elseif ($noidung == "") {
        $thongbao = "Nội dung không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $thongbao = "Email không đúng định dạng.";
    } else {
        // Kiểm tra ảnh nếu có chọn
        if ($_FILES["anh"]["name"] != "") {
            $tenAnh = $_FILES["anh"]["name"];
            $duongDanTam = $_FILES["anh"]["tmp_name"];
            $dungLuong = $_FILES["anh"]["size"];
            $duoiAnh = strtolower(pathinfo($tenAnh, PATHINFO_EXTENSION));

            if (!in_array($duoiAnh, ["jpg", "jpeg", "png"])) {
                $thongbao = "Chỉ được chọn ảnh JPG, JPEG hoặc PNG.";
            } elseif ($dungLuong > 2 * 1024 * 1024) {
                $thongbao = "Ảnh không được lớn hơn 2MB.";
            } else {
                if (!is_dir("uploads")) {
                    mkdir("uploads");
                }

                $tenMoi = time() . "_" . $tenAnh;
                move_uploaded_file($duongDanTam, "uploads/" . $tenMoi);

                $thongbao = "Gửi liên hệ thành công!";
                $hoten = $email = $noidung = "";
            }
        } else {
            $thongbao = "Gửi liên hệ thành công!";
            $hoten = $email = $noidung = "";
        }
    }
}
?>

<h2>Liên hệ</h2>

<p style="color: red"><?= $thongbao ?></p>

<form method="POST" enctype="multipart/form-data">
    <label>Họ tên</label><br>
    <input type="text" name="hoten"
           value="<?= htmlspecialchars($hoten) ?>"><br><br>

    <label>Email</label><br>
    <input type="text" name="email"
           value="<?= htmlspecialchars($email) ?>"><br><br>

    <label>Chủ đề</label><br>
    <select name="chude">
        <option>Hỗ trợ kỹ thuật</option>
        <option>Tư vấn</option>
        <option>Góp ý</option>
    </select><br><br>

    <label>Nội dung</label><br>
    <textarea name="noidung"><?= htmlspecialchars($noidung) ?></textarea>
    <br><br>

    <label>Ảnh đại diện</label><br>
    <input type="file" name="anh">
    <p>Chỉ cho phép JPG, JPEG, PNG. Tối đa 2MB.</p>

    <button type="submit">Gửi liên hệ</button>
</form> m