<?php
/* Cung cấp giao diện tạo ra các nhóm đối tượng có liên quan, mà không cần chỉ rõ lớp cụ thể.
Thường dùng khi bạn có nhiều họ sản phẩm khác nhau (VD: DarkTheme, LightTheme UI components). */

// Giao diện cho các sản phẩm
interface Button
{
    public function render();
}
interface Checkbox
{
    public function render();
}

// Sản phẩm của giao diện "Light"
class LightButton implements Button
{
    public function render()
    {
        echo "Light Button<br>";
    }
}
class LightCheckbox implements Checkbox
{
    public function render()
    {
        echo "Light Checkbox<br>";
    }
}

// Sản phẩm của giao diện "Dark"
class DarkButton implements Button
{
    public function render()
    {
        echo "Dark Button<br>";
    }
}
class DarkCheckbox implements Checkbox
{
    public function render()
    {
        echo "Dark Checkbox<br>";
    }
}

// Abstract Factory
interface GUIFactory
{
    public function createButton(): Button;
    public function createCheckbox(): Checkbox;
}

// Factory cụ thể
class LightFactory implements GUIFactory
{
    public function createButton(): Button
    {
        return new LightButton();
    }
    public function createCheckbox(): Checkbox
    {
        return new LightCheckbox();
    }
}
class DarkFactory implements GUIFactory
{
    public function createButton(): Button
    {
        return new DarkButton();
    }
    public function createCheckbox(): Checkbox
    {
        return new DarkCheckbox();
    }
}

// --- Thử sử dụng ---
function createUI(GUIFactory $factory)
{
    $button = $factory->createButton();
    $checkbox = $factory->createCheckbox();
    $button->render();
    $checkbox->render();
}

// Chạy thử với 2 giao diện
createUI(new LightFactory());
createUI(new DarkFactory());
