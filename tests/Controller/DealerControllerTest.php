<?php

namespace App\Tests\Controller;

use App\Entity\Dealer;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DealerControllerTest extends WebTestCase
{
    private KernelBrowser $client; // @phpstan-ignore property.onlyRead
    private EntityManagerInterface $manager; // @phpstan-ignore property.onlyRead
    /** @var EntityRepository<Dealer> */
    private EntityRepository $dealerRepository; // @phpstan-ignore property.onlyRead
    private string $path = '/dealer/';

    protected function setUp(): void
    {
        $this->markTestSkipped();

        return; // @phpstan-ignore deadCode.unreachable
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->dealerRepository = $this->manager->getRepository(Dealer::class);

        foreach ($this->dealerRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Dealer index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'dealer[name]' => 'Testing Dealer',
            'dealer[merchandise]' => 'Gamer Furries',
            'dealer[resale]' => 'Nintendon\'t',
            'dealer[noResale]' => false,
            'dealer[comments]' => 'JustTesting',
            'dealer[tosAgreed]' => '1',
        ]);

        self::assertResponseRedirects('/dealer');

        self::assertSame(1, $this->dealerRepository->count([]));

        $this->markTestIncomplete('Test draft from generated');
    }

    public function testShow(): void
    {
        $fixture = new Dealer();
        $fixture->setName('Name of Dealer');
        $fixture->setWebsites(['https://symfony.com']);
        $fixture->setMerchandise('My Merch');
        $fixture->setResale('My Resale');
        $fixture->setNoResale(false);
        $fixture->setComments('My Comments');
        $fixture->setTosAgreedAt(new \DateTimeImmutable());

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Dealer');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('Test draft from generated');
    }

    public function testEdit(): void
    {
        $fixture = new Dealer();
        $fixture->setName('Name of Dealer');
        $fixture->setWebsites(['https://symfony.com']);
        $fixture->setMerchandise('My Merch');
        $fixture->setResale('My Resale');
        $fixture->setNoResale(false);
        $fixture->setComments('My Comments');
        $tosAt = new \DateTimeImmutable();
        $fixture->setTosAgreedAt($tosAt);

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'dealer[name]' => 'Newer Dealer',
            'dealer[websites][0]' => 'https://symfony.com/2',
            'dealer[merchandise]' => 'Gamer Furries and More',
            'dealer[resale]' => '',
            'dealer[noResale]' => true,
            'dealer[comments]' => 'JustTesting some more',
        ]);

        self::assertResponseRedirects('/dealer');

        $fixture = $this->dealerRepository->findAll();

        self::assertSame('Newer Dealer', $fixture[0]->getName());
        self::assertSame(['https://symfony.com/2'], $fixture[0]->getWebsites());
        self::assertSame('Gamer Furries and More', $fixture[0]->getMerchandise());
        self::assertSame(null, $fixture[0]->getResale());
        self::assertSame(true, $fixture[0]->isNoResale());
        self::assertSame('JustTesting some more', $fixture[0]->getComments());

        $this->markTestIncomplete('Test draft from generated');
    }

    public function testRemove(): void
    {
        $fixture = new Dealer();
        $fixture->setName('Value');
        $fixture->setWebsites([]);

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/dealer');
        self::assertSame(0, $this->dealerRepository->count([]));

        $this->markTestIncomplete('Test draft from generated');
    }
}
