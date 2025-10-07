<?php
/* Cho phép hai lớp có giao diện không tương thích có thể làm việc cùng nhau.
Adapter đóng vai trò như “bộ chuyển đổi”. */

// --- Giao diện chuẩn mà hệ thống sử dụng ---
interface PaymentGateway
{
    public function pay($amount);
}

// --- Các lớp có sẵn của bên thứ ba (không thể sửa) ---
class PayPalAPI
{
    public function makePayment($usd)
    {
        echo "Thanh toán $usd USD qua PayPal<br>";
    }
}

class MomoAPI
{
    public function sendMoney($vnd)
    {
        echo "Gửi $vnd VND qua Momo<br>";
    }
}

class ZaloPayAPI
{
    public function process($vnd)
    {
        echo "Xử lý giao dịch $vnd VND qua ZaloPay<br>";
    }
}

// --- Adapter cho từng cổng thanh toán ---
class PayPalAdapter implements PaymentGateway
{
    private $paypal;
    public function __construct(PayPalAPI $paypal)
    {
        $this->paypal = $paypal;
    }

    public function pay($amount)
    {
        // Chuyển VND sang USD (giả sử 1 USD = 25,000 VND)
        $usd = $amount / 25000;
        $this->paypal->makePayment($usd);
    }
}

class MomoAdapter implements PaymentGateway
{
    private $momo;
    public function __construct(MomoAPI $momo)
    {
        $this->momo = $momo;
    }

    public function pay($amount)
    {
        $this->momo->sendMoney($amount);
    }
}

class ZaloPayAdapter implements PaymentGateway
{
    private $zalopay;
    public function __construct(ZaloPayAPI $zalopay)
    {
        $this->zalopay = $zalopay;
    }

    public function pay($amount)
    {
        $this->zalopay->process($amount);
    }
}

// --- Hệ thống thanh toán ---
class PaymentService
{
    private $gateway;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function checkout($amount)
    {
        echo "Thực hiện thanh toán...<br>";
        $this->gateway->pay($amount);
        echo "Hoàn tất giao dịch!<br>";
        echo "<hr>";
    }
}

// --- Sử dụng ---
$paypal = new PaymentService(new PayPalAdapter(new PayPalAPI()));
$momo = new PaymentService(new MomoAdapter(new MomoAPI()));
$zalo = new PaymentService(new ZaloPayAdapter(new ZaloPayAPI()));

$paypal->checkout(500000);
$momo->checkout(200000);
$zalo->checkout(150000);
