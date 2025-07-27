<?php

namespace App\Repository;

use App\Entity\TimeSlot;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TimeSlot>
 */
class TimeSlotRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TimeSlot::class);
    }

    public function existsTimeSlot(\DateTime $day, \DateTime $startTime, \DateTime $endTime): bool
    {
        $qb = $this->createQueryBuilder('t')
            ->select('count(t.id)')
            ->where('t.day = :day')
            ->andWhere('t.startTime = :startTime')
            ->andWhere('t.endTime = :endTime')
            ->setParameter('day', $day->format('Y-m-d'))
            ->setParameter('startTime', $startTime->format('H:i:s'))
            ->setParameter('endTime', $endTime->format('H:i:s'));

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }
}
