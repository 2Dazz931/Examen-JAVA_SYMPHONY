<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Materiel;
use App\Entity\Stock;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class StockFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $stocks = [
            [
                'materiel' => MaterielFixtures::MATERIEL_CHAISE,
                'quantiteTotale' => 300,
                'quantiteDisponible' => 70,
            ],
            [
                'materiel' => MaterielFixtures::MATERIEL_BACHE,
                'quantiteTotale' => 10,
                'quantiteDisponible' => 8,
            ],
            [
                'materiel' => MaterielFixtures::MATERIEL_SONO,
                'quantiteTotale' => 5,
                'quantiteDisponible' => 4,
            ],
        ];

        foreach ($stocks as $data) {
            $stock = (new Stock())
                ->setMateriel($this->getReference($data['materiel'], Materiel::class))
                ->setQuantiteTotale($data['quantiteTotale'])
                ->setQuantiteDisponible($data['quantiteDisponible']);

            $manager->persist($stock);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            MaterielFixtures::class,
        ];
    }
}
