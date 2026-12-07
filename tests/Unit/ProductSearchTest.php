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
);

require_once __DIR__ . '/../../app/models/Product.php';


/*
|--------------------------------------------------------------------------
| Statement giả
|--------------------------------------------------------------------------
| Thay cho PDOStatement thật.
|--------------------------------------------------------------------------
*/
class FakeStatementForSearch
{
    public array $executedParams = [];

    public array $rowsToReturn = [];


    public function __construct(array $rowsToReturn = [])
    {
        $this->rowsToReturn = $rowsToReturn;
    }


    public function execute($params = [])
    {
        $this->executedParams = $params;

        return true;
    }


    public function fetchAll()
    {
        return $this->rowsToReturn;
    }
}


/*
|--------------------------------------------------------------------------
| Connection giả
|--------------------------------------------------------------------------
| Thay cho PDO/database thật.
|--------------------------------------------------------------------------
*/
class FakeConnectionForSearch
{
    public string $preparedSql = '';

    public ?FakeStatementForSearch $statement = null;

    public array $rowsToReturn = [];

    public int $prepareCalled = 0;


    public function prepare($sql)
    {
        $this->prepareCalled++;

        $this->preparedSql = $sql;

        $this->statement = new FakeStatementForSearch(
            $this->rowsToReturn
        );

        return $this->statement;
    }
}


final class ProductSearchTest extends TestCase
{
    /*
    |--------------------------------------------------------------------------
    | Tạo Product nhưng không chạy constructor thật
    |--------------------------------------------------------------------------
    |
    | Constructor BaseModel bình thường sẽ kết nối DB.
    | Unit Test không cần DB thật.
    |
    */
    private function createProductWithFakeConnection(
        FakeConnectionForSearch $fakeConnection
    ): Product {

        $reflection = new ReflectionClass(Product::class);

        /*
         * Tạo object mà không gọi __construct()
         */
        $product = $reflection->newInstanceWithoutConstructor();


        /*
         * Gán Connection giả vào protected $conn
         */
        $baseReflection = new ReflectionClass(BaseModel::class);

        $property = $baseReflection->getProperty('conn');

        $property->setValue(
            $product,
            $fakeConnection
        );


        return $product;
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 1
    | Không truyền điều kiện tìm kiếm
    |--------------------------------------------------------------------------
    */
    public function testSearchKhongCoDieuKien(): void
    {
        $fakeConnection = new FakeConnectionForSearch();


        $fakeConnection->rowsToReturn = [
            [
                'id' => 2,
                'ten_san_pham' => 'Áo Polo'
            ],
            [
                'id' => 1,
                'ten_san_pham' => 'Áo Thun'
            ]
        ];


        $product = $this->createProductWithFakeConnection(
            $fakeConnection
        );


        /*
         * GỌI TRỰC TIẾP FUNCTION THẬT
         */
        $result = $product->searchInAdmin(
            '',
            0,
            ''
        );


        /*
         * prepare() phải được gọi đúng 1 lần
         */
        $this->assertEquals(
            1,
            $fakeConnection->prepareCalled
        );


        /*
         * SQL cơ bản phải có WHERE 1=1
         */
        $this->assertStringContainsString(
            'WHERE 1=1',
            $fakeConnection->preparedSql
        );


        /*
         * Không có keyword thì không được có LIKE
         */
        $this->assertStringNotContainsString(
            'sp.ten_san_pham LIKE ?',
            $fakeConnection->preparedSql
        );


        /*
         * Không có category
         */
        $this->assertStringNotContainsString(
            'sp.danh_muc_id = ?',
            $fakeConnection->preparedSql
        );


        /*
         * Không có status
         */
        $this->assertStringNotContainsString(
            'sp.trang_thai = ?',
            $fakeConnection->preparedSql
        );


        /*
         * Params phải rỗng
         */
        $this->assertEquals(
            [],
            $fakeConnection->statement->executedParams
        );


        /*
         * Kết quả fetchAll phải được trả lại
         */
        $this->assertEquals(
            $fakeConnection->rowsToReturn,
            $result
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 2
    | Tìm kiếm theo keyword
    |--------------------------------------------------------------------------
    */
    public function testSearchTheoKeyword(): void
    {
        $fakeConnection = new FakeConnectionForSearch();

        $product = $this->createProductWithFakeConnection(
            $fakeConnection
        );


        $product->searchInAdmin(
            'Áo',
            0,
            ''
        );


        /*
         * SQL phải có điều kiện LIKE
         */
        $this->assertStringContainsString(
            'sp.ten_san_pham LIKE ?',
            $fakeConnection->preparedSql
        );


        /*
         * Hàm thật tự thêm % keyword %
         */
        $this->assertEquals(
            ['%Áo%'],
            $fakeConnection->statement->executedParams
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 3
    | Lọc theo danh mục
    |--------------------------------------------------------------------------
    */
    public function testSearchTheoDanhMuc(): void
    {
        $fakeConnection = new FakeConnectionForSearch();

        $product = $this->createProductWithFakeConnection(
            $fakeConnection
        );


        $product->searchInAdmin(
            '',
            3,
            ''
        );


        /*
         * SQL phải có danh_muc_id
         */
        $this->assertStringContainsString(
            'sp.danh_muc_id = ?',
            $fakeConnection->preparedSql
        );


        /*
         * Params phải chứa category = 3
         */
        $this->assertEquals(
            [3],
            $fakeConnection->statement->executedParams
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 4
    | Lọc theo trạng thái
    |--------------------------------------------------------------------------
    */
    public function testSearchTheoTrangThai(): void
    {
        $fakeConnection = new FakeConnectionForSearch();

        $product = $this->createProductWithFakeConnection(
            $fakeConnection
        );


        $product->searchInAdmin(
            '',
            0,
            'hien'
        );


        /*
         * SQL phải có trạng thái
         */
        $this->assertStringContainsString(
            'sp.trang_thai = ?',
            $fakeConnection->preparedSql
        );


        /*
         * Params phải chứa trạng thái
         */
        $this->assertEquals(
            ['hien'],
            $fakeConnection->statement->executedParams
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEST 5
    | Kết hợp keyword + category + status
    |--------------------------------------------------------------------------
    */
    public function testSearchKetHopTatCaDieuKien(): void
    {
        $fakeConnection = new FakeConnectionForSearch();


        $fakeConnection->rowsToReturn = [
            [
                'id' => 10,
                'ten_san_pham' => 'Áo Thun Nam',
                'danh_muc_id' => 3,
                'trang_thai' => 'hien'
            ]
        ];


        $product = $this->createProductWithFakeConnection(
            $fakeConnection
        );


        $result = $product->searchInAdmin(
            'Áo',
            3,
            'hien'
        );


        /*
         * Kiểm tra đủ 3 điều kiện
         */
        $this->assertStringContainsString(
            'sp.ten_san_pham LIKE ?',
            $fakeConnection->preparedSql
        );


        $this->assertStringContainsString(
            'sp.danh_muc_id = ?',
            $fakeConnection->preparedSql
        );


        $this->assertStringContainsString(
            'sp.trang_thai = ?',
            $fakeConnection->preparedSql
        );


        /*
         * Rất quan trọng:
         * thứ tự params phải đúng thứ tự dấu ? trong SQL
         */
        $this->assertEquals(
            [
                '%Áo%',
                3,
                'hien'
            ],
            $fakeConnection->statement->executedParams
        );


        /*
         * Phải sắp xếp ID giảm dần
         */
        $this->assertStringContainsString(
            'ORDER BY sp.id DESC',
            $fakeConnection->preparedSql
        );


        /*
         * Kết quả fetchAll được trả về đúng
         */
        $this->assertEquals(
            $fakeConnection->rowsToReturn,
            $result
        );
    }
}
