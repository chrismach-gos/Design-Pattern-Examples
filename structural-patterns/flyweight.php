<?php
/* Giảm tiêu thụ bộ nhớ khi có nhiều đối tượng giống nhau, bằng cách tái sử dụng (share) chúng.
Rất hữu ích trong game, hệ thống render, cache… 

Mặc dù có 5 ký tự, hệ thống chỉ tạo 3 đối tượng thực (A, B, C).
Các ký tự giống nhau dùng chung bộ nhớ → tiết kiệm tài nguyên.
*/

class Character
{
    private $symbol;

    public function __construct($symbol)
    {
        $this->symbol = $symbol;
    }

    public function display()
    {
        echo $this->symbol . " ";
    }
}

class CharacterFactory
{
    private $characters = [];

    public function getCharacter($symbol)
    {
        if (!isset($this->characters[$symbol])) {
            $this->characters[$symbol] = new Character($symbol);
        }
        return $this->characters[$symbol];
    }
}

// Sử dụng
$factory = new CharacterFactory();
$text = "AABCA";

foreach (str_split($text) as $char) {
    $character = $factory->getCharacter($char);
    $character->display();
}
