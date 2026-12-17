<?php

declare(strict_types=1);

namespace App\Dto;

use App\Entity\Materiel;
use App\Entity\Reservation;
use App\Entity\Stock;
use App\Enum\StatutReservation;
use App\Enum\TypeMateriel;

readonly class MaterielListDto
{
    public function __construct(
        public ?int $id,
        public string $libelle,
        public TypeMateriel $type,
        public int $quantiteTotale,
        public int $quantiteDisponible,
        public ?\DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $updatedAt,
        public ?string $reference = null,
        public ?string $clientNom = null,
        public ?string $clientTelephone = null,
        public ?int $quantiteReservee = null,
        public ?\DateTimeImmutable $dateDebut = null,
        public ?\DateTimeImmutable $dateFin = null,
        public ?StatutReservation $statut = null,
    ) {
    }

    public static function fromEntity(Materiel $materiel): self
    {
        $stock = $materiel->getStock();

        return new self(
            id: $materiel->getId(),
            libelle: (string) $materiel->getLibelle(),
            type: $materiel->getType() ?? throw new \LogicException('Materiel type must be set.'),
            quantiteTotale: $stock?->getQuantiteTotale() ?? 0,
            quantiteDisponible: $stock?->getQuantiteDisponible() ?? 0,
            createdAt: $materiel->getCreatedAt(),
            updatedAt: $materiel->getUpdatedAt(),
        );
    }

    public static function fromStock(Stock $stock, ?Reservation $reservation = null): self
    {
        $materiel = $stock->getMateriel() ?? throw new \LogicException('Stock materiel must be set.');
        $client = $reservation?->getClient();

        return new self(
            id: $stock->getId(),
            libelle: (string) $materiel->getLibelle(),
            type: $materiel->getType() ?? throw new \LogicException('Materiel type must be set.'),
            quantiteTotale: $stock->getQuantiteTotale() ?? 0,
            quantiteDisponible: $stock->getQuantiteDisponible() ?? 0,
            createdAt: $stock->getCreatedAt(),
            updatedAt: $stock->getUpdatedAt(),
            reference: $reservation?->getReference(),
            clientNom: $client?->getNomComplet(),
            clientTelephone: $client?->getTelephone(),
            quantiteReservee: $reservation?->getQuantite(),
            dateDebut: $reservation?->getDateDebut(),
            dateFin: $reservation?->getDateFin(),
            statut: $reservation?->getStatut(),
        );
    }
}
