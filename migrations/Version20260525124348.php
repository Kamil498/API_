<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260525124348 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE events (id INT AUTO_INCREMENT NOT NULL, id_meczu INT NOT NULL, id_druzyny INT NOT NULL, typ_wydarzenia VARCHAR(50) NOT NULL, minuta INT NOT NULL, zawodnik VARCHAR(255) DEFAULT NULL, INDEX IDX_5387574AFAD36356 (id_meczu), INDEX IDX_5387574AC6D5411B (id_druzyny), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE matches (id INT AUTO_INCREMENT NOT NULL, id_gospodarza INT NOT NULL, id_goscia INT NOT NULL, data_meczu DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', wynik_gospodarza INT DEFAULT 0 NOT NULL, wynik_goscia INT DEFAULT 0 NOT NULL, INDEX IDX_62615BA96CC7F6D (id_gospodarza), INDEX IDX_62615BA24F7301B (id_goscia), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE teams (id INT AUTO_INCREMENT NOT NULL, nazwa_druzyny VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE events ADD CONSTRAINT FK_5387574AFAD36356 FOREIGN KEY (id_meczu) REFERENCES matches (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE events ADD CONSTRAINT FK_5387574AC6D5411B FOREIGN KEY (id_druzyny) REFERENCES teams (id)');
        $this->addSql('ALTER TABLE matches ADD CONSTRAINT FK_62615BA96CC7F6D FOREIGN KEY (id_gospodarza) REFERENCES teams (id)');
        $this->addSql('ALTER TABLE matches ADD CONSTRAINT FK_62615BA24F7301B FOREIGN KEY (id_goscia) REFERENCES teams (id)');
        $this->addSql('DROP INDEX UNIQ_1483A5E99EF01856 ON users');
        $this->addSql('ALTER TABLE users ADD roles JSON NOT NULL COMMENT \'(DC2Type:json)\', DROP status, DROP aktywny, DROP last_login_at, DROP login_count, DROP created_at, CHANGE uzytkownik login VARCHAR(180) NOT NULL, CHANGE password haslo VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX uniq_login ON users (login)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE events DROP FOREIGN KEY FK_5387574AFAD36356');
        $this->addSql('ALTER TABLE events DROP FOREIGN KEY FK_5387574AC6D5411B');
        $this->addSql('ALTER TABLE matches DROP FOREIGN KEY FK_62615BA96CC7F6D');
        $this->addSql('ALTER TABLE matches DROP FOREIGN KEY FK_62615BA24F7301B');
        $this->addSql('DROP TABLE events');
        $this->addSql('DROP TABLE matches');
        $this->addSql('DROP TABLE teams');
        $this->addSql('DROP INDEX uniq_login ON users');
        $this->addSql('ALTER TABLE users ADD status VARCHAR(20) NOT NULL, ADD aktywny TINYINT(1) NOT NULL, ADD last_login_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD login_count INT NOT NULL, ADD created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', DROP roles, CHANGE login uzytkownik VARCHAR(180) NOT NULL, CHANGE haslo password VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E99EF01856 ON users (uzytkownik)');
    }
}
