<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../helpers/auth_helper.php';
require_once __DIR__ . '/../models/Product.php';

class ProductController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function index() {
        requireAdmin();

        $keyword = trim($_GET['keyword'] ?? '');
        $categoryId = (int)($_GET['category_id'] ?? 0);
        $status = trim($_GET['status'] ?? '');

        $products = $this->productModel->searchInAdmin($keyword, $categoryId, $status);
        $categories = $this->productModel->getCategories();

        $this->view('admin/products/index', compact(
            'products',
            'categories',
            'keyword',
            'categoryId',
            'status'
        ));
    }

    public function create() {
        requireAdmin();
        $categories = $this->productModel->getCategories();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fileName = $this->handleUpload();

            $this->productModel->create([
                'danh_muc_id'   => $_POST['danh_muc_id'] ?? null,
                'ten_san_pham'  => $_POST['ten_san_pham'] ?? '',
                'mo_ta'         => $_POST['mo_ta'] ?? '',
                'hinh_anh'      => $fileName,
                'trang_thai'    => $_POST['trang_thai'] ?? 'hien'
            ]);

            $this->redirect('/shop_quanao_online/public/index.php?url=product/index');
        }

        $this->view('admin/products/create', compact('categories'));
    }

    public function edit($id) {
        requireAdmin();
        $categories = $this->productModel->getCategories();
        $product = $this->productModel->find($id);

        if (!$product) {
            die('Sản phẩm không tồn tại');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fileName = $product['hinh_anh'];

            if (isset($_FILES['hinh_anh']) && !empty($_FILES['hinh_anh']['name'])) {
                $newFile = $this->handleUpload();

                if (!empty($newFile)) {
                    if (!empty($product['hinh_anh'])) {
                        $oldPath = __DIR__ . '/../../public/uploads/' . $product['hinh_anh'];
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $fileName = $newFile;
                }
            }

            $this->productModel->update($id, [
                'danh_muc_id'   => $_POST['danh_muc_id'] ?? null,
                'ten_san_pham'  => $_POST['ten_san_pham'] ?? '',
                'mo_ta'         => $_POST['mo_ta'] ?? '',
                'hinh_anh'      => $fileName,
                'trang_thai'    => $_POST['trang_thai'] ?? 'hien'
            ]);

            $this->redirect('/shop_quanao_online/public/index.php?url=product/index');
        }

        $this->view('admin/products/edit', compact('product', 'categories'));
    }

    // public function delete($id) {
    //     requireAdmin();
    //     $this->productModel->delete($id);
    //     $this->redirect('/shop_quanao_online/public/index.php?url=product/index');
    // }
    public function delete($id) {
        requireAdmin();
    
        $ok = $this->productModel->delete($id);
    
        if (!$ok) {
            echo "
            <script>
                alert('Không thể xoá sản phẩm vì tồn kho vẫn còn!');
                window.history.back();
            </script>
            ";
            exit;
        }
    
        echo "
        <script>
            alert('Xoá sản phẩm thành công!');
            window.location.href='/shop_quanao_online/public/index.php?url=product/index';
        </script>
        ";
        exit;
    }
    private function handleUpload() {
        if (!isset($_FILES['hinh_anh'])) {
            return '';
        }

        if ($_FILES['hinh_anh']['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        $uploadDir = __DIR__ . '/../../public/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $originalName = basename($_FILES['hinh_anh']['name']);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($extension, $allowed)) {
            die('Chỉ cho phép file jpg, jpeg, png, gif, webp');
        }

        $newFileName = time() . '_' . preg_replace('/[^A-Za-z0-9_\.-]/', '_', $originalName);
        $targetPath = $uploadDir . $newFileName;

        if (move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $targetPath)) {
            return $newFileName;
        }

        die('Upload ảnh thất bại. Kiểm tra thư mục public/uploads');
    }
}