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

        $city = new City();
        $city
            ->setName('Szczecin')
            ->setCountry('PL')
            ->setLatitude(53.4289)
            ->setLongitude(14.5530)
            ->setTimezone('Europe/Warsaw')
        ;

        $city2 = new City();
        $city2
            ->setName('Warszawa')
            ->setCountry('PL')
            ->setLatitude(52.2298)
            ->setLongitude(21.0118)
            ->setTimezone('Europe/Warsaw')
        ;

        $city3 = new City();
        $city3
            ->setName('Kraków')
            ->setCountry('PL')
            ->setLatitude(50.0647)
            ->setLongitude(19.9450)
            ->setTimezone('Europe/Warsaw')
        ;

        $city4 = new City();
        $city4
            ->setName('Gniezno')
            ->setCountry('PL')
            ->setLatitude(52.5348)
            ->setLongitude(17.5826)
            ->setTimezone('Europe/Warsaw')
        ;

        $city5 = new City();
        $city5
            ->setName('Kałów')
            ->setCountry('PL')
            ->setLatitude(51.8411)
            ->setLongitude(19.0114)
            ->setTimezone('Europe/Warsaw')
        ;

        $city6 = new City();
        $city6
            ->setName('Pleśnia')
            ->setCountry('PL')
            ->setLatitude(54.2325)
            ->setLongitude(15.8361)
            ->setTimezone('Europe/Warsaw')
        ;

        $city7 = new City();
        $city7
            ->setName('Swornegacie')
            ->setCountry('PL')
            ->setLatitude(53.8604)
            ->setLongitude(17.4991)
            ->setTimezone('Europe/Warsaw')
        ;

        $city8 = new City();
        $city8
            ->setName('Żulin')
            ->setCountry('PL')
            ->setLatitude(51.0725)
            ->setLongitude(23.1886)
            ->setTimezone('Europe/Warsaw')
        ;

        $city9 = new City();
        $city9
            ->setName('Zimna woda')
            ->setCountry('PL')
            ->setLatitude(53.4507)
            ->setLongitude(20.5926)
            ->setTimezone('Europe/Warsaw')
        ;

        $city10 = new City();
        $city10
            ->setName('Zbąszynek')
            ->setCountry('PL')
            ->setLatitude(52.2500)
            ->setLongitude(15.8200)
            ->setTimezone('Europe/Warsaw')
        ;

        $manager->persist($city);
        $manager->persist($city2);
        $manager->persist($city3);
        $manager->persist($city4);
        $manager->persist($city5);
        $manager->persist($city6);
        $manager->persist($city7);
        $manager->persist($city8);
        $manager->persist($city9);
        $manager->persist($city10);
        $manager->persist($admin);
        $manager->flush();
    }
}
