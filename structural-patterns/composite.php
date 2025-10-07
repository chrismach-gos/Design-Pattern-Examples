<?php
/* Cho phép xử lý các đối tượng riêng lẻ và nhóm đối tượng theo cùng một cách.
Thường dùng để biểu diễn cấu trúc cây (Tree). */


interface FileComponent
{
    public function showInfo($indent = 0);
}

class File implements FileComponent
{
    private $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function showInfo($indent = 0)
    {
        echo str_repeat("-", $indent) . "File: " . $this->name . "<br>";
    }
}

class Folder implements FileComponent
{
    private $name;
    private $children = [];

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function add(FileComponent $component)
    {
        $this->children[] = $component;
    }

    public function showInfo($indent = 0)
    {
        echo str_repeat("-", $indent) . "Folder: " . $this->name . "<br>";
        foreach ($this->children as $child) {
            $child->showInfo($indent + 4);
        }
    }
}

// Sử dụng
$root = new Folder("Root");
$sub1 = new Folder("Documents");
$sub2 = new Folder("Images");

$sub1->add(new File("Resume.pdf"));
$sub1->add(new File("CoverLetter.docx"));

$sub2->add(new File("Photo1.jpg"));
$sub2->add(new File("Photo2.png"));

$root->add($sub1);
$root->add($sub2);

$root->showInfo();
