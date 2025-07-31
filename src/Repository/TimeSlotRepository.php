<?php

namespace App\Repository;

use App\Entity\Invitation;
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

    public function cleanUnconfirmedTimeSlots(TimeSlot $timeSlot, Invitation $invitation): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.invitation = :invitation')
            ->andWhere('t.id != :id')
            ->setParameter('invitation', $invitation)
            ->setParameter('id', $timeSlot->getId())
            ->getQuery()
            ->getResult();
    }

    // Improved the request to verify if given timeslot is in the range of start and end time instead of just verifying for timslots with same start and end time
    public function isTimeSlotOverlapping(\DateTime $day, \DateTime $startTime, \DateTime $endTime): bool
    {
        $qb = $this->createQueryBuilder('t')
            ->select('count(t.id)')
            ->where('t.day = :day')
            ->andWhere('
            (t.startTime < :endTime AND t.endTime > :startTime)
        ')
            ->setParameter('day', $day->format('Y-m-d'))
            ->setParameter('startTime', $startTime->format('H:i:s'))
            ->setParameter('endTime', $endTime->format('H:i:s'));

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }
}
