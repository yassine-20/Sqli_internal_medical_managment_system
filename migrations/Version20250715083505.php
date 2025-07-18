<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250715083505 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE time_slot (id INT AUTO_INCREMENT NOT NULL, appointment_id INT NOT NULL, start_time TIME NOT NULL, end_time TIME NOT NULL, INDEX IDX_1B3294AE5B533F9 (appointment_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE time_slot ADD CONSTRAINT FK_1B3294AE5B533F9 FOREIGN KEY (appointment_id) REFERENCES appointment (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE time_slot DROP FOREIGN KEY FK_1B3294AE5B533F9
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE time_slot
        SQL);
    }
}
