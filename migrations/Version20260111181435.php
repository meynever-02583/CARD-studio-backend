<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260111181435 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE game (id SERIAL NOT NULL, name TEXT NOT NULL, description TEXT NOT NULL, player_count INT NOT NULL, game_count INT NOT NULL, types TEXT NOT NULL, edition_history JSON NOT NULL, game_global_value JSON NOT NULL, game_player_global_value JSON NOT NULL, game_params JSON NOT NULL, game_event_demons JSON NOT NULL, game_event_events JSON NOT NULL, game_event_with_value_events JSON NOT NULL, game_assets_card JSON NOT NULL, game_assets_gain JSON NOT NULL, game_roles JSON NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE note (id SERIAL NOT NULL, game_id INT NOT NULL, description TEXT NOT NULL, rate INT NOT NULL, date TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_CFBDFA14E48FD905 ON note (game_id)');
        $this->addSql('ALTER TABLE note ADD CONSTRAINT FK_CFBDFA14E48FD905 FOREIGN KEY (game_id) REFERENCES game (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE image ADD game_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE image ADD CONSTRAINT FK_C53D045FE48FD905 FOREIGN KEY (game_id) REFERENCES game (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_C53D045FE48FD905 ON image (game_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE image DROP CONSTRAINT FK_C53D045FE48FD905');
        $this->addSql('ALTER TABLE note DROP CONSTRAINT FK_CFBDFA14E48FD905');
        $this->addSql('DROP TABLE game');
        $this->addSql('DROP TABLE note');
        $this->addSql('DROP INDEX IDX_C53D045FE48FD905');
        $this->addSql('ALTER TABLE image DROP game_id');
    }
}
