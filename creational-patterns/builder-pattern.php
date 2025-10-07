<?php
// Dùng để xây dựng đối tượng phức tạp từng bước, thay vì khởi tạo bằng constructor dài dòng.
class Email
{
    public $from;
    public $to;
    public $subject;
    public $body;
    public $signature;

    public function show()
    {
        echo "From: {$this->from}<br>";
        echo "To: {$this->to}<br>";
        echo "Subject: {$this->subject}<br>";
        echo "Body: {$this->body}<br>";
        echo "Signature: {$this->signature}<br>";
    }
}

class EmailBuilder
{
    private $email;

    public function __construct()
    {
        $this->email = new Email();
    }

    public function setFrom($from)
    {
        $this->email->from = $from;
        return $this;
    }

    public function setTo($to)
    {
        $this->email->to = $to;
        return $this;
    }

    public function setSubject($subject)
    {
        $this->email->subject = $subject;
        return $this;
    }

    public function setBody($body)
    {
        $this->email->body = $body;
        return $this;
    }

    public function setSignature($signature)
    {
        $this->email->signature = $signature;
        return $this;
    }

    public function build()
    {
        return $this->email;
    }
}

// --- Sử dụng Builder ---
$email = (new EmailBuilder())
    ->setFrom("admin@company.com")
    ->setTo("user@example.com")
    ->setSubject("Chào mừng bạn đến với hệ thống!")
    ->setBody("Cảm ơn bạn đã đăng ký tài khoản.")
    ->setSignature("Trân trọng, Đội ngũ hỗ trợ")
    ->build();

$email->show();
