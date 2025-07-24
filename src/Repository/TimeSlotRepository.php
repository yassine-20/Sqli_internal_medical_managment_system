<?php

namespace App\Repository;

use App\Entity\Invitation;
use App\Entity\TimeSlot;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Validator\Constraints\Time;

/**
 * @extends ServiceEntityRepository<TimeSlot>
 */
class TimeSlotRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TimeSlot::class);
    }

    public function findByInvitationId(int $invitationId): ?TimeSlot
    {
        return $this->createQueryBuilder('t')
            ->innerJoin('t.invitation', 'i')
            ->where('i.id = :invitationId')
            ->setParameter('invitationId', $invitationId)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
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
}
