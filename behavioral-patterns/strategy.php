<?php
// Thay đổi thuật toán linh hoạt mà không đổi cấu trúc.

interface Strategy
{
    public function pay($amount);
}

class Momo implements Strategy
{
    public function pay($amount)
    {
        echo "Paid $amount using Momo.<br>";
    }
}

class PayPal implements Strategy
{
    public function pay($amount)
    {
        echo "Paid $amount using PayPal.<br>";
    }
}

class Checkout
{
    private $strategy;

    public function __construct($strategy)
    {
        $this->strategy = $strategy;
    }

    public function process($amount)
    {
        $this->strategy->pay($amount);
    }
}

// Sử dụng
$cart = new Checkout(new Momo());
$cart->process(200000);

$cart = new Checkout(new PayPal());
$cart->process(300000);
