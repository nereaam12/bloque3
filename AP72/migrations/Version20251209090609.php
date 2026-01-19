<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251209090609 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY `FK_B723AF331AD8D010`');
        $this->addSql('DROP INDEX IDX_B723AF331AD8D010 ON student');
        $this->addSql('ALTER TABLE student CHANGE students_id module_id INT NOT NULL');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF33AFC2B591 FOREIGN KEY (module_id) REFERENCES module (id)');
        $this->addSql('CREATE INDEX IDX_B723AF33AFC2B591 ON student (module_id)');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF33AFC2B591');
        $this->addSql('DROP INDEX IDX_B723AF33AFC2B591 ON student');
        $this->addSql('ALTER TABLE student CHANGE module_id students_id INT NOT NULL');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT `FK_B723AF331AD8D010` FOREIGN KEY (students_id) REFERENCES module (id)');
        $this->addSql('CREATE INDEX IDX_B723AF331AD8D010 ON student (students_id)');
    }
}
