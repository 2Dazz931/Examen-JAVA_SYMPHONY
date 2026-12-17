<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Client;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ClientFixtures extends Fixture
{
    public const CLIENT_AWA = 'client_awa_ndiaye';
    public const CLIENT_MODOU = 'client_modou_fall';
    public const CLIENT_FATOU = 'client_fatou_sarr';
    public const CLIENT_CHEIKH = 'client_cheikh_ba';
    public const CLIENT_KHADY = 'client_khady_gueye';

    public function load(ObjectManager $manager): void
    {
        $clients = [
            self::CLIENT_AWA => ['nomComplet' => 'Awa Ndiaye', 'telephone' => '771112233'],
            self::CLIENT_MODOU => ['nomComplet' => 'Modou Fall', 'telephone' => '762223344'],
            self::CLIENT_FATOU => ['nomComplet' => 'Fatou Sarr', 'telephone' => '783334455'],
            self::CLIENT_CHEIKH => ['nomComplet' => 'Cheikh Ba', 'telephone' => '704445566'],
            self::CLIENT_KHADY => ['nomComplet' => 'Khady Gueye', 'telephone' => '775556677'],
        ];

        foreach ($clients as $reference => $data) {
            $client = (new Client())
                ->setNomComplet($data['nomComplet'])
                ->setTelephone($data['telephone']);

            $manager->persist($client);
            $this->addReference($reference, $client);
        }

        $manager->flush();
    }
}
