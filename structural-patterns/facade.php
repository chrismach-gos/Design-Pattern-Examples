<?php
/* Cung cấp một giao diện đơn giản để sử dụng hệ thống phức tạp bên trong.
Giống như “mặt tiền” giúp người dùng chỉ cần gọi 1 hàm duy nhất. */

class CPU
{
    public function start()
    {
        echo "CPU khởi động<br>";
    }
}

class Memory
{
    public function load()
    {
        echo "Bộ nhớ được tải<br>";
    }
}

class HardDrive
{
    public function read()
    {
        echo "Đọc dữ liệu từ ổ cứng<br>";
    }
}

class ComputerFacade
{
    private $cpu;
    private $memory;
    private $hardDrive;

    public function __construct()
    {
        $this->cpu = new CPU();
        $this->memory = new Memory();
        $this->hardDrive = new HardDrive();
    }

    public function startComputer()
    {
        $this->cpu->start();
        $this->memory->load();
        $this->hardDrive->read();
        echo "Máy tính đã sẵn sàng để sử dụng!<br>";
    }
}

// --- Sử dụng ---
$computer = new ComputerFacade();
$computer->startComputer();
