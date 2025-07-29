<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250729103011 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE report (id INT AUTO_INCREMENT NOT NULL, appointment_id INT NOT NULL, content VARCHAR(255) NOT NULL, attachment VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_C42F7784E5B533F9 (appointment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE report ADD CONSTRAINT FK_C42F7784E5B533F9 FOREIGN KEY (appointment_id) REFERENCES appointment (id)');
        $this->addSql('ALTER TABLE appointment ADD status VARCHAR(20) NOT NULL, ADD is_present TINYINT(1) DEFAULT NULL');
        $this->addSql('ALTER TABLE time_slot ADD type VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE report DROP FOREIGN KEY FK_C42F7784E5B533F9');
        $this->addSql('DROP TABLE report');
        $this->addSql('ALTER TABLE time_slot DROP type');
        $this->addSql('ALTER TABLE appointment DROP status, DROP is_present');
    }
}
