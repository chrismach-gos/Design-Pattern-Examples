<?php
/* Cho phép thêm chức năng mới cho đối tượng mà không cần sửa lớp gốc.
Giống như “bọc” thêm tính năng xung quanh đối tượng gốc. */

// Giao diện Logger chung
interface Logger
{
    public function log($message);
}

// Logger cơ bản: ghi ra console
class BasicLogger implements Logger
{
    public function log($message)
    {
        echo "[LOG] $message" . "<br>";
    }
}

// Decorator cơ bản
class LoggerDecorator implements Logger
{
    protected $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function log($message)
    {
        $this->logger->log($message);
    }
}

// Decorator 1: Ghi log ra file
class FileLogger extends LoggerDecorator
{
    public function log($message)
    {
        parent::log("Ghi vào file: $message");
    }
}

// Decorator 2: Thêm timestamp vào log
class TimeStampLogger extends LoggerDecorator
{
    public function log($message)
    {
        $timestamp = date('Y-m-d H:i:s');
        parent::log("[$timestamp] $message");
    }
}

// --- Sử dụng ---
$logger = new BasicLogger();                     // Ghi console
$logger = new TimeStampLogger($logger);          // Thêm timestamp
$logger = new FileLogger($logger);               // Thêm ghi ra file

$logger->log("Người dùng đăng nhập vào hệ thống");
