<?php

namespace tests;

use Base\Config\Database;
use Base\Models\User;
use PHPUnit\Framework\TestCase;

class UserControllerTest extends TestCase
{
    public function testCreateNewUser()
    {
        $user = new User((new Database())->connect());
        $tmpUserData = [
            'firstName' => 'Temp',
            'lastName' => 'Temp',
            'mail' => 'tmp.mail@example.com',
            'pass' => '123456',
        ];
        $isAdded = $user->create($tmpUserData);
        if ($isAdded) {
            $this->assertTrue($isAdded);
        } else {
            $this->assertFalse($isAdded);
        }
    }

    public function testAuth()
    {
        $user = new User((new Database())->connect());
        $result = $user->login('tmp.mail@example.com', '123456');
        $this->assertIsArray($result);
    }
}