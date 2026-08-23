<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv("DB_HOST");
$port = getenv("DB_PORT");
$taiKhoan = getenv("DB_USER");
$matKhau = getenv("DB_PASSWORD");

if ($host === false || $host === "") {
    $host = "127.0.0.1";
}

if ($port === false || $port === "") {
    $port = 8889;
}

if ($taiKhoan === false || $taiKhoan === "") {
    $taiKhoan = "root";
}

if ($matKhau === false) {
    $matKhau = "";
}

function hienThi($giaTri)
{
    return htmlspecialchars((string) $giaTri, ENT_QUOTES, "UTF-8");
}

function chaySql($ketNoi, $cauLenh, $tenBuoc)
{
    $ketQua = mysqli_query($ketNoi, $cauLenh);

    if ($ketQua === false) {
        $noiDungLoi = hienThi(mysqli_error($ketNoi));
        die("<h3>Lỗi tại bước {$tenBuoc}: {$noiDungLoi}</h3>");
    }

    return $ketQua;
}

$ketNoi = mysqli_connect(
    $host,
    $taiKhoan,
    $matKhau,
    "",
    (int) $port
);

if ($ketNoi === false) {
    die("Kết nối MySQL thất bại: " . hienThi(mysqli_connect_error()));
}

mysqli_set_charset($ketNoi, "utf8mb4");

$taoDatabase = "CREATE DATABASE IF NOT EXISTS quan_ly_thiet_bi
                CHARACTER SET utf8mb4
                COLLATE utf8mb4_unicode_ci";
chaySql($ketNoi, $taoDatabase, "tạo database");

$chonDatabase = mysqli_select_db($ketNoi, "quan_ly_thiet_bi");

if ($chonDatabase === false) {
    die("Không thể chọn database quan_ly_thiet_bi.");
}

$taoBangLoai = "CREATE TABLE IF NOT EXISTS loai_thiet_bi (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    ma_loai VARCHAR(20) NOT NULL UNIQUE,
                    ten_loai VARCHAR(100) NOT NULL UNIQUE
                ) ENGINE=InnoDB";
chaySql($ketNoi, $taoBangLoai, "tạo bảng loại thiết bị");

$taoBangPhong = "CREATE TABLE IF NOT EXISTS phong (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    ma_phong VARCHAR(20) NOT NULL UNIQUE,
                    ten_phong VARCHAR(100) NOT NULL UNIQUE
                ) ENGINE=InnoDB";
chaySql($ketNoi, $taoBangPhong, "tạo bảng phòng");

$taoBangThietBi = "CREATE TABLE IF NOT EXISTS thiet_bi (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    ma_thiet_bi VARCHAR(20) NOT NULL UNIQUE,
                    ten_thiet_bi VARCHAR(150) NOT NULL,
                    loai_id INT NOT NULL,
                    phong_id INT NOT NULL,
                    so_luong INT NOT NULL DEFAULT 0,
                    tinh_trang ENUM('Tốt', 'Đang bảo trì', 'Hỏng') NOT NULL,
                    CHECK (so_luong >= 0),
                    FOREIGN KEY (loai_id) REFERENCES loai_thiet_bi(id),
                    FOREIGN KEY (phong_id) REFERENCES phong(id)
                ) ENGINE=InnoDB";
chaySql($ketNoi, $taoBangThietBi, "tạo bảng thiết bị");

$themLoai = "INSERT IGNORE INTO loai_thiet_bi
                (id, ma_loai, ten_loai)
             VALUES
                (1, 'LT01', 'Máy tính'),
                (2, 'LT02', 'Máy chiếu'),
                (3, 'LT03', 'Thiết bị mạng'),
                (4, 'LT04', 'Thiết bị khác')";
chaySql($ketNoi, $themLoai, "thêm loại thiết bị");

$themPhong = "INSERT IGNORE INTO phong
                (id, ma_phong, ten_phong)
              VALUES
                (1, 'PM301', 'Phòng máy 301'),
                (2, 'PM302', 'Phòng máy 302'),
                (3, 'PH201', 'Phòng học 201'),
                (4, 'PH202', 'Phòng học 202')";
chaySql($ketNoi, $themPhong, "thêm phòng");

$themThietBi = "INSERT IGNORE INTO thiet_bi
                (id, ma_thiet_bi, ten_thiet_bi, loai_id,
                 phong_id, so_luong, tinh_trang)
                VALUES
                (1, 'TB001', 'Máy tính Dell', 1, 1, 25, 'Tốt'),
                (2, 'TB002', 'Máy chiếu Epson', 2, 4, 1, 'Đang bảo trì'),
                (3, 'TB003', 'Máy chiếu Sony', 2, 3, 0, 'Hỏng'),
                (4, 'TB004', 'Switch Cisco', 3, 2, 2, 'Tốt'),
                (5, 'TB005', 'Router TP-Link', 3, 1, 3, 'Tốt'),
                (6, 'TB006', 'Bàn phím Logitech', 4, 2, 12, 'Tốt'),
                (7, 'TB007', 'Máy tính HP', 1, 2, 20, 'Đang bảo trì'),
                (8, 'TB008', 'Màn chiếu treo tường', 4, 3, 1, 'Tốt')";
chaySql($ketNoi, $themThietBi, "thêm thiết bị");

$cauLenh1 = "SELECT thiet_bi.ma_thiet_bi,
                    thiet_bi.ten_thiet_bi,
                    loai_thiet_bi.ten_loai,
                    phong.ten_phong,
                    thiet_bi.so_luong,
                    thiet_bi.tinh_trang
             FROM thiet_bi
             INNER JOIN loai_thiet_bi
                ON thiet_bi.loai_id = loai_thiet_bi.id
             INNER JOIN phong
                ON thiet_bi.phong_id = phong.id
             ORDER BY thiet_bi.ma_thiet_bi";
$ketQua1 = chaySql($ketNoi, $cauLenh1, "truy vấn câu 1");

$cauLenh2 = "SELECT thiet_bi.ma_thiet_bi,
                    thiet_bi.ten_thiet_bi,
                    phong.ten_phong,
                    thiet_bi.so_luong,
                    thiet_bi.tinh_trang
             FROM thiet_bi
             INNER JOIN phong
                ON thiet_bi.phong_id = phong.id
             WHERE thiet_bi.tinh_trang != 'Tốt'
                OR thiet_bi.so_luong = 0
             ORDER BY thiet_bi.ma_thiet_bi";
$ketQua2 = chaySql($ketNoi, $cauLenh2, "truy vấn câu 2");

$cauLenh3 = "SELECT phong.ma_phong,
                    phong.ten_phong,
                    COUNT(thiet_bi.id) AS so_thiet_bi,
                    COUNT(DISTINCT thiet_bi.loai_id) AS so_loai_thiet_bi,
                    COALESCE(SUM(thiet_bi.so_luong), 0) AS tong_so_luong
             FROM phong
             LEFT JOIN thiet_bi
                ON phong.id = thiet_bi.phong_id
             GROUP BY phong.id, phong.ma_phong, phong.ten_phong
             ORDER BY phong.ma_phong";
$ketQua3 = chaySql($ketNoi, $cauLenh3, "truy vấn câu 3");

$tongThietBi = mysqli_num_rows($ketQua1);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài tập Buổi 4</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #222;
            background-color: #f2f4f7;
        }

        .khung {
            width: 1100px;
            max-width: calc(100% - 32px);
            margin: 30px auto;
        }

        h1 {
            margin-bottom: 8px;
            color: #1769aa;
            text-align: center;
        }

        .mo-ta {
            margin-top: 0;
            text-align: center;
        }

        .thong-bao {
            margin: 20px 0;
            padding: 12px;
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #b7d8bd;
        }

        .noi-dung {
            margin-bottom: 24px;
            padding: 20px;
            background-color: white;
            border: 1px solid #d8d8d8;
        }

        h2 {
            margin-top: 0;
            color: #1769aa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #999;
            text-align: left;
        }

        th {
            color: white;
            background-color: #1769aa;
        }

        tr:nth-child(even) {
            background-color: #f7f9fb;
        }

        @media (max-width: 700px) {
            .noi-dung {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <main class="khung">
        <h1>QUẢN LÝ THIẾT BỊ</h1>
        <p class="mo-ta">Bài tập cá nhân Buổi 4 - Thiết kế CSDL và truy vấn SQL</p>

        <div class="thong-bao">
            Kết nối MySQL thành công. Database hiện có
            <?php echo $tongThietBi; ?> thiết bị mẫu.
        </div>

        <section class="noi-dung">
            <h2>Câu 1: Danh sách thiết bị</h2>
            <p>Kết hợp bảng thiết bị với bảng loại thiết bị và bảng phòng.</p>
            <table>
                <tr>
                    <th>Mã thiết bị</th>
                    <th>Tên thiết bị</th>
                    <th>Loại thiết bị</th>
                    <th>Phòng</th>
                    <th>Số lượng</th>
                    <th>Tình trạng</th>
                </tr>
                <?php while ($thietBi = mysqli_fetch_assoc($ketQua1)) { ?>
                    <tr>
                        <td><?php echo hienThi($thietBi["ma_thiet_bi"]); ?></td>
                        <td><?php echo hienThi($thietBi["ten_thiet_bi"]); ?></td>
                        <td><?php echo hienThi($thietBi["ten_loai"]); ?></td>
                        <td><?php echo hienThi($thietBi["ten_phong"]); ?></td>
                        <td><?php echo hienThi($thietBi["so_luong"]); ?></td>
                        <td><?php echo hienThi($thietBi["tinh_trang"]); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>

        <section class="noi-dung">
            <h2>Câu 2: Thiết bị cần xử lý</h2>
            <p>Lọc các thiết bị đang bảo trì, bị hỏng hoặc có số lượng bằng 0.</p>
            <table>
                <tr>
                    <th>Mã thiết bị</th>
                    <th>Tên thiết bị</th>
                    <th>Phòng</th>
                    <th>Số lượng</th>
                    <th>Tình trạng</th>
                </tr>
                <?php while ($thietBi = mysqli_fetch_assoc($ketQua2)) { ?>
                    <tr>
                        <td><?php echo hienThi($thietBi["ma_thiet_bi"]); ?></td>
                        <td><?php echo hienThi($thietBi["ten_thiet_bi"]); ?></td>
                        <td><?php echo hienThi($thietBi["ten_phong"]); ?></td>
                        <td><?php echo hienThi($thietBi["so_luong"]); ?></td>
                        <td><?php echo hienThi($thietBi["tinh_trang"]); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>

        <section class="noi-dung">
            <h2>Câu 3: Thống kê thiết bị theo phòng</h2>
            <p>Thống kê số thiết bị, số loại thiết bị và tổng số lượng của từng phòng.</p>
            <table>
                <tr>
                    <th>Mã phòng</th>
                    <th>Tên phòng</th>
                    <th>Số thiết bị</th>
                    <th>Số loại thiết bị</th>
                    <th>Tổng số lượng</th>
                </tr>
                <?php while ($thongKe = mysqli_fetch_assoc($ketQua3)) { ?>
                    <tr>
                        <td><?php echo hienThi($thongKe["ma_phong"]); ?></td>
                        <td><?php echo hienThi($thongKe["ten_phong"]); ?></td>
                        <td><?php echo hienThi($thongKe["so_thiet_bi"]); ?></td>
                        <td><?php echo hienThi($thongKe["so_loai_thiet_bi"]); ?></td>
                        <td><?php echo hienThi($thongKe["tong_so_luong"]); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </section>
    </main>
</body>
</html>

<?php mysqli_close($ketNoi); ?>
