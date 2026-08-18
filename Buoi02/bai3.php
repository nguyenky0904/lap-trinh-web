<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm sinh viên</title>
</head>
<body>

<h2>BẢNG ĐIỂM 3 SINH VIÊN</h2>

<?php

// 1. Tạo mảng gồm 3 sinh viên
$students = [
    [
        "name" => "Nguyễn Văn An",
        "midterm" => 8,
        "final" => 7
    ],
    [
        "name" => "Trần Thị Bình",
        "midterm" => 4,
        "final" => 5
    ],
    [
        "name" => "Lê Văn Cường",
        "midterm" => 3,
        "final" => 4
    ]
];

// 2. Hàm tính điểm trung bình
function calculateAverage($midterm, $final) {
    return ($midterm + $final) / 2;
}

?>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Họ tên</th>
        <th>Giữa kỳ</th>
        <th>Cuối kỳ</th>
        <th>Điểm trung bình</th>
        <th>Kết quả</th>
    </tr>

    <?php
    // 3. Dùng foreach để in bảng
    foreach ($students as $student) {

        $average = calculateAverage(
            $student["midterm"],
            $student["final"]
        );

        // 4. Đạt nếu điểm trung bình >= 5
        if ($average >= 5) {
            $result = "Đạt";
        } else {
            $result = "Không đạt";
        }
    ?>

        <tr>
            <td>
                <?php echo htmlspecialchars($student["name"]); ?>
            </td>

            <td>
                <?php echo $student["midterm"]; ?>
            </td>

            <td>
                <?php echo $student["final"]; ?>
            </td>

            <td>
                <?php echo $average; ?>
            </td>

            <td>
                <?php echo $result; ?>
            </td>
        </tr>

    <?php } ?>

</table>

</body>
</html>