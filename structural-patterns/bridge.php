<?php
/* Cho phép thay đổi độc lập giữa phần “giao diện” và phần “triển khai”.
Giống như một “cầu nối” giữa hai hệ thống có thể thay đổi riêng biệt. 

RemoteControl (phần trừu tượng) không cần biết chi tiết thiết bị nào.
Device (phần triển khai) có thể mở rộng thêm TV, Radio, Projector, v.v.
→ Hai phần có thể thay đổi độc lập.
*/

// Implementation
interface Device
{
    public function turnOn();
    public function turnOff();
}

class TV implements Device
{
    public function turnOn()
    {
        echo "TV is turned on.<br>";
    }

    public function turnOff()
    {
        echo "TV is turned off.<br>";
    }
}

class Radio implements Device
{
    public function turnOn()
    {
        echo "Radio is turned on.<br>";
    }

    public function turnOff()
    {
        echo "Radio is turned off.<br>";
    }
}

// Abstraction
class RemoteControl
{
    protected $device;

    public function __construct(Device $device)
    {
        $this->device = $device;
    }

    public function powerOn()
    {
        $this->device->turnOn();
    }

    public function powerOff()
    {
        $this->device->turnOff();
    }
}

// Sử dụng
$remote = new RemoteControl(new TV());
$remote->powerOn();  // Output: TV is turned on.

$remote = new RemoteControl(new Radio());
$remote->powerOn();  // Output: Radio is turned on.