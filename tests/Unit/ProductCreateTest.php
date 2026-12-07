<?php

use PHPUnit\Framework\TestCase;

/*
|--------------------------------------------------------------------------
| Thiết lập đường dẫn để require các file trong project
|--------------------------------------------------------------------------
*/
set_include_path(
    get_include_path()
    . PATH_SEPARATOR . __DIR__ . '/../../app/models'
    . PATH_SEPARATOR . __DIR__ . '/../../app/core'
    . PATH_SEPARATOR . __DIR__ . '/../../app/helpers'
);

require_once __DIR__ . '/../../app/controllers/ProductController.php';


/*
|--------------------------------------------------------------------------
| Product giả
|--------------------------------------------------------------------------
| Không kết nối MySQL thật.
|--------------------------------------------------------------------------
*/
class FakeProductForCreate extends Product
{
    public $categoriesToReturn = [];

    public $createCalled = false;

    public $createdData = null;


    public function __construct()
    {
        // Không gọi constructor BaseModel
        // => không kết nối database
    }


    public function getCategories()
    {
        return $this->categoriesToReturn;
    }


    public function create($data)
    {
        $this->createCalled = true;

        $this->createdData = $data;

        return true;
    }
}


/*
|--------------------------------------------------------------------------
| Exception giả lập việc redirect() kết thúc request
|--------------------------------------------------------------------------
*/
class ProductRedirectException extends Exception
{
}


final class ProductCreateTest extends TestCase
{
    protected function setUp(): void
    {
        $_POST = [];
        $_GET = [];
        $_FILES = [];
        $_SESSION = [];

        /*
         * requireAdmin() cần session này.
         */
        $_SESSION['user'] = [
            'id' => 1,
            'email' => 'admin@gmail.com',
            'vai_tro' => 'admin'
        ];

        $_SERVER['REQUEST_METHOD'] = 'POST';
    }


    /*
    |--------------------------------------------------------------------------
    | Đưa FakeProduct vào private $productModel
    |--------------------------------------------------------------------------
    */
    private function injectProductModel(
        ProductController $controller,
        Product $fakeProduct
    ): void {

        $reflection = new ReflectionClass(
            ProductController::class
        );

        $property = $reflection->getProperty(
            'productModel'
        );

        $property->setAccessible(true);

        $property->setValue(
            $controller,
            $fakeProduct
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 1
    | Thêm sản phẩm hợp lệ
    |--------------------------------------------------------------------------
    */
    public function testCreateProductThanhCong(): void
    {
        $fakeProduct = new FakeProductForCreate();

        $fakeProduct->categoriesToReturn = [
            [
                'id' => 1,
                'ten_danh_muc' => 'Áo Nam'
            ]
        ];


        /*
         * Tạo controller nhưng không chạy constructor thật.
         */
        $controller = $this
            ->getMockBuilder(ProductController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectProductModel(
            $controller,
            $fakeProduct
        );


        /*
         * Dữ liệu giống form thêm sản phẩm.
         */
        $_POST = [
            'danh_muc_id' => '1',
            'ten_san_pham' => 'Áo Thun Test PHPUnit',
            'mo_ta' => 'Sản phẩm dùng để kiểm thử Unit Test',
            'trang_thai' => 'hien'
        ];


        /*
         * Không truyền $_FILES.
         *
         * handleUpload() sẽ tự trả về:                                                     
         * ''
         */


        /*
         * Sau khi create thành công phải redirect.
         */
        $controller
            ->expects($this->once())
            ->method('redirect')
            ->with(
                '/shop_quanao_online/public/index.php?url=product/index'
            )
            ->willReturnCallback(
                function () {
                    throw new ProductRedirectException();
                }
            );


        /*
         * Vì redirect thành công sẽ dừng request,
         * view phía cuối không được chạy.
         */
        $controller
            ->expects($this->never())
            ->method('view');


        try {

            /*
             * GỌI TRỰC TIẾP FUNCTION THẬT
             */
            $controller->create();

        } catch (ProductRedirectException $e) {

            // Redirect đúng => dừng request giả lập

        }


        /*
         * Kiểm tra productModel->create() đã được gọi
         */
        $this->assertTrue(
            $fakeProduct->createCalled
        );


        /*
         * Kiểm tra danh mục
         */
        $this->assertEquals(
            '1',
            $fakeProduct->createdData['danh_muc_id']
        );


        /*
         * Kiểm tra tên sản phẩm
         */
        $this->assertEquals(
            'Áo Thun Test PHPUnit',
            $fakeProduct->createdData['ten_san_pham']
        );


        /*
         * Kiểm tra mô tả
         */
        $this->assertEquals(
            'Sản phẩm dùng để kiểm thử Unit Test',
            $fakeProduct->createdData['mo_ta']
        );


        /*
         * Vì không upload ảnh nên phải là chuỗi rỗng.
         */
        $this->assertEquals(
            '',
            $fakeProduct->createdData['hinh_anh']
        );


        /*
         * Kiểm tra trạng thái
         */
        $this->assertEquals(
            'hien',
            $fakeProduct->createdData['trang_thai']
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 2
    | Không truyền trạng thái
    | Controller phải tự dùng trạng thái mặc định "hien"
    |--------------------------------------------------------------------------
    */
    public function testCreateProductTrangThaiMacDinh(): void
    {
        $fakeProduct = new FakeProductForCreate();

        $fakeProduct->categoriesToReturn = [];


        $controller = $this
            ->getMockBuilder(ProductController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectProductModel(
            $controller,
            $fakeProduct
        );


        $_POST = [
            'danh_muc_id' => '2',
            'ten_san_pham' => 'Sản phẩm mặc định',
            'mo_ta' => 'Test trạng thái mặc định'

            /*
             * Cố tình KHÔNG truyền trang_thai
             */
        ];


        $controller
            ->expects($this->once())
            ->method('redirect')
            ->willReturnCallback(
                function () {
                    throw new ProductRedirectException();
                }
            );


        $controller
            ->expects($this->never())
            ->method('view');


        try {

            $controller->create();

        } catch (ProductRedirectException $e) {

        }


        /*
         * Controller có:
         *
         * $_POST['trang_thai'] ?? 'hien'
         *
         * nên phải nhận "hien".
         */
        $this->assertEquals(
            'hien',
            $fakeProduct->createdData['trang_thai']
        );


        $this->assertTrue(
            $fakeProduct->createCalled
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 3
    | Kiểm tra trang thêm sản phẩm bằng GET
    |--------------------------------------------------------------------------
    */
    public function testCreateGetHienThiDanhMuc(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';


        $fakeProduct = new FakeProductForCreate();

        $fakeProduct->categoriesToReturn = [
            [
                'id' => 1,
                'ten_danh_muc' => 'Áo Nam'
            ],
            [
                'id' => 2,
                'ten_danh_muc' => 'Quần Nam'
            ]
        ];


        $controller = $this
            ->getMockBuilder(ProductController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectProductModel(
            $controller,
            $fakeProduct
        );


        /*
         * GET thì không tạo sản phẩm.
         */
        $controller
            ->expects($this->never())
            ->method('redirect');


        /*
         * Phải hiển thị form create
         * và truyền categories sang View.
         */
        $controller
            ->expects($this->once())
            ->method('view')
            ->with(
                'admin/products/create',

                $this->callback(
                    function ($data) {

                        return isset($data['categories'])
                            && count($data['categories']) === 2
                            && $data['categories'][0]['ten_danh_muc']
                                === 'Áo Nam';
                    }
                )
            );


        $controller->create();


        /*
         * GET không được gọi Model create()
         */
        $this->assertFalse(
            $fakeProduct->createCalled
        );
    }
}
