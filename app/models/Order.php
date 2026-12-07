<?php
require_once 'BaseModel.php';

class Order extends BaseModel {
    public function getAll() {
        $sql = "SELECT dh.*, nd.ho_ten
                FROM don_hang dh
                JOIN nguoi_dung nd ON dh.nguoi_dung_id = nd.id
                ORDER BY dh.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT dh.*, nd.ho_ten
                                      FROM don_hang dh
                                      JOIN nguoi_dung nd ON dh.nguoi_dung_id = nd.id
                                      WHERE dh.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getOrderItems($orderId) {
        $stmt = $this->conn->prepare("SELECT ctdh.*, btsp.size, btsp.mau_sac, sp.ten_san_pham
                                      FROM chi_tiet_don_hang ctdh
                                      JOIN bien_the_san_pham btsp ON ctdh.bien_the_id = btsp.id
                                      JOIN san_pham sp ON btsp.san_pham_id = sp.id
                                      WHERE ctdh.don_hang_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE don_hang SET trang_thai = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
    public function createCustomerOrder($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO don_hang (
                nguoi_dung_id, ngay_dat, tong_tien, trang_thai,
                dia_chi_nhan, so_dien_thoai_nhan, ghi_chu, phuong_thuc_thanh_toan
            )
            VALUES (?, NOW(), ?, 'cho_xac_nhan', ?, ?, ?, ?)
        ");
    
        $ok = $stmt->execute([
            $data['nguoi_dung_id'],
            $data['tong_tien'],
            $data['dia_chi_nhan'],
            $data['so_dien_thoai_nhan'],
            $data['ghi_chu'],
            $data['phuong_thuc_thanh_toan']
        ]);
    
        if ($ok) {
            return $this->conn->lastInsertId();
        }
    
        return false;
    }
    public function addOrderItem($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO chi_tiet_don_hang (don_hang_id, bien_the_id, so_luong, don_gia)
            VALUES (?, ?, ?, ?)
        ");
    
        return $stmt->execute([
            $data['don_hang_id'],
            $data['bien_the_id'],
            $data['so_luong'],
            $data['don_gia']
        ]);
    }
    
    public function createPayment($orderId, $soTien) {
        $stmt = $this->conn->prepare("
            INSERT INTO thanh_toan (don_hang_id, so_tien, phuong_thuc, trang_thai)
            VALUES (?, ?, 'cod', 'chua_thanh_toan')
        ");
        return $stmt->execute([$orderId, $soTien]);
    }
    
    public function getOrdersByCustomer($userId) {
        $stmt = $this->conn->prepare("
            SELECT * FROM don_hang
            WHERE nguoi_dung_id = ?
            ORDER BY id DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function reduceStock($bienTheId, $soLuong) {
        $stmt = $this->conn->prepare("
            UPDATE bien_the_san_pham
            SET so_luong_ton = so_luong_ton - ?
            WHERE id = ? AND so_luong_ton >= ?
        ");
        return $stmt->execute([$soLuong, $bienTheId, $soLuong]);
    }
    public function getOrderByIdAndCustomer($orderId, $userId) {
        $stmt = $this->conn->prepare("
            SELECT * FROM don_hang
            WHERE id = ? AND nguoi_dung_id = ?
            LIMIT 1
        ");
        $stmt->execute([$orderId, $userId]);
        return $stmt->fetch();
    }
    
    public function getOrderItemsByOrderId($orderId) {
        $stmt = $this->conn->prepare("
            SELECT ctdh.*, btsp.size, btsp.mau_sac, sp.ten_san_pham, sp.hinh_anh
            FROM chi_tiet_don_hang ctdh
            JOIN bien_the_san_pham btsp ON ctdh.bien_the_id = btsp.id
            JOIN san_pham sp ON btsp.san_pham_id = sp.id
            WHERE ctdh.don_hang_id = ?
            ORDER BY ctdh.id DESC
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
    public function getLastOrderByCustomer($userId) {
        $stmt = $this->conn->prepare("
            SELECT dia_chi_nhan, so_dien_thoai_nhan, ghi_chu
            FROM don_hang
            WHERE nguoi_dung_id = ?
            ORDER BY id DESC
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    public function checkStock($bienTheId, $soLuong) {
        $stmt = $this->conn->prepare("
            SELECT so_luong_ton
            FROM bien_the_san_pham
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$bienTheId]);
        $variant = $stmt->fetch();
    
        return $variant && $variant['so_luong_ton'] >= $soLuong;
    }
}