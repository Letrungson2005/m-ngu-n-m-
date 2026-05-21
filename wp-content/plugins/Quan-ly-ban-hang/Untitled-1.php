<?php
/*
Plugin Name: Quan Ly Ban Hang
Description: Plugin đầy đủ chức năng Thêm, Sửa, Xóa và Tìm kiếm
Version: 1.1
*/

add_action('admin_menu', 'qlbh_menu');
function qlbh_menu() {
    add_menu_page('Quản lý bán hàng', 'Quản lý bán hàng', 'manage_options', 'qlbh', 'qlbh_loaisanpham');
    add_submenu_page('qlbh', 'Loại sản phẩm', 'Loại sản phẩm', 'manage_options', 'qlbh', 'qlbh_loaisanpham');
    add_submenu_page('qlbh', 'Nhân viên', 'Nhân viên', 'manage_options', 'nhanvien', 'qlbh_nhanvien');
}

// ===== CSS =====
function qlbh_style() {
    echo '<style>
    .qlbh-box { width: 500px; margin: 20px auto; padding: 20px; border: 1px solid #ccc; background: #f9f9f9; border-radius: 8px; }
    .qlbh-box input, .qlbh-box select { width: 100%; padding: 6px; margin: 5px 0 10px; }
    .search-box { width: 500px; margin: 20px auto; text-align: center; }
    table { margin: 20px auto; border-collapse: collapse; width: 80%; background: #fff; }
    table, th, td { border: 1px solid #999; padding: 8px; text-align: center; }
    th { background: #eee; }
    </style>';
}

// ===== 1. LOẠI SẢN PHẨM =====
function qlbh_loaisanpham() {
    qlbh_style();
    global $wpdb;

    // Xử lý Thêm/Sửa/Xóa
    if (isset($_POST['them'])) {
        $wpdb->insert('tblLoaiSanPham', array('MaLoai' => $_POST['maloai'], 'TenLoai' => $_POST['tenloai']));
    }
    if (isset($_GET['xoa'])) {
        $wpdb->delete('tblLoaiSanPham', array('MaLoai' => $_GET['xoa']));
    }
    if (isset($_POST['sua'])) {
        $wpdb->update('tblLoaiSanPham', array('TenLoai' => $_POST['tenloai']), array('MaLoai' => $_POST['maloai']));
    }

    // Xử lý Tìm kiếm
    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
    $query = "SELECT * FROM tblLoaiSanPham";
    if ($keyword != "") {
        $query = $wpdb->prepare("SELECT * FROM tblLoaiSanPham WHERE TenLoai LIKE %s OR MaLoai LIKE %s", '%' . $keyword . '%', '%' . $keyword . '%');
    }
    $data = $wpdb->get_results($query, ARRAY_A);
?>
    <div class="qlbh-box">
        <h2>Cập nhật loại sản phẩm</h2>
        <form method="POST">
            <label>Mã loại</label><input name="maloai" required>
            <label>Tên loại</label><input name="tenloai" required>
            <button name="them" class="button button-primary">Thêm</button>
            <button name="sua" class="button">Sửa</button>
        </form>
    </div>

    <div class="search-box">
        <form method="GET">
            <input type="hidden" name="page" value="qlbh">
            <input name="keyword" placeholder="🔍 Tìm kiếm loại sản phẩm..." value="<?php echo esc_attr($keyword); ?>">
            <button type="submit" class="button">Tìm</button>
        </form>
    </div>

    <table>
        <tr><th>Mã loại</th><th>Tên loại</th><th>Hành động</th></tr>
        <?php foreach($data as $row) { ?>
        <tr>
            <td><?php echo $row['MaLoai']; ?></td>
            <td><?php echo $row['TenLoai']; ?></td>
            <td><a href="?page=qlbh&xoa=<?php echo $row['MaLoai']; ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a></td>
        </tr>
        <?php } ?>
    </table>
<?php
}

// ===== 2. NHÂN VIÊN =====
function qlbh_nhanvien() {
    qlbh_style();
    global $wpdb;

    if (isset($_POST['them'])) {
        $wpdb->insert('tblNhanVien', array('hoten' => $_POST['hoten'], 'ngaysinh' => $_POST['ngaysinh'], 'gioitinh' => $_POST['gioitinh']));
    }
    if (isset($_GET['xoa'])) {
        $wpdb->delete('tblNhanVien', array('MaNV' => $_GET['xoa']));
    }
    if (isset($_POST['sua'])) {
        $wpdb->update('tblNhanVien', array('hoten' => $_POST['hoten'], 'ngaysinh' => $_POST['ngaysinh'], 'gioitinh' => $_POST['gioitinh']), array('MaNV' => $_POST['manv']));
    }

    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
    $query = "SELECT * FROM tblNhanVien";
    if ($keyword != "") {
        $query = $wpdb->prepare("SELECT * FROM tblNhanVien WHERE hoten LIKE %s", '%' . $keyword . '%');
    }
    $data = $wpdb->get_results($query, ARRAY_A);
?>
    <div class="qlbh-box">
        <h2>Cập nhật nhân viên</h2>
        <form method="POST">
            <label>Mã NV (để Sửa)</label><input name="manv">
            <label>Họ tên</label><input name="hoten">
            <label>Ngày sinh</label><input name="ngaysinh" type="date">
            <label>Giới tính</label>
            <select name="gioitinh"><option>Nam</option><option>Nữ</option></select>
            <button name="them" class="button button-primary">Thêm</button>
            <button name="sua" class="button">Sửa</button>
        </form>
    </div>

    <div class="search-box">
        <form method="GET">
            <input type="hidden" name="page" value="nhanvien">
            <input name="keyword" placeholder="🔍 Tìm kiếm nhân viên..." value="<?php echo esc_attr($keyword); ?>">
            <button type="submit" class="button">Tìm</button>
        </form>
    </div>

    <table>
        <tr><th>Mã NV</th><th>Họ tên</th><th>Ngày sinh</th><th>Giới tính</th><th>Xóa</th></tr>
        <?php foreach($data as $row) { ?>
        <tr>
            <td><?php echo $row['MaNV']; ?></td>
            <td><?php echo $row['hoten']; ?></td>
            <td><?php echo $row['ngaysinh']; ?></td>
            <td><?php echo $row['gioitinh']; ?></td>
            <td><a href="?page=nhanvien&xoa=<?php echo $row['MaNV']; ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a></td>
        </tr>
        <?php } ?>
    </table>
<?php
}