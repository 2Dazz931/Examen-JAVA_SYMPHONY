<?php

declare(strict_types=1);

namespace App\Dto;

use App\Entity\Materiel;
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
}
