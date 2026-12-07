<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Variant.php';

class VariantController extends Controller {
    private $variantModel;

    public function __construct() {
        $this->variantModel = new Variant();
    }

    public function index() {
        requireAdmin();
        $variants = $this->variantModel->getAll();
        $this->view('admin/variants/index', compact('variants'));
    }

    public function create() {
        requireAdmin();
        $products = $this->variantModel->getProducts();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->variantModel->create([
                'san_pham_id' => $_POST['san_pham_id'],
                'size' => $_POST['size'],
                'mau_sac' => $_POST['mau_sac'],
                'gia' => $_POST['gia'],
                'so_luong_ton' => $_POST['so_luong_ton'],
                'sku' => $_POST['sku']
            ]);
            $this->redirect('/shop_quanao_online/public/index.php?url=variant/index');
        }

        $this->view('admin/variants/create', compact('products'));
    }

    public function edit($id) {
        requireAdmin();
        $products = $this->variantModel->getProducts();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->variantModel->update($id, [
                'san_pham_id' => $_POST['san_pham_id'],
                'size' => $_POST['size'],
                'mau_sac' => $_POST['mau_sac'],
                'gia' => $_POST['gia'],
                'so_luong_ton' => $_POST['so_luong_ton'],
                'sku' => $_POST['sku']
            ]);
            $this->redirect('/shop_quanao_online/public/index.php?url=variant/index');
        }

        $variant = $this->variantModel->find($id);
        $this->view('admin/variants/edit', compact('variant', 'products'));
    }

    public function delete($id) {
        requireAdmin();
        $this->variantModel->delete($id);
        $this->redirect('/shop_quanao_online/public/index.php?url=variant/index');
    }
}