<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/**
 * Adds some simple users into the database.
 * This is a temporary solution without authentication layer.
 */
class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        foreach ([
            'alice@localhost', 'bob@localhost', 'charlie@localhost', 'admin@localhost',
        ] as $email) {
            $user = new User()
                ->setEmail($email)
            ;
            $manager->persist($user);
        }

        $manager->flush();
    }
}
