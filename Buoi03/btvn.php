<?php
// Chuẩn hóa dữ liệu: xóa khoảng trắng thừa.
function chuanHoaDuLieu($giaTri): string
{
    $giaTri = trim((string)$giaTri);
    $ketQua = preg_replace('/\s+/u', ' ', $giaTri);
    return $ketQua ?? '';
}

// Mã hóa dữ liệu khi hiển thị để chống XSS.
function hienThiAnToan($giaTri): string
{
    return htmlspecialchars(
        (string)$giaTri,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Đếm độ dài chuỗi tiếng Việt.
function doDaiChuoi(string $giaTri): int
{
    return function_exists('mb_strlen')
        ? mb_strlen($giaTri, 'UTF-8')
        : strlen($giaTri);
}

// Dữ liệu ban đầu của form.
$duLieu = [
    'stt' => '',
    'ma_thiet_bi' => '',
    'ten_thiet_bi' => '',
    'loai_thiet_bi' => '',
    'phong' => '',
    'so_luong' => '',
    'tinh_trang' => ''
];

$loi = [];
$thanhCong = false;

$danhSachLoai = [
    'Máy tính',
    'Máy chiếu',
    'Thiết bị mạng',
    'Khác'
];

$danhSachTinhTrang = [
    'Tốt',
    'Đang bảo trì',
    'Hỏng'
];

// Chỉ xử lý khi người dùng bấm nút Lưu thiết bị.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Nhận và chuẩn hóa toàn bộ dữ liệu.
    foreach ($duLieu as $tenTruong => $giaTri) {
        $duLieu[$tenTruong] =
            chuanHoaDuLieu($_POST[$tenTruong] ?? '');
    }

    // Mã thiết bị tự động chuyển thành chữ hoa.
    $duLieu['ma_thiet_bi'] =
        strtoupper($duLieu['ma_thiet_bi']);

    // 1. Kiểm tra STT.
    if ($duLieu['stt'] === '') {
        $loi['stt'] = 'Vui lòng nhập STT.';
    } elseif (
        filter_var(
            $duLieu['stt'],
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 9999
                ]
            ]
        ) === false
    ) {
        $loi['stt'] =
            'STT phải là số nguyên từ 1 đến 9999.';
    }

    // 2. Kiểm tra mã thiết bị.
    if ($duLieu['ma_thiet_bi'] === '') {
        $loi['ma_thiet_bi'] =
            'Vui lòng nhập mã thiết bị.';
    } elseif (
        !preg_match(
            '/^TB[0-9]{3,6}$/',
            $duLieu['ma_thiet_bi']
        )
    ) {
        $loi['ma_thiet_bi'] =
            'Mã thiết bị phải có dạng TB001.';
    }

    // 3. Kiểm tra tên thiết bị.
    if ($duLieu['ten_thiet_bi'] === '') {
        $loi['ten_thiet_bi'] =
            'Vui lòng nhập tên thiết bị.';
    } elseif (
        doDaiChuoi($duLieu['ten_thiet_bi']) < 3 ||
        doDaiChuoi($duLieu['ten_thiet_bi']) > 100
    ) {
        $loi['ten_thiet_bi'] =
            'Tên thiết bị phải từ 3 đến 100 ký tự.';
    } elseif (
        preg_match('/[<>]/', $duLieu['ten_thiet_bi'])
    ) {
        $loi['ten_thiet_bi'] =
            'Tên thiết bị không được chứa thẻ HTML.';
    }

    // 4. Kiểm tra loại thiết bị.
    if ($duLieu['loai_thiet_bi'] === '') {
        $loi['loai_thiet_bi'] =
            'Vui lòng chọn loại thiết bị.';
    } elseif (
        !in_array(
            $duLieu['loai_thiet_bi'],
            $danhSachLoai,
            true
        )
    ) {
        $loi['loai_thiet_bi'] =
            'Loại thiết bị không hợp lệ.';
    }

    // 5. Kiểm tra phòng sử dụng.
    if ($duLieu['phong'] === '') {
        $loi['phong'] =
            'Vui lòng nhập phòng sử dụng.';
    } elseif (
        doDaiChuoi($duLieu['phong']) < 2 ||
        doDaiChuoi($duLieu['phong']) > 30
    ) {
        $loi['phong'] =
            'Tên phòng phải từ 2 đến 30 ký tự.';
    } elseif (
        preg_match('/[<>]/', $duLieu['phong'])
    ) {
        $loi['phong'] =
            'Tên phòng không được chứa thẻ HTML.';
    }

    // 6. Kiểm tra số lượng.
    if ($duLieu['so_luong'] === '') {
        $loi['so_luong'] =
            'Vui lòng nhập số lượng.';
    } elseif (
        filter_var(
            $duLieu['so_luong'],
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 1000
                ]
            ]
        ) === false
    ) {
        $loi['so_luong'] =
            'Số lượng phải là số nguyên từ 1 đến 1000.';
    }

    // 7. Kiểm tra tình trạng.
    if ($duLieu['tinh_trang'] === '') {
        $loi['tinh_trang'] =
            'Vui lòng chọn tình trạng.';
    } elseif (
        !in_array(
            $duLieu['tinh_trang'],
            $danhSachTinhTrang,
            true
        )
    ) {
        $loi['tinh_trang'] =
            'Tình trạng không hợp lệ.';
    }

    // Không có lỗi thì xử lý thành công.
    if (empty($loi)) {
        $thanhCong = true;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Thêm thiết bị</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #222;
        }

        .khung {
            width: 700px;
            max-width: calc(100% - 32px);
            margin: 35px auto;
            padding: 25px;
            background: white;
            border: 1px solid #d8d8d8;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
            text-align: center;
            color: #1769aa;
        }

        .hang {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .nhom {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 4px;
            font-size: 15px;
        }

        input.sai,
        select.sai {
            border-color: #d93025;
        }

        .loi {
            min-height: 18px;
            margin: 5px 0 0;
            color: #d93025;
            font-size: 13px;
        }

        button {
            width: 100%;
            padding: 11px;
            border: 0;
            border-radius: 4px;
            background: #1769aa;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #125483;
        }

        .thanh-cong {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #2e7d32;
            background: #edf7ed;
            color: #1b5e20;
            border-radius: 5px;
        }

        .thanh-cong p {
            margin: 6px 0;
        }

        @media (max-width: 600px) {
            .hang {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<main class="khung">

    <h1>THÊM THIẾT BỊ</h1>

    <?php if ($thanhCong): ?>
        <section class="thanh-cong">
            <strong>Thêm thiết bị thành công!</strong>

            <p>
                Mã:
                <?= hienThiAnToan(
                    $duLieu['ma_thiet_bi']
                ) ?>
            </p>

            <p>
                Tên:
                <?= hienThiAnToan(
                    $duLieu['ten_thiet_bi']
                ) ?>
            </p>

            <p>
                Phòng:
                <?= hienThiAnToan(
                    $duLieu['phong']
                ) ?>
            </p>

            <p>
                Số lượng:
                <?= hienThiAnToan(
                    $duLieu['so_luong']
                ) ?>
            </p>
        </section>
    <?php endif; ?>

    <!-- novalidate để kiểm tra lỗi bằng PHP phía server -->
    <form method="post" action="" novalidate>

        <div class="hang">

            <div class="nhom">
                <label for="stt">STT</label>

                <input
                    class="<?= isset($loi['stt'])
                        ? 'sai'
                        : '' ?>"
                    id="stt"
                    name="stt"
                    type="text"
                    value="<?= hienThiAnToan(
                        $duLieu['stt']
                    ) ?>"
                    placeholder="Ví dụ: 1"
                >

                <p class="loi">
                    <?= hienThiAnToan(
                        $loi['stt'] ?? ''
                    ) ?>
                </p>
            </div>

            <div class="nhom">
                <label for="ma_thiet_bi">
                    Mã thiết bị
                </label>

                <input
                    class="<?= isset($loi['ma_thiet_bi'])
                        ? 'sai'
                        : '' ?>"
                    id="ma_thiet_bi"
                    name="ma_thiet_bi"
                    type="text"
                    value="<?= hienThiAnToan(
                        $duLieu['ma_thiet_bi']
                    ) ?>"
                    placeholder="Ví dụ: TB001"
                >

                <p class="loi">
                    <?= hienThiAnToan(
                        $loi['ma_thiet_bi'] ?? ''
                    ) ?>
                </p>
            </div>

        </div>

        <div class="nhom">
            <label for="ten_thiet_bi">
                Tên thiết bị
            </label>

            <input
                class="<?= isset($loi['ten_thiet_bi'])
                    ? 'sai'
                    : '' ?>"
                id="ten_thiet_bi"
                name="ten_thiet_bi"
                type="text"
                value="<?= hienThiAnToan(
                    $duLieu['ten_thiet_bi']
                ) ?>"
                placeholder="Ví dụ: Máy chiếu Epson"
            >

            <p class="loi">
                <?= hienThiAnToan(
                    $loi['ten_thiet_bi'] ?? ''
                ) ?>
            </p>
        </div>

        <div class="hang">

            <div class="nhom">
                <label for="loai_thiet_bi">
                    Loại thiết bị
                </label>

                <select
                    class="<?= isset($loi['loai_thiet_bi'])
                        ? 'sai'
                        : '' ?>"
                    id="loai_thiet_bi"
                    name="loai_thiet_bi"
                >
                    <option value="">
                        -- Chọn loại thiết bị --
                    </option>

                    <?php foreach (
                        $danhSachLoai as $tenLoai
                    ): ?>
                        <option
                            value="<?= hienThiAnToan(
                                $tenLoai
                            ) ?>"
                            <?= $duLieu['loai_thiet_bi']
                                === $tenLoai
                                ? 'selected'
                                : '' ?>
                        >
                            <?= hienThiAnToan($tenLoai) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <p class="loi">
                    <?= hienThiAnToan(
                        $loi['loai_thiet_bi'] ?? ''
                    ) ?>
                </p>
            </div>

            <div class="nhom">
                <label for="phong">
                    Phòng sử dụng
                </label>

                <input
                    class="<?= isset($loi['phong'])
                        ? 'sai'
                        : '' ?>"
                    id="phong"
                    name="phong"
                    type="text"
                    value="<?= hienThiAnToan(
                        $duLieu['phong']
                    ) ?>"
                    placeholder="Ví dụ: Phòng 301"
                >

                <p class="loi">
                    <?= hienThiAnToan(
                        $loi['phong'] ?? ''
                    ) ?>
                </p>
            </div>

        </div>

        <div class="hang">

            <div class="nhom">
                <label for="so_luong">
                    Số lượng
                </label>

                <input
                    class="<?= isset($loi['so_luong'])
                        ? 'sai'
                        : '' ?>"
                    id="so_luong"
                    name="so_luong"
                    type="text"
                    value="<?= hienThiAnToan(
                        $duLieu['so_luong']
                    ) ?>"
                    placeholder="Từ 1 đến 1000"
                >

                <p class="loi">
                    <?= hienThiAnToan(
                        $loi['so_luong'] ?? ''
                    ) ?>
                </p>
            </div>

            <div class="nhom">
                <label for="tinh_trang">
                    Tình trạng
                </label>

                <select
                    class="<?= isset($loi['tinh_trang'])
                        ? 'sai'
                        : '' ?>"
                    id="tinh_trang"
                    name="tinh_trang"
                >
                    <option value="">
                        -- Chọn tình trạng --
                    </option>

                    <?php foreach (
                        $danhSachTinhTrang as $tinhTrang
                    ): ?>
                        <option
                            value="<?= hienThiAnToan(
                                $tinhTrang
                            ) ?>"
                            <?= $duLieu['tinh_trang']
                                === $tinhTrang
                                ? 'selected'
                                : '' ?>
                        >
                            <?= hienThiAnToan($tinhTrang) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <p class="loi">
                    <?= hienThiAnToan(
                        $loi['tinh_trang'] ?? ''
                    ) ?>
                </p>
            </div>

        </div>

        <button type="submit">
            Lưu thiết bị
        </button>

    </form>

</main>

</body>
</html>