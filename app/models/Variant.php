<?php
require_once 'BaseModel.php';

class Variant extends BaseModel {
    public function getAll() {
        $sql = "SELECT btsp.*, sp.ten_san_pham
                FROM bien_the_san_pham btsp
                JOIN san_pham sp ON btsp.san_pham_id = sp.id
                ORDER BY btsp.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getProducts() {
        return $this->conn->query("SELECT id, ten_san_pham FROM san_pham ORDER BY id DESC")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM bien_the_san_pham WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO bien_the_san_pham (san_pham_id, size, mau_sac, gia, so_luong_ton, sku) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['san_pham_id'],
            $data['size'],
            $data['mau_sac'],
            $data['gia'],
            $data['so_luong_ton'],
            $data['sku']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE bien_the_san_pham SET san_pham_id = ?, size = ?, mau_sac = ?, gia = ?, so_luong_ton = ?, sku = ? WHERE id = ?");
        return $stmt->execute([
            $data['san_pham_id'],
            $data['size'],
            $data['mau_sac'],
            $data['gia'],
            $data['so_luong_ton'],
            $data['sku'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM bien_the_san_pham WHERE id = ?");
        return $stmt->execute([$id]);
    }
}