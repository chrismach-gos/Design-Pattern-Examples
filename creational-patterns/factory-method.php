<?php
/* Cho phép lớp con quyết định loại đối tượng nào sẽ được tạo, thay vì tạo trực tiếp bằng new.
Giúp code dễ mở rộng khi thêm loại đối tượng mới mà không phải sửa lớp gốc. */
interface Shape
{
    public function draw();
}

class Circle implements Shape
{
    public function draw()
    {
        echo "Vẽ hình tròn<br>";
    }
}

class Square implements Shape
{
    public function draw()
    {
        echo "Vẽ hình vuông<br>";
    }
}

// Factory: tạo đối tượng dựa trên đầu vào
class ShapeFactory
{
    public static function create($type)
    {
        return match ($type) {
            'circle' => new Circle(),
            'square' => new Square(),
            default => throw new Exception("Loại hình không hợp lệ")
        };
    }
}

// --- Thử sử dụng ---
$shape1 = ShapeFactory::create('circle');
$shape1->draw();

$shape2 = ShapeFactory::create('square');
$shape2->draw();
