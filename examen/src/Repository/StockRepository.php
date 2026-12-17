<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Stock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Stock>
 */
class StockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Stock::class);
    }

    /**
     * @return Stock[]
     */
    public function findStockAndClient(): array
    {
        return $this->createQueryBuilder('s')
            ->addSelect('m', 'r', 'c')
            ->innerJoin('s.materiel', 'm')
            ->leftJoin('m.reservations', 'r')
            ->leftJoin('r.client', 'c')
            ->orderBy('r.reference', 'ASC')
            ->addOrderBy('s.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
