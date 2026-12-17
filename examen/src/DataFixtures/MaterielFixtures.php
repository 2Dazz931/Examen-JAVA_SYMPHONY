<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Materiel;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MaterielFixtures extends Fixture
{
    public const MATERIEL_CHAISE = 'materiel_chaise';
    public const MATERIEL_BACHE = 'materiel_bache';
    public const MATERIEL_SONO = 'materiel_sono';

    public function load(ObjectManager $manager): void
    {
        $materiels = [
            self::MATERIEL_CHAISE => 'Chaise',
            self::MATERIEL_BACHE => 'Bâche',
            self::MATERIEL_SONO => 'Sono',
        ];

        foreach ($materiels as $reference => $libelle) {
            $materiel = (new Materiel())
                ->setLibelle($libelle);

            $manager->persist($materiel);
            $this->addReference($reference, $materiel);
        }

        $manager->flush();
    }
}
