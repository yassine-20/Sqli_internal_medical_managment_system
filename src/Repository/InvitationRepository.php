<?php

namespace App\Repository;

use App\Entity\Invitation;
use App\Entity\TimeSlot;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Invitation>
 */
class InvitationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Invitation::class);
    }

    public function findAllOrderedByCreationDate(): array
    {
        return $this->createQueryBuilder('i')
            ->orderBy('i.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getConfirmedInvitations(): array
    {
        return $this->createQueryBuilder('i')
            ->distinct()
            ->innerJoin('i.timeSlots', 't')
            ->andWhere('t.confirmedByCollaborator = TRUE')
            ->where('t.confirmedByDoctor = TRUE')
            ->orderBy('i.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getPendingInvitations(): array
    {
        $result = $this->findAllOrderedByCreationDate();

        return \array_filter($result, function (Invitation $invitation) {
            $pendingTimeSlots = $invitation->getTimeSlots()
                ->filter(function (TimeSlot $timeSlot) {
                    return $timeSlot->needsConfirmationByCollaborator() !== true || $timeSlot->needsConfirmationByDoctor() !== true;
                });

            return $pendingTimeSlots->isEmpty();
        });
    }
}
