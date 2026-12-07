<?php
require_once 'BaseModel.php';

class User extends BaseModel {
    public function findByEmail($email) {
        $sql = "SELECT * FROM nguoi_dung WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function createCustomer($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO nguoi_dung (ho_ten, email, mat_khau, so_dien_thoai, dia_chi, vai_tro, trang_thai)
            VALUES (?, ?, ?, ?, ?, 'khach_hang', 'hoat_dong')
        ");
        return $stmt->execute([
            $data['ho_ten'],
            $data['email'],
            $data['mat_khau'],
            $data['so_dien_thoai'],
            $data['dia_chi']
        ]);
    }

    public function findCustomerById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_dung WHERE id = ? AND vai_tro = 'khach_hang' LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}