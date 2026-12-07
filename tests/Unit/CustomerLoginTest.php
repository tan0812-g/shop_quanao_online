<?php

use PHPUnit\Framework\TestCase;

/*
|--------------------------------------------------------------------------
| Cho PHP tìm được BaseModel.php
|--------------------------------------------------------------------------
*/
set_include_path(
    get_include_path()
    . PATH_SEPARATOR . __DIR__ . '/../../app/models'
    . PATH_SEPARATOR . __DIR__ . '/../../app/core'
);

/*
|--------------------------------------------------------------------------
| Nạp Controller thật của project
|--------------------------------------------------------------------------
*/
require_once __DIR__ . '/../../app/controllers/CustomerAuthController.php';


/*
|--------------------------------------------------------------------------
| User giả dùng cho Unit Test
|--------------------------------------------------------------------------
| Không kết nối MySQL thật.
| Test tự quy định findByEmail() trả về tài khoản nào.
|--------------------------------------------------------------------------
*/
class FakeUserForLogin extends User
{
    public $userToReturn = null;
    public $emailReceived = null;

    /*
     * Không gọi constructor của BaseModel
     * => không kết nối database.
     */
    public function __construct()
    {
    }

    public function findByEmail($email)
    {
        $this->emailReceived = $email;

        return $this->userToReturn;
    }
}


final class CustomerLoginTest extends TestCase
{
    /*
    |--------------------------------------------------------------------------
    | Chạy trước mỗi test
    |--------------------------------------------------------------------------
    */
    protected function setUp(): void
    {
        $_POST = [];
        $_GET = [];
        $_SESSION = [];

        $_SERVER['REQUEST_METHOD'] = 'POST';
    }


    /*
    |--------------------------------------------------------------------------
    | Hàm hỗ trợ: đưa FakeUser vào private $userModel
    |--------------------------------------------------------------------------
    */
    private function injectUserModel(
        CustomerAuthController $controller,
        User $fakeUser
    ): void {
        $reflection = new ReflectionClass(CustomerAuthController::class);

        $property = $reflection->getProperty('userModel');

        $property->setValue($controller, $fakeUser);
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 1
    | Đăng nhập đúng email + đúng mật khẩu + đúng role khách hàng
    |--------------------------------------------------------------------------
    */
    public function testLoginThanhCong(): void
    {
        $fakeUser = new FakeUserForLogin();

        $fakeUser->userToReturn = [
            'id' => 1,
            'ho_ten' => 'Nguyen Manh Tan',
            'email' => 'a@gmail.com',
            'mat_khau' => '123456',
            'vai_tro' => 'khach_hang'
        ];


        /*
         * Tạo Controller nhưng KHÔNG chạy constructor thật.
         * Đồng thời giả lập view() và redirect().
         */
        $controller = $this
            ->getMockBuilder(CustomerAuthController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectUserModel(
            $controller,
            $fakeUser
        );


        $_POST = [
            'email' => 'a@gmail.com',
            'mat_khau' => '123456'
        ];


        /*
         * Khi đăng nhập đúng:
         * phải redirect tới customer/home.
         */
        $controller
            ->expects($this->once())
            ->method('redirect')
            ->with(
                '/shop_quanao_online/public/index.php?url=customer/home'
            );


        /*
         * Khi thành công thì không được hiện form lỗi.
         */
        $controller
            ->expects($this->never())
            ->method('view');


        /*
         * GỌI TRỰC TIẾP FUNCTION THẬT
         */
        $controller->login();


        /*
         * Kiểm tra Model nhận đúng email
         */
        $this->assertEquals(
            'a@gmail.com',
            $fakeUser->emailReceived
        );


        /*
         * Kiểm tra session customer được tạo
         */
        $this->assertArrayHasKey(
            'customer',
            $_SESSION
        );


        /*
         * Kiểm tra đúng email được lưu trong session
         */
        $this->assertEquals(
            'a@gmail.com',
            $_SESSION['customer']['email']
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 2
    | Đăng nhập sai mật khẩu
    |--------------------------------------------------------------------------
    */
    public function testLoginSaiMatKhau(): void
    {
        $fakeUser = new FakeUserForLogin();

        $fakeUser->userToReturn = [
            'id' => 1,
            'ho_ten' => 'Nguyen Manh Tan',
            'email' => 'a@gmail.com',
            'mat_khau' => '123456',
            'vai_tro' => 'khach_hang'
        ];


        $controller = $this
            ->getMockBuilder(CustomerAuthController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectUserModel(
            $controller,
            $fakeUser
        );


        $_POST = [
            'email' => 'a@gmail.com',
            'mat_khau' => '999999'
        ];


        /*
         * Sai mật khẩu => không redirect.
         */
        $controller
            ->expects($this->never())
            ->method('redirect');


        /*
         * Phải trả về thông báo lỗi.
         */
        $controller
            ->expects($this->once())
            ->method('view')
            ->with(
                'customer/login',
                $this->callback(function ($data) {
                    return isset($data['error'])
                        && $data['error'] === 'Sai email hoặc mật khẩu';
                })
            );


        $controller->login();


        /*
         * Không được tạo session customer.
         */
        $this->assertArrayNotHasKey(
            'customer',
            $_SESSION
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 3
    | Dùng tài khoản Admin đăng nhập vào trang Customer
    |--------------------------------------------------------------------------
    */
    public function testAdminKhongDuocDangNhapTrangCustomer(): void
    {
        $fakeUser = new FakeUserForLogin();

        $fakeUser->userToReturn = [
            'id' => 2,
            'ho_ten' => 'Admin',
            'email' => 'admin@gmail.com',
            'mat_khau' => '123456',
            'vai_tro' => 'admin'
        ];


        $controller = $this
            ->getMockBuilder(CustomerAuthController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectUserModel(
            $controller,
            $fakeUser
        );


        $_POST = [
            'email' => 'admin@gmail.com',
            'mat_khau' => '123456'
        ];


        $controller
            ->expects($this->never())
            ->method('redirect');


        $controller
            ->expects($this->once())
            ->method('view')
            ->with(
                'customer/login',
                $this->callback(function ($data) {
                    return isset($data['error'])
                        && $data['error'] === 'Sai email hoặc mật khẩu';
                })
            );


        $controller->login();


        $this->assertArrayNotHasKey(
            'customer',
            $_SESSION
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 4
    | Email không tồn tại
    |--------------------------------------------------------------------------
    */
    public function testEmailKhongTonTai(): void
    {
        $fakeUser = new FakeUserForLogin();

        /*
         * findByEmail() không tìm thấy tài khoản
         */
        $fakeUser->userToReturn = false;


        $controller = $this
            ->getMockBuilder(CustomerAuthController::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['view', 'redirect'])
            ->getMock();


        $this->injectUserModel(
            $controller,
            $fakeUser
        );


        $_POST = [
            'email' => 'khongtontai@gmail.com',
            'mat_khau' => '123456'
        ];


        $controller
            ->expects($this->never())
            ->method('redirect');


        $controller
            ->expects($this->once())
            ->method('view')
            ->with(
                'customer/login',
                $this->callback(function ($data) {
                    return isset($data['error'])
                        && $data['error'] === 'Sai email hoặc mật khẩu';
                })
            );


        $controller->login();


        $this->assertArrayNotHasKey(
            'customer',
            $_SESSION
        );
    }
}
