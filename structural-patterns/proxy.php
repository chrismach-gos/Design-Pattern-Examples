<?php
/* 
Cung cấp lớp trung gian đại diện cho một đối tượng thật, để kiểm soát truy cập, cache, hoặc lazy loading.
Giống như “người gác cổng” (proxy) cho tài nguyên thật
*/

interface Server
{
    public function deleteData($user);
}

class RealServer implements Server
{
    public function deleteData($user)
    {
        echo "Dữ liệu đã bị xóa bởi $user.<br>";
    }
}

class ProxyServer implements Server
{
    private $realServer;

    public function __construct()
    {
        $this->realServer = new RealServer();
    }

    public function deleteData($user)
    {
        if ($user !== 'admin') {
            echo "Truy cập bị từ chối cho $user.<br>";
            return;
        }

        $this->realServer->deleteData($user);
    }
}

// Sử dụng
$server = new ProxyServer();

$server->deleteData('guest'); // Truy cập bị từ chối
$server->deleteData('admin'); // Dữ liệu đã bị xóa bởi admin.
