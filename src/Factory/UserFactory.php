<?php

namespace App\Factory;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactory
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function create(string $email, string $password, string $fullname, string $surname, int $age): User
    {
        $user = (new User())
            ->setEmail($email)
            ->setFullname($fullname)
            ->setSurname($surname)
            ->setAge($age);

        return $user->setPassword($this->hasher->hashPassword($user, $password));
    }
}
