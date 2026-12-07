<?php
require_once 'BaseModel.php';

class Product extends BaseModel {
    public function getAll() {
        $sql = "SELECT sp.*, dm.ten_danh_muc
                FROM san_pham sp
                JOIN danh_muc dm ON sp.danh_muc_id = dm.id
                ORDER BY sp.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getCategories() {
        return $this->conn->query("SELECT * FROM danh_muc ORDER BY id DESC")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM san_pham WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO san_pham (danh_muc_id, ten_san_pham, mo_ta, hinh_anh, trang_thai)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['danh_muc_id'],
            $data['ten_san_pham'],
            $data['mo_ta'],
            $data['hinh_anh'],
            $data['trang_thai']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("
            UPDATE san_pham
            SET danh_muc_id = ?, ten_san_pham = ?, mo_ta = ?, hinh_anh = ?, trang_thai = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['danh_muc_id'],
            $data['ten_san_pham'],
            $data['mo_ta'],
            $data['hinh_anh'],
            $data['trang_thai'],
            $id
        ]);
    }

    public function delete($id) {
        // Kiểm tra tổng tồn kho của tất cả biến thể sản phẩm
        $stmtCheck = $this->conn->prepare("
            SELECT COALESCE(SUM(so_luong_ton), 0) AS tong_ton
            FROM bien_the_san_pham
            WHERE san_pham_id = ?
        ");
        $stmtCheck->execute([$id]);
        $row = $stmtCheck->fetch();
    
        if ($row && $row['tong_ton'] > 0) {
            return false;
        }
    
        $product = $this->find($id);
    
        if ($product && !empty($product['hinh_anh'])) {
            $filePath = __DIR__ . '/../../public/uploads/' . $product['hinh_anh'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
    
        $stmtDeleteVariants = $this->conn->prepare("
            DELETE FROM bien_the_san_pham
            WHERE san_pham_id = ?
        ");
        $stmtDeleteVariants->execute([$id]);
    
        $stmt = $this->conn->prepare("DELETE FROM san_pham WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function getAllForCustomer() {
        $sql = "SELECT sp.*, dm.ten_danh_muc,
                       COALESCE(MIN(btsp.gia), 0) AS gia_min
                FROM san_pham sp
                JOIN danh_muc dm ON sp.danh_muc_id = dm.id
                LEFT JOIN bien_the_san_pham btsp ON btsp.san_pham_id = sp.id
                WHERE sp.trang_thai = 'hien'
                GROUP BY sp.id, dm.ten_danh_muc
                ORDER BY sp.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }
    
    public function getVariantsByProduct($productId) {
        $stmt = $this->conn->prepare("SELECT * FROM bien_the_san_pham WHERE san_pham_id = ? ORDER BY id DESC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }
    
    public function getRelatedProducts($id, $danhMucId) {
        $stmt = $this->conn->prepare("
            SELECT sp.*, COALESCE(MIN(btsp.gia), 0) AS gia_min
            FROM san_pham sp
            LEFT JOIN bien_the_san_pham btsp ON btsp.san_pham_id = sp.id
            WHERE sp.id != ? AND sp.danh_muc_id = ? AND sp.trang_thai = 'hien'
            GROUP BY sp.id
            ORDER BY sp.id DESC
            LIMIT 4
        ");
        $stmt->execute([$id, $danhMucId]);
        return $stmt->fetchAll();
    }
    public function getVariantById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM bien_the_san_pham WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function searchProductsForCustomer($keyword = '', $categoryId = 0) {
        $sql = "
            SELECT sp.*, dm.ten_danh_muc, COALESCE(MIN(btsp.gia), 0) AS gia_min
            FROM san_pham sp
            JOIN danh_muc dm ON sp.danh_muc_id = dm.id
            LEFT JOIN bien_the_san_pham btsp ON btsp.san_pham_id = sp.id
            WHERE sp.trang_thai = 'hien'
        ";
    
        $params = [];
    
        if (!empty($keyword)) {
            $sql .= " AND sp.ten_san_pham LIKE ? ";
            $params[] = '%' . $keyword . '%';
        }
    
        if ($categoryId > 0) {
            $sql .= " AND sp.danh_muc_id = ? ";
            $params[] = $categoryId;
        }
    
        $sql .= " GROUP BY sp.id, dm.ten_danh_muc ORDER BY sp.id DESC ";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function searchInAdmin($keyword = '', $categoryId = 0, $status = '') {
        $sql = "
            SELECT sp.*, dm.ten_danh_muc
            FROM san_pham sp
            JOIN danh_muc dm ON sp.danh_muc_id = dm.id
            WHERE 1=1
        ";
    
        $params = [];
    
        if (!empty($keyword)) {
            $sql .= " AND sp.ten_san_pham LIKE ? ";
            $params[] = '%' . $keyword . '%';
        }
    
        if ($categoryId > 0) {
            $sql .= " AND sp.danh_muc_id = ? ";
            $params[] = $categoryId;
        }
    
        if ($status !== '') {
            $sql .= " AND sp.trang_thai = ? ";
            $params[] = $status;
        }
    
        $sql .= " ORDER BY sp.id DESC ";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}