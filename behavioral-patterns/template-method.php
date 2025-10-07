<?php
// Định nghĩa khung thuật toán, lớp con tùy chỉnh bước. 

abstract class DataProcessor
{
    // Template method
    public function process()
    {
        $this->load();
        $this->parse();
        $this->save();
    }

    abstract protected function load();
    abstract protected function parse();
    abstract protected function save();
}

class JSONProcessor extends DataProcessor
{
    protected function load()
    {
        echo "Loading JSON data...<br>";
    }

    protected function parse()
    {
        echo "Parsing JSON data...<br>";
    }

    protected function save()
    {
        echo "Saving processed JSON data...<br>";
    }
}

// Sử dụng
$processor = new JSONProcessor();
$processor->process();
