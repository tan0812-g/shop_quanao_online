<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';

class CustomerController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function home() {
        $keyword = trim($_GET['keyword'] ?? '');
        $categoryId = (int)($_GET['category_id'] ?? 0);
    
        $products = $this->productModel->searchProductsForCustomer($keyword, $categoryId);
        $categories = $this->productModel->getCategories();
    
        $this->view('customer/home', compact('products', 'categories', 'keyword', 'categoryId'));
    }

    public function detail($id) {
        $product = $this->productModel->find($id);

        if (!$product) {
            die('Sản phẩm không tồn tại');
        }

        $variants = $this->productModel->getVariantsByProduct($id);
        $relatedProducts = $this->productModel->getRelatedProducts($id, $product['danh_muc_id']);

        $this->view('customer/detail', compact('product', 'variants', 'relatedProducts'));
    }
}