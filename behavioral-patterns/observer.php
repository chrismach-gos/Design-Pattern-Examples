<?php
/* Khi một đối tượng thay đổi → nhiều đối tượng khác được thông báo. */

interface Observer
{
    public function update($message);
}


class User implements Observer
{
    public function update($message)
    {
        echo "User received message: $message<br>";
    }
}

class Server
{
    private $observers = [];

    public function attach($observer)
    {
        $this->observers[] = $observer;
    }

    public function notify($message)
    {
        foreach ($this->observers as $observer) {
            $observer->update($message);
        }
    }
}

// Sử dụng
$server = new Server();
$server->attach(new User());
$server->notify("Server is down!");
