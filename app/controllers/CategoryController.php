<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Category.php';

class CategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    public function index() {
        requireAdmin();
        $categories = $this->categoryModel->getAll();
        $this->view('admin/categories/index', compact('categories'));
    }

    public function create() {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->categoryModel->create([
                'ten_danh_muc' => $_POST['ten_danh_muc'],
                'mo_ta' => $_POST['mo_ta']
            ]);
            $this->redirect('/shop_quanao_online/public/index.php?url=category/index');
        }
        $this->view('admin/categories/create');
    }

    public function edit($id) {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->categoryModel->update($id, [
                'ten_danh_muc' => $_POST['ten_danh_muc'],
                'mo_ta' => $_POST['mo_ta']
            ]);
            $this->redirect('/shop_quanao_online/public/index.php?url=category/index');
        }

        $category = $this->categoryModel->find($id);
        $this->view('admin/categories/edit', compact('category'));
    }

    public function delete($id) {
        requireAdmin();
        $this->categoryModel->delete($id);
        $this->redirect('/shop_quanao_online/public/index.php?url=category/index');
    }
}