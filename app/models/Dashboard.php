<?php
require_once 'BaseModel.php';

class Dashboard extends BaseModel {
    public function countCategories() {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total FROM danh_muc");
        return $stmt->fetch()['total'];
    }

    public function countProducts() {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total FROM san_pham");
        return $stmt->fetch()['total'];
    }

    public function countVariants() {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total FROM bien_the_san_pham");
        return $stmt->fetch()['total'];
    }

    public function countCustomers() {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total FROM nguoi_dung WHERE vai_tro = 'khach_hang'");
        return $stmt->fetch()['total'];
    }

    public function countOrders() {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total FROM don_hang");
        return $stmt->fetch()['total'];
    }

    public function totalRevenue() {
        $stmt = $this->conn->query("
            SELECT COALESCE(SUM(dh.tong_tien), 0) AS total
            FROM don_hang dh
            WHERE dh.id IN (
                SELECT id FROM don_hang WHERE trang_thai = 'da_giao'
                UNION
                SELECT don_hang_id FROM thanh_toan WHERE trang_thai = 'da_thanh_toan'
            )
        ");
        return $stmt->fetch()['total'];
    }

    public function totalPendingOrders() {
        $stmt = $this->conn->query("
            SELECT COUNT(*) AS total
            FROM don_hang
            WHERE trang_thai = 'cho_xac_nhan'
        ");
        return $stmt->fetch()['total'];
    }

    public function latestOrders() {
        $stmt = $this->conn->query("
            SELECT dh.*, nd.ho_ten
            FROM don_hang dh
            JOIN nguoi_dung nd ON dh.nguoi_dung_id = nd.id
            ORDER BY dh.id DESC
            LIMIT 5
        ");
        return $stmt->fetchAll();
    }

    public function topSellingProducts() {
        $stmt = $this->conn->query("
            SELECT sp.ten_san_pham, SUM(ctdh.so_luong) AS total_sold
            FROM chi_tiet_don_hang ctdh
            JOIN bien_the_san_pham btsp ON ctdh.bien_the_id = btsp.id
            JOIN san_pham sp ON btsp.san_pham_id = sp.id
            GROUP BY sp.id, sp.ten_san_pham
            ORDER BY total_sold DESC
            LIMIT 5
        ");
        return $stmt->fetchAll();
    }
}