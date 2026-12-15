<?php

namespace App\Tests\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DealerApplicationControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();

        $client->request('GET', '/dealer-application/');

        self::assertResponseStatusCodeSame(401);

        $user = static::getContainer()->get(UserRepository::class)->findOneBy(['email' => 'alice@localhost']);
        $client->loginUser($user);

        $client->request('GET', '/dealer-application/');

        self::assertResponseIsSuccessful();
    }
}
