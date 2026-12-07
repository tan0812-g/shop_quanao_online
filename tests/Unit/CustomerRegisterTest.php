<?php

use PHPUnit\Framework\TestCase;

set_include_path(
    get_include_path()
    . PATH_SEPARATOR . __DIR__ . '/../../app/models'
    . PATH_SEPARATOR . __DIR__ . '/../../app/core'
);

require_once __DIR__ . '/../../app/controllers/CustomerAuthController.php';


/*
|--------------------------------------------------------------------------
| Model giả cho Function register()
|--------------------------------------------------------------------------
*/
class FakeUserForRegister extends User
{
    public $userToReturn = false;

    public $emailReceived = null;

    public $createdData = null;

    public $createCalled = false;


    public function __construct()
    {
        // Không kết nối database thật
    }


    public function findByEmail($email)
    {
        $this->emailReceived = $email;

        return $this->userToReturn;
    }


    public function createCustomer($data)
    {
        $this->createCalled = true;

        $this->createdData = $data;

        return true;
    }
}


/*
|--------------------------------------------------------------------------
| Exception dùng để dừng chương trình khi redirect
|--------------------------------------------------------------------------
| Trong website thật redirect thường kết thúc request.
| Khi test, ta giả lập hành vi đó bằng Exception.
|--------------------------------------------------------------------------
*/
class RegisterRedirectException extends Exception
{
}


final class CustomerRegisterTest extends TestCase
{
    protected function setUp(): void
    {
        $_POST = [];
        $_GET = [];
        $_SESSION = [];

        $_SERVER['REQUEST_METHOD'] = 'POST';
    }


    /*
    |--------------------------------------------------------------------------
    | Đưa FakeUser vào private $userModel
    |--------------------------------------------------------------------------
    */
    private function injectUserModel(
        CustomerAuthController $controller,
        User $fakeUser
    ): void {

        $reflection = new ReflectionClass(
            CustomerAuthController::class
        );

        $property = $reflection->getProperty(
            'userModel'
        );

        $property->setValue(
            $controller,
            $fakeUser
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 1
    | Đăng ký tài khoản mới thành công
    |--------------------------------------------------------------------------
    */
    public function testRegisterThanhCong(): void
    {
        $fakeUser = new FakeUserForRegister();

        /*
         * Email chưa tồn tại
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
            'ho_ten' => 'Nguyen Manh Tan',
            'email' => 'newuser@gmail.com',
            'mat_khau' => '123456',
            'so_dien_thoai' => '0123456789',
            'dia_chi' => 'Ha Noi'
        ];


        /*
         * Đăng ký thành công:
         * không hiển thị lỗi.
         */
        $controller
            ->expects($this->never())
            ->method('view');


        /*
         * Phải redirect tới trang login.
         */
        $controller
            ->expects($this->once())
            ->method('redirect')
            ->with(
                '/shop_quanao_online/public/index.php?url=customerauth/login'
            )
            ->willReturnCallback(
                function () {
                    throw new RegisterRedirectException();
                }
            );


        try {

            /*
             * GỌI TRỰC TIẾP FUNCTION register()
             */
            $controller->register();

        } catch (RegisterRedirectException $e) {

            // Redirect thành công → dừng request giả lập

        }


        /*
         * Kiểm tra findByEmail nhận đúng email
         */
        $this->assertEquals(
            'newuser@gmail.com',
            $fakeUser->emailReceived
        );


        /*
         * Kiểm tra createCustomer() đã được gọi
         */
        $this->assertTrue(
            $fakeUser->createCalled
        );


        /*
         * Kiểm tra dữ liệu truyền xuống Model
         */
        $this->assertEquals(
            'Nguyen Manh Tan',
            $fakeUser->createdData['ho_ten']
        );


        $this->assertEquals(
            'newuser@gmail.com',
            $fakeUser->createdData['email']
        );


        $this->assertEquals(
            '123456',
            $fakeUser->createdData['mat_khau']
        );


        $this->assertEquals(
            '0123456789',
            $fakeUser->createdData['so_dien_thoai']
        );


        $this->assertEquals(
            'Ha Noi',
            $fakeUser->createdData['dia_chi']
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 2
    | Email đã tồn tại
    |--------------------------------------------------------------------------
    */
    public function testRegisterEmailDaTonTai(): void
    {
        $fakeUser = new FakeUserForRegister();


        /*
         * Giả lập DB đã có email
         */
        $fakeUser->userToReturn = [
            'id' => 1,
            'email' => 'a@gmail.com',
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
            'ho_ten' => 'Test User',
            'email' => 'a@gmail.com',
            'mat_khau' => '123456',
            'so_dien_thoai' => '0123456789',
            'dia_chi' => 'Ha Noi'
        ];


        /*
         * Email tồn tại → không được redirect
         */
        $controller
            ->expects($this->never())
            ->method('redirect');


        /*
         * Phải hiện đúng thông báo lỗi
         */
        $controller
            ->expects($this->once())
            ->method('view')
            ->with(
                'customer/register',

                $this->callback(
                    function ($data) {

                        return isset($data['error'])
                            && $data['error']
                            === 'Email đã tồn tại';
                    }
                )
            );


        $controller->register();


        /*
         * Không được thêm tài khoản mới
         */
        $this->assertFalse(
            $fakeUser->createCalled
        );


        $this->assertEquals(
            'a@gmail.com',
            $fakeUser->emailReceived
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 3
    | Kiểm tra trim dữ liệu trước khi lưu
    |--------------------------------------------------------------------------
    */
    public function testRegisterTuDongTrimDuLieu(): void
    {
        $fakeUser = new FakeUserForRegister();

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


        /*
         * Cố tình thêm khoảng trắng
         */
        $_POST = [
            'ho_ten' => '   Nguyen Manh Tan   ',
            'email' => '   testtrim@gmail.com   ',
            'mat_khau' => '   123456   ',
            'so_dien_thoai' => '   0123456789   ',
            'dia_chi' => '   Ha Noi   '
        ];


        $controller
            ->expects($this->never())
            ->method('view');


        $controller
            ->expects($this->once())
            ->method('redirect')
            ->willReturnCallback(
                function () {
                    throw new RegisterRedirectException();
                }
            );


        try {

            $controller->register();

        } catch (RegisterRedirectException $e) {

        }


        /*
         * Sau trim không còn khoảng trắng thừa
         */
        $this->assertEquals(
            'Nguyen Manh Tan',
            $fakeUser->createdData['ho_ten']
        );


        $this->assertEquals(
            'testtrim@gmail.com',
            $fakeUser->createdData['email']
        );


        $this->assertEquals(
            '123456',
            $fakeUser->createdData['mat_khau']
        );


        $this->assertEquals(
            '0123456789',
            $fakeUser->createdData['so_dien_thoai']
        );


        $this->assertEquals(
            'Ha Noi',
            $fakeUser->createdData['dia_chi']
        );
    }
}
