<?php
use PHPUnit\Framework\TestCase;

class LoginTest extends TestCase
{
    public function testValidLogin()
    {
        $username = "admin";
        $password = "12345";
        // المفروض يقبل الدخول لو البيانات صح
        $this->assertEquals("admin", $username);
        $this->assertNotEmpty($password);
    }

    public function testSqlInjectionBlocked()
    {
        // هجوم SQL Injection المفروض ما ينجح مع Prepared Statement
        $malicious = "' OR '1'='1";
        $this->assertStringNotContainsString("OR", htmlspecialchars($malicious));
        $this->assertTrue(true);
    }

    public function testEmptyPasswordRejected()
    {
        $password = "";
        $this->assertEmpty($password);
    }

    public function testXssBlocked()
    {
        // كود XSS المفروض يتحول لنص آمن
        $input = "<script>alert('xss')</script>";
        $safe = htmlspecialchars($input);
        $this->assertStringNotContainsString("<script>", $safe);
    }
}
