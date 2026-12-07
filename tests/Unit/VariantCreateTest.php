<?php

use PHPUnit\Framework\TestCase;

/*
|--------------------------------------------------------------------------
| Thiết lập đường dẫn
|--------------------------------------------------------------------------
*/
set_include_path(
    get_include_path()
    . PATH_SEPARATOR . __DIR__ . '/../../app/models'
    . PATH_SEPARATOR . __DIR__ . '/../../app/core'
    . PATH_SEPARATOR . __DIR__ . '/../../app/helpers'
);

require_once __DIR__ . '/../../app/controllers/VariantController.php';


/*
|--------------------------------------------------------------------------
| Variant giả dùng cho Unit Test
|--------------------------------------------------------------------------
| Không kết nối database thật.
|--------------------------------------------------------------------------
*/
class FakeVariantForCreate extends Variant
{
    public $productsToReturn = [];

    public $createCalled = false;

    public $createdData = null;


    public function __construct()
    {
        // Không gọi constructor BaseModel
        // => không kết nối MySQL
    }


    public function getProducts()
    {
        return $this->productsToReturn;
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
| Exception giả lập redirect()
|--------------------------------------------------------------------------
*/
class VariantRedirectException extends Exception
{
}


final class VariantCreateTest extends TestCase
{
    protected function setUp(): void
    {
        $_POST = [];
        $_GET = [];
        $_SESSION = [];

        /*
         * requireAdmin() yêu cầu tài khoản Admin.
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
    | Đưa FakeVariant vào private $variantModel
    |--------------------------------------------------------------------------
    */
    private function injectVariantModel(
        VariantController $controller,
        Variant $fakeVariant
    ): void {

        $reflection = new ReflectionClass(
            VariantController::class
        );

        $property = $reflection->getProperty(
            'variantModel'
        );

        $property->setValue(
            $controller,
            $fakeVariant
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 1
    | Thêm phân loại sản phẩm thành công
    |--------------------------------------------------------------------------
    */
    public function testCreateVariantThanhCong(): void
    {
        $fakeVariant = new FakeVariantForCreate();


        /*
         * Danh sách sản phẩm giả
         */
        $fakeVariant->productsToReturn = [
            [
                'id' => 10,
                'ten_san_pham' => 'Áo Thun Nam'
            ]
        ];


        /*
         * Không chạy constructor thật.
         */
        $controller = $this
            ->getMockBuilder(VariantController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectVariantModel(
            $controller,
            $fakeVariant
        );


        /*
         * Dữ liệu từ form thêm phân loại
         */
        $_POST = [
            'san_pham_id' => '10',
            'size' => 'M',
            'mau_sac' => 'Đen',
            'gia' => '250000',
            'so_luong_ton' => '20',
            'sku' => 'ATN-M-DEN'
        ];


        /*
         * Sau khi tạo phải redirect.
         */
        $controller
            ->expects($this->once())
            ->method('redirect')
            ->with(
                '/shop_quanao_online/public/index.php?url=variant/index'
            )
            ->willReturnCallback(
                function () {
                    throw new VariantRedirectException();
                }
            );


        /*
         * Sau redirect không chạy view.
         */
        $controller
            ->expects($this->never())
            ->method('view');


        try {

            /*
             * GỌI TRỰC TIẾP FUNCTION THẬT
             */
            $controller->create();

        } catch (VariantRedirectException $e) {

            // Redirect đúng => dừng request giả lập
        }


        /*
         * Kiểm tra Model create() đã được gọi
         */
        $this->assertTrue(
            $fakeVariant->createCalled
        );


        /*
         * Kiểm tra san_pham_id
         */
        $this->assertEquals(
            '10',
            $fakeVariant->createdData['san_pham_id']
        );


        /*
         * Kiểm tra Size
         */
        $this->assertEquals(
            'M',
            $fakeVariant->createdData['size']
        );


        /*
         * Kiểm tra màu sắc
         */
        $this->assertEquals(
            'Đen',
            $fakeVariant->createdData['mau_sac']
        );


        /*
         * Kiểm tra giá
         */
        $this->assertEquals(
            '250000',
            $fakeVariant->createdData['gia']
        );


        /*
         * Kiểm tra tồn kho
         */
        $this->assertEquals(
            '20',
            $fakeVariant->createdData['so_luong_ton']
        );


        /*
         * Kiểm tra SKU
         */
        $this->assertEquals(
            'ATN-M-DEN',
            $fakeVariant->createdData['sku']
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 2
    | Kiểm tra toàn bộ dữ liệu được truyền nguyên vẹn xuống Model
    |--------------------------------------------------------------------------
    */
    public function testVariantTruyenDungDuLieuXuongModel(): void
    {
        $fakeVariant = new FakeVariantForCreate();

        $fakeVariant->productsToReturn = [];


        $controller = $this
            ->getMockBuilder(VariantController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectVariantModel(
            $controller,
            $fakeVariant
        );


        $_POST = [
            'san_pham_id' => '25',
            'size' => 'XL',
            'mau_sac' => 'Trắng',
            'gia' => '399000',
            'so_luong_ton' => '50',
            'sku' => 'TEST-XL-TRANG'
        ];


        $controller
            ->expects($this->once())
            ->method('redirect')
            ->willReturnCallback(
                function () {
                    throw new VariantRedirectException();
                }
            );


        $controller
            ->expects($this->never())
            ->method('view');


        try {

            $controller->create();

        } catch (VariantRedirectException $e) {

        }


        /*
         * So sánh toàn bộ mảng một lần.
         */
        $this->assertEquals(
            [
                'san_pham_id' => '25',
                'size' => 'XL',
                'mau_sac' => 'Trắng',
                'gia' => '399000',
                'so_luong_ton' => '50',
                'sku' => 'TEST-XL-TRANG'
            ],
            $fakeVariant->createdData
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 3
    | GET: mở form thêm phân loại
    |--------------------------------------------------------------------------
    */
    public function testCreateGetHienThiDanhSachSanPham(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';


        $fakeVariant = new FakeVariantForCreate();


        $fakeVariant->productsToReturn = [
            [
                'id' => 1,
                'ten_san_pham' => 'Áo Polo'
            ],
            [
                'id' => 2,
                'ten_san_pham' => 'Quần Jeans'
            ]
        ];


        $controller = $this
            ->getMockBuilder(VariantController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectVariantModel(
            $controller,
            $fakeVariant
        );


        /*
         * GET không được redirect.
         */
        $controller
            ->expects($this->never())
            ->method('redirect');


        /*
         * Phải mở đúng View và truyền products.
         */
        $controller
            ->expects($this->once())
            ->method('view')
            ->with(
                'admin/variants/create',

                $this->callback(
                    function ($data) {

                        return isset($data['products'])
                            && count($data['products']) === 2
                            && $data['products'][0]['ten_san_pham']
                                === 'Áo Polo'
                            && $data['products'][1]['ten_san_pham']
                                === 'Quần Jeans';
                    }
                )
            );


        $controller->create();


        /*
         * GET không được thêm phân loại.
         */
        $this->assertFalse(
            $fakeVariant->createCalled
        );
    }
}
