// Mảng lưu danh sách thiết bị
const dsThietBi = [];

const form = document.getElementById("formThietBi");
const bang = document.getElementById("danhSach");
const thongBao = document.getElementById("thongBao");

// Hàm tự định nghĩa để xác định trạng thái
function xacDinhTrangThai(soLuong) {
    if (soLuong > 0) {
        return "Còn thiết bị";
    } else {
        return "Hết thiết bị";
    }
}

// Hàm dùng vòng lặp để hiển thị danh sách
function hienThiDanhSach() {
    bang.innerHTML = "";

    for (let i = 0; i < dsThietBi.length; i++) {
        const thietBi = dsThietBi[i];

        bang.innerHTML += `
            <tr>
                <td>${i + 1}</td>
                <td>${thietBi.ma}</td>
                <td>${thietBi.ten}</td>
                <td>${thietBi.loai}</td>
                <td>${thietBi.phong}</td>
                <td>${thietBi.soLuong}</td>
                <td>${thietBi.trangThai}</td>
            </tr>
        `;
    }
}

// Nhận dữ liệu khi bấm nút Thêm thiết bị
form.addEventListener("submit", function (event) {
    event.preventDefault();

    const ma = document.getElementById("ma").value.trim();
    const ten = document.getElementById("ten").value.trim();
    const loai = document.getElementById("loai").value;
    const phong = document.getElementById("phong").value.trim();
    const soLuong = Number(
        document.getElementById("soLuong").value
    );

    // Kiểm tra dữ liệu
    if (
        ma === "" ||
        ten === "" ||
        loai === "" ||
        phong === "" ||
        soLuong < 0
    ) {
        thongBao.textContent =
            "Vui lòng nhập thông tin hợp lệ";

        thongBao.style.color = "red";
        return;
    }

    // Tạo đối tượng thiết bị
    const thietBiMoi = {
        ma: ma,
        ten: ten,
        loai: loai,
        phong: phong,
        soLuong: soLuong,
        trangThai: xacDinhTrangThai(soLuong)
    };

    // Thêm thiết bị vào mảng
    dsThietBi.push(thietBiMoi);

    hienThiDanhSach();

    thongBao.textContent = "Thêm thiết bị thành công";
    thongBao.style.color = "green";

    form.reset();
});