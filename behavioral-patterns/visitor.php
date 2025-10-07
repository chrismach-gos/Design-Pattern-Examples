<?php
// Thêm hành vi mới cho các đối tượng hiện có mà không cần thay đổi lớp của chúng

interface Visitor
{
    public function visit($e);
}
interface Element
{
    public function accept(Visitor $v);
}

class File implements Element
{
    public function accept(Visitor $v)
    {
        $v->visit($this);
    }
}

class VirusScanner implements Visitor
{
    public function visit($e)
    {
        echo "🧹 Quét virus trong file\n";
    }
}

$file = new File();
$file->accept(new VirusScanner());
