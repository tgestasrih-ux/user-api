<?php

namespace App\Factory;

use App\Entity\User;

class UserFactory
{
    public function create(array $data): User
    {
        $user = new User();

        $user->setFullname($data['fullname']);
        $user->setSurname($data['surname']);
        $user->setAge($data['age']);
        $user->setEmail($data['email']);
        $user->setPassword(password_hash($data['password'], PASSWORD_BCRYPT));

        return $user;
    }
}
