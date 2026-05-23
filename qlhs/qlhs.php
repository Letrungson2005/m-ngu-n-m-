<?php
/*
Plugin Name: Quản lý học sinh
Description: Plugin quản lý học sinh (Mã HS, Họ Tên, Ngày sinh, Giới tính, Điểm, Tổng điểm).
Version: 2.0
*/

// 1. Tạo bảng khi kích hoạt
register_activation_hook(__FILE__, 'qlhs_tao_bang');
function qlhs_tao_bang() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'tblHoSinh';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        MaHS varchar(20) NOT NULL,
        HoTen varchar(100) NOT NULL,
        NgaySinh date NOT NULL,
        GioiTinh varchar(10),
        DiemToan float, DiemLy float, DiemHoa float, TongLuong float,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// 2. Tạo menu
add_action('admin_menu', 'qlhs_menu');
function qlhs_menu() {
    add_menu_page('Quản lý học sinh', 'QL Học Sinh', 'manage_options', 'ql-hoc-sinh', 'qlhs_trang', 'dashicons-welcome-learn-more');
}

// 3. Thêm CSS
add_action('admin_enqueue_scripts', 'qlhs_admin_styles');
function qlhs_admin_styles($hook) {
    if ($hook !== 'toplevel_page_ql-hoc-sinh') return;
    
    wp_add_inline_style('wp-admin', '
        .qlhs-wrap {
            max-width: 1200px;
            margin: 20px auto;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        
        .qlhs-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        }
        
        .qlhs-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .qlhs-header h1::before {
            content: "🎓";
            font-size: 32px;
        }
        
        .qlhs-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid #e8e8e8;
        }
        
        .qlhs-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0 0 25px 0;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .qlhs-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        
        .qlhs-form-group {
            display: flex;
            flex-direction: column;
        }
        
        .qlhs-form-group label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .qlhs-form-group input,
        .qlhs-form-group select {
            padding: 12px 16px;
            border: 2px solid #e8e8e8;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .qlhs-form-group input:focus,
        .qlhs-form-group select:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        .qlhs-form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .qlhs-score-group {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .qlhs-btn {
            padding: 14px 32px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .qlhs-btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .qlhs-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .qlhs-btn-secondary {
            background: #f0f0f0;
            color: #555;
        }
        
        .qlhs-btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .qlhs-search-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .qlhs-search-bar input {
            flex: 1;
            max-width: 350px;
            padding: 12px 20px;
            border: 2px solid #e8e8e8;
            border-radius: 50px;
            font-size: 15px;
            background: #fafafa;
            transition: all 0.3s ease;
        }
        
        .qlhs-search-bar input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
        }
        
        .qlhs-search-bar button {
            padding: 12px 24px;
            border-radius: 50px;
            background: #667eea;
            color: white;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .qlhs-search-bar button:hover {
            background: #5a6fd6;
        }
        
        .qlhs-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .qlhs-table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .qlhs-table thead th:first-child {
            border-radius: 12px 0 0 0;
        }
        
        .qlhs-table thead th:last-child {
            border-radius: 0 12px 0 0;
        }
        
        .qlhs-table tbody tr {
            transition: all 0.2s ease;
        }
        
        .qlhs-table tbody tr:hover {
            background: #f8f9ff;
        }
        
        .qlhs-table tbody td {
            padding: 16px 20px;
            border-bottom: 1px solid #f0f0f0;
            color: #444;
        }
        
        .qlhs-table tbody tr:last-child td:first-child {
            border-radius: 0 0 0 12px;
        }
        
        .qlhs-table tbody tr:last-child td:last-child {
            border-radius: 0 0 12px 0;
        }
        
        .qlhs-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        
        .qlhs-badge-male {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .qlhs-badge-female {
            background: #fce4ec;
            color: #c2185b;
        }
        
        .qlhs-score {
            display: inline-block;
            min-width: 45px;
            text-align: center;
            padding: 6px 12px;
            background: #f5f5f5;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .qlhs-total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
        }
        
        .qlhs-actions {
            display: flex;
            gap: 8px;
        }
        
        .qlhs-action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .qlhs-action-edit {
            background: #fff3e0;
            color: #e65100;
        }
        
        .qlhs-action-edit:hover {
            background: #ffe0b2;
            color: #e65100;
        }
        
        .qlhs-action-delete {
            background: #ffebee;
            color: #c62828;
        }
        
        .qlhs-action-delete:hover {
            background: #ffcdd2;
            color: #c62828;
        }
        
        .qlhs-alert {
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .qlhs-alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        
        .qlhs-empty {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .qlhs-empty-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
        .qlhs-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .qlhs-stat-item {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }
        
        .qlhs-stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
        }
        
        .qlhs-stat-label {
            font-size: 13px;
            color: #888;
            margin-top: 5px;
        }
    ');
}

// 4. Xử lý giao diện và chức năng
function qlhs_trang() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'tblHoSinh';
    $message = '';

    // Xử lý Xóa
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        check_admin_referer('qlhs_delete_' . $_GET['id']);
        $wpdb->delete($table_name, array('id' => intval($_GET['id'])));
        $message = '<div class="qlhs-alert qlhs-alert-success">✅ Đã xóa học sinh thành công!</div>';
    }

    // Xử lý Thêm / Sửa
    if (isset($_POST['save'])) {
        check_admin_referer('qlhs_save_student');
        $id = intval($_POST['id']);
        $toan = floatval($_POST['DiemToan']);
        $ly = floatval($_POST['DiemLy']);
        $hoa = floatval($_POST['DiemHoa']);
        $data = array(
            'MaHS' => sanitize_text_field($_POST['MaHS']),
            'HoTen' => sanitize_text_field($_POST['HoTen']),
            'NgaySinh' => sanitize_text_field($_POST['NgaySinh']),
            'GioiTinh' => sanitize_text_field($_POST['GioiTinh']),
            'DiemToan' => $toan,
            'DiemLy' => $ly,
            'DiemHoa' => $hoa,
            'TongLuong' => ($toan + $ly + $hoa)
        );
        if ($id > 0) {
            $wpdb->update($table_name, $data, array('id' => $id));
            $message = '<div class="qlhs-alert qlhs-alert-success">✅ Đã cập nhật thông tin học sinh!</div>';
        } else {
            $wpdb->insert($table_name, $data);
            $message = '<div class="qlhs-alert qlhs-alert-success">✅ Đã thêm học sinh mới!</div>';
        }
    }

    $edit = null;
    if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
        $edit = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", intval($_GET['id'])));
    }

    // Thống kê
    $total_students = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    $avg_score = $wpdb->get_var("SELECT AVG(TongLuong) FROM $table_name");
    
    echo '<div class="qlhs-wrap">';
    
    // Header
    echo '<div class="qlhs-header">
        <h1>Quản lý Học sinh</h1>
    </div>';
    
    echo $message;
    
    // Form nhập liệu
    echo '<div class="qlhs-card">
        <h2 class="qlhs-card-title">'.($edit ? '✏️ Sửa thông tin học sinh' : '➕ Thêm học sinh mới').'</h2>
        <form method="POST" action="">
            '.wp_nonce_field('qlhs_save_student', '_wpnonce', true, false).'
            <input type="hidden" name="id" value="'.($edit ? esc_attr($edit->id) : 0).'">
            
            <div class="qlhs-form-grid">
                <div class="qlhs-form-group">
                    <label>Mã học sinh</label>
                    <input type="text" name="MaHS" value="'.($edit ? esc_attr($edit->MaHS) : '').'" placeholder="VD: HS001" required>
                </div>
                
                <div class="qlhs-form-group">
                    <label>Họ và Tên</label>
                    <input type="text" name="HoTen" value="'.($edit ? esc_attr($edit->HoTen) : '').'" placeholder="Nhập họ tên đầy đủ" required>
                </div>
                
                <div class="qlhs-form-group">
                    <label>Ngày sinh</label>
                    <input type="date" name="NgaySinh" value="'.($edit ? esc_attr($edit->NgaySinh) : '').'" required>
                </div>
                
                <div class="qlhs-form-group">
                    <label>Giới tính</label>
                    <select name="GioiTinh">
                        <option value="Nam" '.($edit && $edit->GioiTinh == 'Nam' ? 'selected' : '').'>👨 Nam</option>
                        <option value="Nữ" '.($edit && $edit->GioiTinh == 'Nữ' ? 'selected' : '').'>👩 Nữ</option>
                    </select>
                </div>
                
                <div class="qlhs-form-group full-width">
                    <label>Điểm số</label>
                    <div class="qlhs-score-group">
                        <input type="number" step="0.1" min="0" max="10" name="DiemToan" value="'.($edit ? esc_attr($edit->DiemToan) : '0').'" placeholder="Toán">
                        <input type="number" step="0.1" min="0" max="10" name="DiemLy" value="'.($edit ? esc_attr($edit->DiemLy) : '0').'" placeholder="Lý">
                        <input type="number" step="0.1" min="0" max="10" name="DiemHoa" value="'.($edit ? esc_attr($edit->DiemHoa) : '0').'" placeholder="Hóa">
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 25px; display: flex; gap: 12px;">
                <button type="submit" name="save" class="qlhs-btn qlhs-btn-primary">💾 Lưu thông tin</button>
                '.($edit ? '<a href="?page=ql-hoc-sinh" class="qlhs-btn qlhs-btn-secondary">❌ Hủy</a>' : '').'
            </div>
        </form>
    </div>';

    // Thống kê
    echo '<div class="qlhs-card">
        <div class="qlhs-stats">
            <div class="qlhs-stat-item">
                <div class="qlhs-stat-number">'.$total_students.'</div>
                <div class="qlhs-stat-label">Tổng học sinh</div>
            </div>
            <div class="qlhs-stat-item">
                <div class="qlhs-stat-number">'.($avg_score ? number_format($avg_score, 1) : '0').'</div>
                <div class="qlhs-stat-label">Điểm TB (Tổng)</div>
            </div>
        </div>
        
        <h2 class="qlhs-card-title">📋 Danh sách học sinh</h2>';

    // Tìm kiếm
    $s = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
    echo '<form method="GET" class="qlhs-search-bar">
        <input type="hidden" name="page" value="ql-hoc-sinh">
        <input type="text" name="s" value="'.esc_attr($s).'" placeholder="🔍 Tìm kiếm theo mã hoặc tên học sinh...">
        <button type="submit">Tìm kiếm</button>
    </form>';

    // Danh sách
    $like = '%' . $wpdb->esc_like($s) . '%';
    $results = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_name WHERE HoTen LIKE %s OR MaHS LIKE %s ORDER BY id DESC", $like, $like));
    
    if (empty($results)) {
        echo '<div class="qlhs-empty">
            <div class="qlhs-empty-icon">📚</div>
            <p>Chưa có học sinh nào. Hãy thêm học sinh mới!</p>
        </div>';
    } else {
        echo '<table class="qlhs-table">
            <thead>
                <tr>
                    <th>Mã HS</th>
                    <th>Họ Tên</th>
                    <th>Ngày sinh</th>
                    <th>Giới tính</th>
                    <th>Toán</th>
                    <th>Lý</th>
                    <th>Hóa</th>
                    <th>Tổng</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>';
        
        foreach ($results as $r) {
            $gioitinh_class = $r->GioiTinh == 'Nam' ? 'qlhs-badge-male' : 'qlhs-badge-female';
            $delete_url = wp_nonce_url('?page=ql-hoc-sinh&action=delete&id='.$r->id, 'qlhs_delete_'.$r->id);
            
            echo '<tr>
                <td><strong>'.esc_html($r->MaHS).'</strong></td>
                <td>'.esc_html($r->HoTen).'</td>
                <td>'.date('d/m/Y', strtotime($r->NgaySinh)).'</td>
                <td><span class="qlhs-badge '.$gioitinh_class.'">'.esc_html($r->GioiTinh).'</span></td>
                <td><span class="qlhs-score">'.esc_html($r->DiemToan).'</span></td>
                <td><span class="qlhs-score">'.esc_html($r->DiemLy).'</span></td>
                <td><span class="qlhs-score">'.esc_html($r->DiemHoa).'</span></td>
                <td><span class="qlhs-total">'.esc_html($r->TongLuong).'</span></td>
                <td class="qlhs-actions">
                    <a href="?page=ql-hoc-sinh&action=edit&id='.$r->id.'" class="qlhs-action-btn qlhs-action-edit">✏️ Sửa</a>
                    <a href="'.esc_url($delete_url).'" class="qlhs-action-btn qlhs-action-delete" onclick="return confirm(\'Bạn có chắc muốn xóa học sinh này?\')">🗑️ Xóa</a>
                </td>
            </tr>';
        }
        echo '</tbody></table>';
    }
    
    echo '</div></div>';
}
