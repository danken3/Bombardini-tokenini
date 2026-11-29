<?php

namespace App\Entity;

use App\Repository\ForecastRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ForecastRepository::class)]
class Forecast
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $city_id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $forecastDate = null;

    #[ORM\Column]
    private ?float $temperature = null;

    #[ORM\Column]
    private ?float $windSpeed = null;

    #[ORM\Column]
    private ?float $precipitation = null;

    #[ORM\Column(length: 255)]
    private ?string $pollenLevel = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getCityId(): ?int
    {
        return $this->city_id;
    }

    public function setCityId(int $city_id): static
    {
        $this->city_id = $city_id;

        return $this;
    }

    public function getForecastDate(): ?\DateTime
    {
        return $this->forecastDate;
    }

    public function setForecastDate(\DateTime $forecastDate): static
    {
        $this->forecastDate = $forecastDate;

        return $this;
    }

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function setTemperature(float $temperature): static
    {
        $this->temperature = $temperature;

        return $this;
    }

    public function getWindSpeed(): ?float
    {
        return $this->windSpeed;
    }

    public function setWindSpeed(float $windSpeed): static
    {
        $this->windSpeed = $windSpeed;

        return $this;
    }

    public function getPrecipitation(): ?float
    {
        return $this->precipitation;
    }

    public function setPrecipitation(float $precipitation): static
    {
        $this->precipitation = $precipitation;

        return $this;
    }

    public function getPollenLevel(): ?string
    {
        return $this->pollenLevel;
    }

    public function setPollenLevel(string $pollenLevel): static
    {
        $this->pollenLevel = $pollenLevel;

        return $this;
    }
}
