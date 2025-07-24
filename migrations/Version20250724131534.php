<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250724131534 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE action (id INT AUTO_INCREMENT NOT NULL, id_action_id INT NOT NULL, qte INT NOT NULL, UNIQUE INDEX UNIQ_47CC8C921D074C12 (id_action_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE transaction (id INT AUTO_INCREMENT NOT NULL, action_id INT DEFAULT NULL, buy_or_sell TINYINT(1) NOT NULL, date DATE NOT NULL, qte INT NOT NULL, price INT NOT NULL, INDEX IDX_723705D19D32F035 (action_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE action ADD CONSTRAINT FK_47CC8C921D074C12 FOREIGN KEY (id_action_id) REFERENCES identifiant_action (id)');
        $this->addSql('ALTER TABLE transaction ADD CONSTRAINT FK_723705D19D32F035 FOREIGN KEY (action_id) REFERENCES identifiant_action (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE action DROP FOREIGN KEY FK_47CC8C921D074C12');
        $this->addSql('ALTER TABLE transaction DROP FOREIGN KEY FK_723705D19D32F035');
        $this->addSql('DROP TABLE action');
        $this->addSql('DROP TABLE transaction');
    }
}
