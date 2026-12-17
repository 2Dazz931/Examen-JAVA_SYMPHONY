<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use App\Enum\StatutReservation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReservationFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $reservations = [
            [
                'reference' => 'SB-001',
                'client' => ClientFixtures::CLIENT_AWA,
                'materiel' => MaterielFixtures::MATERIEL_CHAISE,
                'quantite' => 150,
                'dateDebut' => '2027-01-09',
                'dateFin' => '2027-01-10',
                'statut' => StatutReservation::EN_ATTENTE,
            ],
            [
                'reference' => 'SB-002',
                'client' => ClientFixtures::CLIENT_MODOU,
                'materiel' => MaterielFixtures::MATERIEL_BACHE,
                'quantite' => 2,
                'dateDebut' => '2027-01-15',
                'dateFin' => '2027-01-18',
                'statut' => StatutReservation::EN_ATTENTE,
            ],
            [
                'reference' => 'SB-003',
                'client' => ClientFixtures::CLIENT_FATOU,
                'materiel' => MaterielFixtures::MATERIEL_SONO,
                'quantite' => 1,
                'dateDebut' => '2027-02-01',
                'dateFin' => '2027-02-01',
                'statut' => StatutReservation::CONFIRMEE,
            ],
            [
                'reference' => 'SB-004',
                'client' => ClientFixtures::CLIENT_CHEIKH,
                'materiel' => MaterielFixtures::MATERIEL_CHAISE,
                'quantite' => 80,
                'dateDebut' => '2027-01-10',
                'dateFin' => '2027-01-14',
                'statut' => StatutReservation::CONFIRMEE,
            ],
            [
                'reference' => 'SB-005',
                'client' => ClientFixtures::CLIENT_KHADY,
                'materiel' => MaterielFixtures::MATERIEL_CHAISE,
                'quantite' => 40,
                'dateDebut' => '2027-03-01',
                'dateFin' => '2027-03-04',
                'statut' => StatutReservation::RENDUE,
            ],
        ];

        foreach ($reservations as $data) {
            $reservation = (new Reservation())
                ->setReference($data['reference'])
                ->setClient($this->getReference($data['client'], Client::class))
                ->setMateriel($this->getReference($data['materiel'], Materiel::class))
                ->setQuantite($data['quantite'])
                ->setDateDebut(new \DateTimeImmutable($data['dateDebut']))
                ->setDateFin(new \DateTimeImmutable($data['dateFin']))
                ->setStatut($data['statut']);

            $manager->persist($reservation);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            ClientFixtures::class,
            MaterielFixtures::class,
        ];
    }
}
