<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261215172923 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Extend table table.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE logical_table ADD area VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE logical_table ADD number VARCHAR(7) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE logical_table DROP area');
        $this->addSql('ALTER TABLE logical_table DROP number');
    }
}
