<?php
// Hành vi thay đổi tùy theo trạng thái nội bộ

interface State
{
    public function handle();
}

class Online implements State
{
    public function handle()
    {
        echo "User is online.";
    }
}

class Offline implements State
{
    public function handle()
    {
        echo "User is offline.";
    }
}

class User
{
    private $state;
    public function setState(State $state)
    {
        $this->state = $state;
    }

    public function show()
    {
        return $this->state->handle();
    }
}

// Sử dụng
$user = new User();
$user->setState(new Online());
$user->show();
