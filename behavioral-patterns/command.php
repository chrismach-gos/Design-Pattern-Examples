<?php
// Đóng gói một hành động thành đối tượng (Undo, Redo, Queue).
interface Command
{
    public function execute();
}

class RestartServer implements Command
{
    public function execute()
    {
        echo "Server is restarting...<br>";
    }
}

class Invoker
{
    public function run(Command $command)
    {
        $command->execute();
    }
}

// Sử dụng
$app = new Invoker();
$app->run(new RestartServer());
