<?php
class UserCollection implements IteratorAggregate
{
    private $users = [];

    public function addUser($user)
    {
        $this->users[] = $user;
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->users);
    }
}

// Sử dụng
$users = new UserCollection();
$users->addUser("Alice");
$users->addUser("Bob");
$users->addUser("Charlie");

foreach ($users as $user) {
    echo $user . "<br>";
}
