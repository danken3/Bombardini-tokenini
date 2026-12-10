<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\City;
use App\Entity\Forecast;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $hasher,
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        // todo: Dodać nasze dane
        $admin = new User();
        $admin
            ->setEmail('admin@admin.pl')
            ->setPassword($this->hasher->hashPassword($admin, 'admin'))
            ->setRoles(['ROLE_ADMIN'])
        ;

        $PolishCity = new City();
        $PolishCity
            ->setName('Szczecin')
            ->setCountry('PL')
            ->setLatitude(53.4289)
            ->setLongitude(14.5530)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity2 = new City();
        $PolishCity2
            ->setName('Warszawa')
            ->setCountry('PL')
            ->setLatitude(52.2298)
            ->setLongitude(21.0118)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity3 = new City();
        $PolishCity3
            ->setName('Kraków')
            ->setCountry('PL')
            ->setLatitude(50.0647)
            ->setLongitude(19.9450)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity4 = new City();
        $PolishCity4
            ->setName('Gniezno')
            ->setCountry('PL')
            ->setLatitude(52.5348)
            ->setLongitude(17.5826)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity5 = new City();
        $PolishCity5
            ->setName('Kałów')
            ->setCountry('PL')
            ->setLatitude(51.8411)
            ->setLongitude(19.0114)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity6 = new City();
        $PolishCity6
            ->setName('Pleśnia')
            ->setCountry('PL')
            ->setLatitude(54.2325)
            ->setLongitude(15.8361)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity7 = new City();
        $PolishCity7
            ->setName('Swornegacie')
            ->setCountry('PL')
            ->setLatitude(53.8604)
            ->setLongitude(17.4991)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity8 = new City();
        $PolishCity8
            ->setName('Żulin')
            ->setCountry('PL')
            ->setLatitude(51.0725)
            ->setLongitude(23.1886)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity9 = new City();
        $PolishCity9
            ->setName('Zimna woda')
            ->setCountry('PL')
            ->setLatitude(53.4507)
            ->setLongitude(20.5926)
            ->setTimezone('Europe/Warsaw')
        ;

        $PolishCity10 = new City();
        $PolishCity10
            ->setName('Zbąszynek')
            ->setCountry('PL')
            ->setLatitude(52.2500)
            ->setLongitude(15.8200)
            ->setTimezone('Europe/Warsaw')
        ;

        $manager->persist($PolishCity);
        $manager->persist($PolishCity2);
        $manager->persist($PolishCity3);
        $manager->persist($PolishCity4);
        $manager->persist($PolishCity5);
        $manager->persist($PolishCity6);
        $manager->persist($PolishCity7);
        $manager->persist($PolishCity8);
        $manager->persist($PolishCity9);
        $manager->persist($PolishCity10);
        $manager->persist($admin);


        $forecast = new Forecast();

        $cities = [
            $PolishCity,
            $PolishCity2,
            $PolishCity3,
            $PolishCity4,
            $PolishCity5,
            $PolishCity6,
            $PolishCity7,
            $PolishCity8,
            $PolishCity9,
            $PolishCity10
        ];

        foreach ($cities as $city) {
            $forecast = new Forecast();

            $forecast
                ->setCity($city)
                ->setForecastDate(new \DateTime('today'))
                ->setTemperature(mt_rand(-50, 250) / 10)
                ->setWindSpeed(mt_rand(0, 400) / 10)
                ->setPrecipitation(mt_rand(0, 100) / 10)
                ->setPollenLevel('Niski');

            $manager->persist($forecast);
        }

        $manager->flush();
    }
}
