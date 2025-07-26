<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250716155911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        return;
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_F11D61A25F37A13B ON invitation');
        $this->addSql('ALTER TABLE invitation DROP token, CHANGE collaborator_id collaborator_id VARCHAR(255) NOT NULL, CHANGE doctor_id doctor_id VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE invitation ADD token VARCHAR(255) NOT NULL, CHANGE collaborator_id collaborator_id INT NOT NULL, CHANGE doctor_id doctor_id INT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F11D61A25F37A13B ON invitation (token)');
    }
}
