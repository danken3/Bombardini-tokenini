<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261129161616 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__forecast AS SELECT id, city_id, forecast_date, temperature, wind_speed, precipitation, pollen_level FROM forecast');
        $this->addSql('DROP TABLE forecast');
        $this->addSql('CREATE TABLE forecast (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, city_id INTEGER NOT NULL, forecast_date DATE NOT NULL, temperature DOUBLE PRECISION NOT NULL, wind_speed DOUBLE PRECISION NOT NULL, precipitation DOUBLE PRECISION NOT NULL, pollen_level VARCHAR(255) NOT NULL, CONSTRAINT FK_2A9C78448BAC62AF FOREIGN KEY (city_id) REFERENCES city (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO forecast (id, city_id, forecast_date, temperature, wind_speed, precipitation, pollen_level) SELECT id, city_id, forecast_date, temperature, wind_speed, precipitation, pollen_level FROM __temp__forecast');
        $this->addSql('DROP TABLE __temp__forecast');
        $this->addSql('CREATE INDEX IDX_2A9C78448BAC62AF ON forecast (city_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__forecast AS SELECT id, forecast_date, temperature, wind_speed, precipitation, pollen_level, city_id FROM forecast');
        $this->addSql('DROP TABLE forecast');
        $this->addSql('CREATE TABLE forecast (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, forecast_date DATE NOT NULL, temperature DOUBLE PRECISION NOT NULL, wind_speed DOUBLE PRECISION NOT NULL, precipitation DOUBLE PRECISION NOT NULL, pollen_level VARCHAR(255) NOT NULL, city_id INTEGER NOT NULL)');
        $this->addSql('INSERT INTO forecast (id, forecast_date, temperature, wind_speed, precipitation, pollen_level, city_id) SELECT id, forecast_date, temperature, wind_speed, precipitation, pollen_level, city_id FROM __temp__forecast');
        $this->addSql('DROP TABLE __temp__forecast');
    }
}
