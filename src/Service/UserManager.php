<?php

namespace App\Service;

use App\Factory\UserFactory;
use Doctrine\ORM\EntityManagerInterface;

class UserManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserFactory $factory
    ) {}

    public function create(array $data)
    {
        $user = $this->factory->create($data);

        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }
}
