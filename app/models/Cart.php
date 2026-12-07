<?php
require_once 'BaseModel.php';

class Cart extends BaseModel {
    public function getCartByUser($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM gio_hang WHERE nguoi_dung_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function findCart($id) {
        $stmt = $this->conn->prepare("SELECT * FROM gio_hang WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createCart($userId) {
        $stmt = $this->conn->prepare("INSERT INTO gio_hang (nguoi_dung_id, tong_tien) VALUES (?, 0)");
        $stmt->execute([$userId]);
        return $this->conn->lastInsertId();
    }

    public function getCartItems($cartId) {
        $stmt = $this->conn->prepare("
            SELECT ctgh.*, btsp.size, btsp.mau_sac, sp.ten_san_pham, sp.hinh_anh
            FROM chi_tiet_gio_hang ctgh
            JOIN bien_the_san_pham btsp ON ctgh.bien_the_id = btsp.id
            JOIN san_pham sp ON btsp.san_pham_id = sp.id
            WHERE ctgh.gio_hang_id = ?
            ORDER BY ctgh.id DESC
        ");
        $stmt->execute([$cartId]);
        return $stmt->fetchAll();
    }

    public function findCartItem($cartId, $bienTheId) {
        $stmt = $this->conn->prepare("
            SELECT * FROM chi_tiet_gio_hang
            WHERE gio_hang_id = ? AND bien_the_id = ?
            LIMIT 1
        ");
        $stmt->execute([$cartId, $bienTheId]);
        return $stmt->fetch();
    }

    public function addToCart($cartId, $bienTheId, $soLuong, $donGia) {
        $existing = $this->findCartItem($cartId, $bienTheId);

        if ($existing) {
            $newQty = $existing['so_luong'] + $soLuong;
            $stmt = $this->conn->prepare("
                UPDATE chi_tiet_gio_hang
                SET so_luong = ?, don_gia = ?
                WHERE id = ?
            ");
            return $stmt->execute([$newQty, $donGia, $existing['id']]);
        }

        $stmt = $this->conn->prepare("
            INSERT INTO chi_tiet_gio_hang (gio_hang_id, bien_the_id, so_luong, don_gia)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$cartId, $bienTheId, $soLuong, $donGia]);
    }

    public function updateCartItem($id, $soLuong) {
        $stmt = $this->conn->prepare("UPDATE chi_tiet_gio_hang SET so_luong = ? WHERE id = ?");
        return $stmt->execute([$soLuong, $id]);
    }

    public function deleteCartItem($id) {
        $stmt = $this->conn->prepare("DELETE FROM chi_tiet_gio_hang WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateCartTotal($cartId) {
        $stmt = $this->conn->prepare("
            SELECT COALESCE(SUM(so_luong * don_gia), 0) AS tong
            FROM chi_tiet_gio_hang
            WHERE gio_hang_id = ?
        ");
        $stmt->execute([$cartId]);
        $row = $stmt->fetch();

        $stmt2 = $this->conn->prepare("UPDATE gio_hang SET tong_tien = ? WHERE id = ?");
        return $stmt2->execute([$row['tong'], $cartId]);
    }

    public function clearCart($cartId) {
        $stmt = $this->conn->prepare("DELETE FROM chi_tiet_gio_hang WHERE gio_hang_id = ?");
        return $stmt->execute([$cartId]);
    }

    public function resetCartTotal($cartId) {
        $stmt = $this->conn->prepare("UPDATE gio_hang SET tong_tien = 0 WHERE id = ?");
        return $stmt->execute([$cartId]);
    }
}