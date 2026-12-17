<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Materiel;
use App\Enum\TypeMateriel;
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
            self::MATERIEL_CHAISE => ['libelle' => 'Chaise', 'type' => TypeMateriel::CHAISE],
            self::MATERIEL_BACHE => ['libelle' => 'Bâche', 'type' => TypeMateriel::BACHE],
            self::MATERIEL_SONO => ['libelle' => 'Sono', 'type' => TypeMateriel::SONO],
        ];

        foreach ($materiels as $reference => $data) {
            $materiel = (new Materiel())
                ->setLibelle($data['libelle'])
                ->setType($data['type']);

            $manager->persist($materiel);
            $this->addReference($reference, $materiel);
        }

        $manager->flush();
    }
}
