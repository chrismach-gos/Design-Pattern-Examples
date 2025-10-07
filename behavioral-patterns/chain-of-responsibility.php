<?php
// Nhiều bộ xử lý nối tiếp nhau (giống middleware)

abstract class Handler
{
    protected $next;

    public function setNext($handler)
    {
        $this->next = $handler;
        return $handler;
    }

    public function handle($request)
    {
        if ($this->next) return $this->next->handle($request);
    }
}

class Auth extends Handler
{
    public function handle($request)
    {
        if ($request == "admin") echo "Authenticated<br>";
        else echo "Not Authenticated<br>";
        return parent::handle($request);
    }
}

// Sử dụng
$auth = new Auth();
$auth->handle("admin"); // Output: Authenticated
$auth->handle("guest"); // Output: Not Authenticated
