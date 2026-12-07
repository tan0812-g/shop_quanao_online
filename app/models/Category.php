<?php
require_once 'BaseModel.php';

class Category extends BaseModel {
    public function getAll() {
        return $this->conn->query("SELECT * FROM danh_muc ORDER BY id DESC")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM danh_muc WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO danh_muc (ten_danh_muc, mo_ta) VALUES (?, ?)");
        return $stmt->execute([$data['ten_danh_muc'], $data['mo_ta']]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE danh_muc SET ten_danh_muc = ?, mo_ta = ? WHERE id = ?");
        return $stmt->execute([$data['ten_danh_muc'], $data['mo_ta'], $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM danh_muc WHERE id = ?");
        return $stmt->execute([$id]);
    }
}