<?php

namespace App\Repository;

use App\Entity\SpontaneousVisit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SpontaneousVisit>
 */
class SpontaneousVisitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SpontaneousVisit::class);
    }

    public function getSpontaneousVisits(): array
    {
        return $this->createQueryBuilder('sv')
            ->orderBy('sv.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
