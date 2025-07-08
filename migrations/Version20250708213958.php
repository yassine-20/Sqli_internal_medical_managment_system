<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250708213958 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE appointment_slot DROP FOREIGN KEY FK_BFCDE8A6E5B533F9
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE appointment_slot
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE appointment CHANGE confirmed confirmed TINYINT(1) DEFAULT 0
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE appointment_slot (id INT AUTO_INCREMENT NOT NULL, appointment_id INT NOT NULL, start_date DATETIME NOT NULL, end_date DATETIME NOT NULL, INDEX IDX_BFCDE8A6E5B533F9 (appointment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE appointment_slot ADD CONSTRAINT FK_BFCDE8A6E5B533F9 FOREIGN KEY (appointment_id) REFERENCES appointment (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE appointment CHANGE confirmed confirmed TINYINT(1) DEFAULT 0 NOT NULL
        SQL);
    }
}
