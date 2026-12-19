<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../login.php';

class LoginTest extends TestCase
{
    public function testValidLoginSucceeds()
    {
        $result = login("admin", "123456");
        $this->assertTrue($result);
    }

    public function testSqlInjectionBlocked()
    {
        $result = login("' OR '1'='1", "anything");
        $this->assertFalse($result);
    }

    public function testEmptyPasswordRejected()
    {
        $result = login("admin", "");
        $this->assertFalse($result);
    }

    public function testXssBlocked()
    {
        $output = displayUser("<script>alert('xss')</script>");
        $this->assertStringNotContainsString("<script>", $output);
    }

    public function testLoginWithWrongPasswordFails()
    {
        $result = login("admin", "wrongpassword");
        $this->assertFalse($result);
    }
}
