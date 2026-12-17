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

        $manager->persist($admin);

        $apiUser = new User();
        $apiUser
            ->setEmail('api@api.pl')
            ->setPassword($this->hasher->hashPassword($apiUser, 'api'))
            ->setRoles(['ROLE_API_USER'])
        ;
        $manager->persist($apiUser);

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

        $GermanCity1 = new City();
        $GermanCity1
            ->setName('Berlin')
            ->setCountry('DE')
            ->setLatitude(52.5200)
            ->setLongitude(13.4050)
            ->setTimezone('Europe/Berlin');

        $GermanCity2 = new City();
        $GermanCity2
            ->setName('Hamburg')
            ->setCountry('DE')
            ->setLatitude(53.5511)
            ->setLongitude(9.9937)
            ->setTimezone('Europe/Berlin');

        $GermanCity3 = new City();
        $GermanCity3
            ->setName('Munich')
            ->setCountry('DE')
            ->setLatitude(48.1351)
            ->setLongitude(11.5820)
            ->setTimezone('Europe/Berlin');

        $GermanCity4 = new City();
        $GermanCity4
            ->setName('Cologne')
            ->setCountry('DE')
            ->setLatitude(50.9375)
            ->setLongitude(6.9603)
            ->setTimezone('Europe/Berlin');

        $GermanCity5 = new City();
        $GermanCity5
            ->setName('Frankfurt')
            ->setCountry('DE')
            ->setLatitude(50.1109)
            ->setLongitude(8.6821)
            ->setTimezone('Europe/Berlin');

        $GermanCity6 = new City();
        $GermanCity6
            ->setName('Dresden')
            ->setCountry('DE')
            ->setLatitude(51.0504)
            ->setLongitude(13.7373)
            ->setTimezone('Europe/Berlin');

        $GermanCity7 = new City();
        $GermanCity7
            ->setName('Leipzig')
            ->setCountry('DE')
            ->setLatitude(51.3397)
            ->setLongitude(12.3731)
            ->setTimezone('Europe/Berlin');

        $GermanCity8 = new City();
        $GermanCity8
            ->setName('Bremen')
            ->setCountry('DE')
            ->setLatitude(53.0793)
            ->setLongitude(8.8017)
            ->setTimezone('Europe/Berlin');

        $GermanCity9 = new City();
        $GermanCity9
            ->setName('Rostock')
            ->setCountry('DE')
            ->setLatitude(54.0924)
            ->setLongitude(12.0991)
            ->setTimezone('Europe/Berlin');

        $GermanCity10 = new City();
        $GermanCity10
            ->setName('Lubeck')
            ->setCountry('DE')
            ->setLatitude(53.8655)
            ->setLongitude(10.6866)
            ->setTimezone('Europe/Berlin');

        $CzechCity1 = new City();
        $CzechCity1->setName('Prague')->setCountry('CZ')->setLatitude(50.0755)->setLongitude(14.4378)->setTimezone('Europe/Prague');

        $CzechCity2 = new City();
        $CzechCity2->setName('Brno')->setCountry('CZ')->setLatitude(49.1951)->setLongitude(16.6068)->setTimezone('Europe/Prague');

        $CzechCity3 = new City();
        $CzechCity3->setName('Ostrava')->setCountry('CZ')->setLatitude(49.8209)->setLongitude(18.2625)->setTimezone('Europe/Prague');

        $CzechCity4 = new City();
        $CzechCity4->setName('Plzen')->setCountry('CZ')->setLatitude(49.7384)->setLongitude(13.3736)->setTimezone('Europe/Prague');

        $CzechCity5 = new City();
        $CzechCity5->setName('Liberec')->setCountry('CZ')->setLatitude(50.7663)->setLongitude(15.0543)->setTimezone('Europe/Prague');

        $CzechCity6 = new City();
        $CzechCity6->setName('Olomouc')->setCountry('CZ')->setLatitude(49.5938)->setLongitude(17.2509)->setTimezone('Europe/Prague');

        $CzechCity7 = new City();
        $CzechCity7->setName('Pardubice')->setCountry('CZ')->setLatitude(50.0343)->setLongitude(15.7812)->setTimezone('Europe/Prague');

        $CzechCity8 = new City();
        $CzechCity8->setName('Zlin')->setCountry('CZ')->setLatitude(49.2244)->setLongitude(17.6628)->setTimezone('Europe/Prague');

        $CzechCity9 = new City();
        $CzechCity9->setName('Karlovy Vary')->setCountry('CZ')->setLatitude(50.2319)->setLongitude(12.8712)->setTimezone('Europe/Prague');

        $CzechCity10 = new City();
        $CzechCity10->setName('Jihlava')->setCountry('CZ')->setLatitude(49.3961)->setLongitude(15.5912)->setTimezone('Europe/Prague');

        $SlovakCity1 = new City();
        $SlovakCity1->setName('Bratislava')->setCountry('SK')->setLatitude(48.1486)->setLongitude(17.1077)->setTimezone('Europe/Bratislava');

        $SlovakCity2 = new City();
        $SlovakCity2->setName('Kosice')->setCountry('SK')->setLatitude(48.7164)->setLongitude(21.2611)->setTimezone('Europe/Bratislava');

        $SlovakCity3 = new City();
        $SlovakCity3->setName('Presov')->setCountry('SK')->setLatitude(48.9984)->setLongitude(21.2403)->setTimezone('Europe/Bratislava');

        $SlovakCity4 = new City();
        $SlovakCity4->setName('Zilina')->setCountry('SK')->setLatitude(49.2231)->setLongitude(18.7394)->setTimezone('Europe/Bratislava');

        $SlovakCity5 = new City();
        $SlovakCity5->setName('Nitra')->setCountry('SK')->setLatitude(48.3064)->setLongitude(18.0764)->setTimezone('Europe/Bratislava');

        $SlovakCity6 = new City();
        $SlovakCity6->setName('Trnava')->setCountry('SK')->setLatitude(48.3774)->setLongitude(17.5872)->setTimezone('Europe/Bratislava');

        $SlovakCity7 = new City();
        $SlovakCity7->setName('Martin')->setCountry('SK')->setLatitude(49.0665)->setLongitude(18.9239)->setTimezone('Europe/Bratislava');

        $SlovakCity8 = new City();
        $SlovakCity8->setName('Poprad')->setCountry('SK')->setLatitude(49.0580)->setLongitude(20.2970)->setTimezone('Europe/Bratislava');

        $SlovakCity9 = new City();
        $SlovakCity9->setName('Trencin')->setCountry('SK')->setLatitude(48.8945)->setLongitude(18.0444)->setTimezone('Europe/Bratislava');

        $SlovakCity10 = new City();
        $SlovakCity10->setName('Banska Bystrica')->setCountry('SK')->setLatitude(48.7363)->setLongitude(19.1462)->setTimezone('Europe/Bratislava');

        $UkrainianCity1 = new City();
        $UkrainianCity1
            ->setName('Kyiv')
            ->setCountry('UA')
            ->setLatitude(50.4501)
            ->setLongitude(30.5234)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity2 = new City();
        $UkrainianCity2
            ->setName('Lviv')
            ->setCountry('UA')
            ->setLatitude(49.8397)
            ->setLongitude(24.0297)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity3 = new City();
        $UkrainianCity3
            ->setName('Odesa')
            ->setCountry('UA')
            ->setLatitude(46.4825)
            ->setLongitude(30.7233)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity4 = new City();
        $UkrainianCity4
            ->setName('Kharkiv')
            ->setCountry('UA')
            ->setLatitude(49.9935)
            ->setLongitude(36.2304)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity5 = new City();
        $UkrainianCity5
            ->setName('Dnipro')
            ->setCountry('UA')
            ->setLatitude(48.4647)
            ->setLongitude(35.0462)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity6 = new City();
        $UkrainianCity6
            ->setName('Zaporizhzhia')
            ->setCountry('UA')
            ->setLatitude(47.8388)
            ->setLongitude(35.1396)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity7 = new City();
        $UkrainianCity7
            ->setName('Vinnytsia')
            ->setCountry('UA')
            ->setLatitude(49.2331)
            ->setLongitude(28.4682)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity8 = new City();
        $UkrainianCity8
            ->setName('Rivne')
            ->setCountry('UA')
            ->setLatitude(50.6199)
            ->setLongitude(26.2516)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity9 = new City();
        $UkrainianCity9
            ->setName('Lutsk')
            ->setCountry('UA')
            ->setLatitude(50.7472)
            ->setLongitude(25.3254)
            ->setTimezone('Europe/Kyiv');

        $UkrainianCity10 = new City();
        $UkrainianCity10
            ->setName('Ternopil')
            ->setCountry('UA')
            ->setLatitude(49.5535)
            ->setLongitude(25.5948)
            ->setTimezone('Europe/Kyiv');

        $BelarusianCity1 = new City();
        $BelarusianCity1
            ->setName('Minsk')
            ->setCountry('BY')
            ->setLatitude(53.9006)
            ->setLongitude(27.5590)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity2 = new City();
        $BelarusianCity2
            ->setName('Grodno')
            ->setCountry('BY')
            ->setLatitude(53.6694)
            ->setLongitude(23.8131)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity3 = new City();
        $BelarusianCity3
            ->setName('Brest')
            ->setCountry('BY')
            ->setLatitude(52.0976)
            ->setLongitude(23.7341)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity4 = new City();
        $BelarusianCity4
            ->setName('Gomel')
            ->setCountry('BY')
            ->setLatitude(52.4412)
            ->setLongitude(30.9878)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity5 = new City();
        $BelarusianCity5
            ->setName('Vitebsk')
            ->setCountry('BY')
            ->setLatitude(55.1904)
            ->setLongitude(30.2049)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity6 = new City();
        $BelarusianCity6
            ->setName('Mogilev')
            ->setCountry('BY')
            ->setLatitude(53.9007)
            ->setLongitude(30.3314)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity7 = new City();
        $BelarusianCity7
            ->setName('Pinsk')
            ->setCountry('BY')
            ->setLatitude(52.1229)
            ->setLongitude(26.0951)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity8 = new City();
        $BelarusianCity8
            ->setName('Baranovichi')
            ->setCountry('BY')
            ->setLatitude(53.1327)
            ->setLongitude(26.0139)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity9 = new City();
        $BelarusianCity9
            ->setName('Lida')
            ->setCountry('BY')
            ->setLatitude(53.8833)
            ->setLongitude(25.2997)
            ->setTimezone('Europe/Minsk');

        $BelarusianCity10 = new City();
        $BelarusianCity10
            ->setName('Bobruisk')
            ->setCountry('BY')
            ->setLatitude(53.1454)
            ->setLongitude(29.2214)
            ->setTimezone('Europe/Minsk');

        $LithuanianCity1 = new City();
        $LithuanianCity1
            ->setName('Vilnius')
            ->setCountry('LT')
            ->setLatitude(54.6872)
            ->setLongitude(25.2797)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity2 = new City();
        $LithuanianCity2
            ->setName('Kaunas')
            ->setCountry('LT')
            ->setLatitude(54.8985)
            ->setLongitude(23.9036)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity3 = new City();
        $LithuanianCity3
            ->setName('Klaipeda')
            ->setCountry('LT')
            ->setLatitude(55.7033)
            ->setLongitude(21.1443)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity4 = new City();
        $LithuanianCity4
            ->setName('Siauliai')
            ->setCountry('LT')
            ->setLatitude(55.9349)
            ->setLongitude(23.3137)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity5 = new City();
        $LithuanianCity5
            ->setName('Panevezys')
            ->setCountry('LT')
            ->setLatitude(55.7348)
            ->setLongitude(24.3575)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity6 = new City();
        $LithuanianCity6
            ->setName('Alytus')
            ->setCountry('LT')
            ->setLatitude(54.3964)
            ->setLongitude(24.0414)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity7 = new City();
        $LithuanianCity7
            ->setName('Marijampole')
            ->setCountry('LT')
            ->setLatitude(54.5599)
            ->setLongitude(23.3541)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity8 = new City();
        $LithuanianCity8
            ->setName('Mazeikiai')
            ->setCountry('LT')
            ->setLatitude(56.3122)
            ->setLongitude(22.3350)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity9 = new City();
        $LithuanianCity9
            ->setName('Jonava')
            ->setCountry('LT')
            ->setLatitude(55.0722)
            ->setLongitude(24.2806)
            ->setTimezone('Europe/Vilnius');

        $LithuanianCity10 = new City();
        $LithuanianCity10
            ->setName('Utena')
            ->setCountry('LT')
            ->setLatitude(55.4976)
            ->setLongitude(25.5992)
            ->setTimezone('Europe/Vilnius');

        $RussianCity1 = new City();
        $RussianCity1
            ->setName('Kaliningrad')
            ->setCountry('RU')
            ->setLatitude(54.7104)
            ->setLongitude(20.4522)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity2 = new City();
        $RussianCity2
            ->setName('Sovetsk')
            ->setCountry('RU')
            ->setLatitude(55.0809)
            ->setLongitude(21.8785)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity3 = new City();
        $RussianCity3
            ->setName('Chernyakhovsk')
            ->setCountry('RU')
            ->setLatitude(54.6314)
            ->setLongitude(21.8156)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity4 = new City();
        $RussianCity4
            ->setName('Baltiysk')
            ->setCountry('RU')
            ->setLatitude(54.6514)
            ->setLongitude(19.9115)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity5 = new City();
        $RussianCity5
            ->setName('Gusev')
            ->setCountry('RU')
            ->setLatitude(54.5922)
            ->setLongitude(22.1997)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity6 = new City();
        $RussianCity6
            ->setName('Svetly')
            ->setCountry('RU')
            ->setLatitude(54.6770)
            ->setLongitude(20.1372)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity7 = new City();
        $RussianCity7
            ->setName('Zelenogradsk')
            ->setCountry('RU')
            ->setLatitude(54.9600)
            ->setLongitude(20.4750)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity8 = new City();
        $RussianCity8
            ->setName('Pionersky')
            ->setCountry('RU')
            ->setLatitude(54.9500)
            ->setLongitude(20.2330)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity9 = new City();
        $RussianCity9
            ->setName('Neman')
            ->setCountry('RU')
            ->setLatitude(55.0311)
            ->setLongitude(22.0322)
            ->setTimezone('Europe/Kaliningrad');

        $RussianCity10 = new City();
        $RussianCity10
            ->setName('Mamonovo')
            ->setCountry('RU')
            ->setLatitude(54.4637)
            ->setLongitude(19.9380)
            ->setTimezone('Europe/Kaliningrad');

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
            $PolishCity10,

            $GermanCity1,
            $GermanCity2,
            $GermanCity3,
            $GermanCity4,
            $GermanCity5,
            $GermanCity6,
            $GermanCity7,
            $GermanCity8,
            $GermanCity9,
            $GermanCity10,

            $CzechCity1,
            $CzechCity2,
            $CzechCity3,
            $CzechCity4,
            $CzechCity5,
            $CzechCity6,
            $CzechCity7,
            $CzechCity8,
            $CzechCity9,
            $CzechCity10,

            $SlovakCity1,
            $SlovakCity2,
            $SlovakCity3,
            $SlovakCity4,
            $SlovakCity5,
            $SlovakCity6,
            $SlovakCity7,
            $SlovakCity8,
            $SlovakCity9,
            $SlovakCity10,

            $UkrainianCity1,
            $UkrainianCity2,
            $UkrainianCity3,
            $UkrainianCity4,
            $UkrainianCity5,
            $UkrainianCity6,
            $UkrainianCity7,
            $UkrainianCity8,
            $UkrainianCity9,
            $UkrainianCity10,

            $BelarusianCity1,
            $BelarusianCity2,
            $BelarusianCity3,
            $BelarusianCity4,
            $BelarusianCity5,
            $BelarusianCity6,
            $BelarusianCity7,
            $BelarusianCity8,
            $BelarusianCity9,
            $BelarusianCity10,

            $LithuanianCity1,
            $LithuanianCity2,
            $LithuanianCity3,
            $LithuanianCity4,
            $LithuanianCity5,
            $LithuanianCity6,
            $LithuanianCity7,
            $LithuanianCity8,
            $LithuanianCity9,
            $LithuanianCity10,

            $RussianCity1,
            $RussianCity2,
            $RussianCity3,
            $RussianCity4,
            $RussianCity5,
            $RussianCity6,
            $RussianCity7,
            $RussianCity8,
            $RussianCity9,
            $RussianCity10,
        ];

        foreach ($cities as $city) {
            $manager->persist($city);
        }

        $forecast = new Forecast();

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
