<?php
// Lưu trữ trạng thái của một đối tượng để có thể khôi phục lại trạng thái đó sau này 
//  mà không làm lộ chi tiết về cấu trúc nội bộ của đối tượng.

class Editor
{
    private $text;

    public function write($text)
    {
        $this->text = $text;
    }

    public function save()
    {
        return $this->text;
    }

    public function restore($memento)
    {
        $this->text = $memento;
    }

    public function show()
    {
        echo $this->text . "<br>";
    }
}

// Sử dụng
$editor = new Editor();
$editor->write("Phiên bản 1");


$backup = $editor->save();

$editor->write("Phiên bản 2");
$editor->restore($backup);

$editor->show(); // Hiển thị "Phiên bản 1"
