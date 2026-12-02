<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201213145 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add fields to Dealer application entity.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE dealer ADD name VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE dealer ADD websites JSONB DEFAULT NULL');
        $this->addSql('ALTER TABLE dealer ADD merchandise TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE dealer ADD resale TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE dealer ADD no_resale BOOLEAN NOT NULL DEFAULT FALSE');
        $this->addSql('ALTER TABLE dealer ADD comments TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE dealer ADD tos_agreed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE dealer DROP name');
        $this->addSql('ALTER TABLE dealer DROP websites');
        $this->addSql('ALTER TABLE dealer DROP merchandise');
        $this->addSql('ALTER TABLE dealer DROP resale');
        $this->addSql('ALTER TABLE dealer DROP no_resale');
        $this->addSql('ALTER TABLE dealer DROP comments');
        $this->addSql('ALTER TABLE dealer DROP tos_agreed_at');
    }
}
