<?php

declare(strict_types=1);

namespace App\Services;

use App\Dto\MaterielListDto;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(
        private readonly StockRepository $stockRepository,
    ) {
    }

    /**
     * @return MaterielListDto[]
     */
    public function listerStockEtClient(): array
    {
        $stocks = $this->stockRepository->findStockAndClient();
        $items = [];

        foreach ($stocks as $stock) {
            $materiel = $stock->getMateriel();
            if ($materiel === null) {
                continue;
            }

            $reservations = $materiel->getReservations();
            if ($reservations->isEmpty()) {
                $items[] = MaterielListDto::fromStock($stock);
                continue;
            }

            foreach ($reservations as $reservation) {
                $items[] = MaterielListDto::fromStock($stock, $reservation);
            }
        }

        usort(
            $items,
            static fn (MaterielListDto $a, MaterielListDto $b): int => strcmp(
                $a->reference ?? 'ZZZ',
                $b->reference ?? 'ZZZ',
            ),
        );

        return $items;
    }
}
