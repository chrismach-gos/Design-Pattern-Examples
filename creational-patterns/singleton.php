<?php
/* Đảm bảo rằng chỉ có duy nhất một instance (đối tượng) của class được tạo ra trong toàn bộ chương trình.
Đồng thời cung cấp điểm truy cập toàn cục (global access point) đến instance đó. */
class Database
{
    private static $instance = null; // Biến giữ instance duy nhất
    private $connection;

    // Hàm khởi tạo private: không thể tạo đối tượng trực tiếp
    private function __construct()
    {
        $this->connection = "Đã kết nối tới database!";
    }

    // Hàm tĩnh lấy instance duy nhất
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->connection;
    }
}

// --- Thử sử dụng ---
$db1 = Database::getInstance();
$db2 = Database::getInstance();

echo $db1->getConnection() . "\n";
echo ($db1 === $db2) ? "Hai biến cùng 1 instance" : "Hai biến khác nhau";
