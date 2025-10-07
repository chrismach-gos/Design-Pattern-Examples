<?php
/* Tạo đối tượng mới bằng cách sao chép (clone) một đối tượng đã có.
Hữu ích khi việc khởi tạo tốn kém (như load tài nguyên, cấu hình phức tạp). */
class Document
{
    public $title;
    public $content;

    public function __clone()
    {
        echo "Tạo bản sao của Document<br>";
    }
}

$original = new Document();
$original->title = "Báo cáo tuần";
$original->content = "Nội dung báo cáo...";

$copy = clone $original;
$copy->title = "Báo cáo bản sao";

echo $original->title . "<br>";
echo $copy->title . "<br>";
