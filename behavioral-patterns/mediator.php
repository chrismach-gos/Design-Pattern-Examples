<?php
// Trung gian điều phối giao tiếp giữa các đối tượng
class ChatRoom
{
    public function showMessage(User $user, string $message)
    {
        $time = date('Y-m-d H:i:s');
        $sender = $user->getName();
        echo "[$time] $sender: $message<br>";
    }
}

class User
{
    private $name;
    private $chatRoom;

    public function __construct(string $name, ChatRoom $chatRoom)
    {
        $this->name = $name;
        $this->chatRoom = $chatRoom;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function sendMessage(string $message)
    {
        $this->chatRoom->showMessage($this, $message);
    }
}

// Sử dụng
$chatRoom = new ChatRoom();
$user1 = new User("Alice", $chatRoom);
$user2 = new User("Bob", $chatRoom);

$user1->sendMessage("Hello, Bob!");
$user2->sendMessage("Hi, Alice! How are you?");
$user1->sendMessage("I'm good, thanks!");
$user2->sendMessage("Great to hear!");
