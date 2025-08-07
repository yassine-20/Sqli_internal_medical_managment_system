<?php

namespace App\Repository;

use App\Entity\Invitation;
use App\Entity\TimeSlot;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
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

    /**
     * Gets all invitations that none of the timeslots have been confirmed by the collaborator.
     * It also ignores the invitations that their respective timeslots are in the past.
     *
     * @todo: we need to add a control to last reminder date: we don't need to reminder collaborators within a period.
     *
     * @return Invitation[]
     */
    public function collaboratorsGetPendingInvitations(\DateTime $limitDay): array
    {
        $manager = $this->getEntityManager();

        $subBuilder = $manager->createQueryBuilder();

        $subQb = $subBuilder->select('inv.id')
            ->from(TimeSlot::class, 'sub_ts')
            ->innerJoin('sub_ts.invitation', 'inv')
            ->where($subBuilder->expr()->orX(
                $subBuilder->expr()->eq('sub_ts.confirmedByCollaborator', true),
                // @TODO check that we need to find all time slots are old. if at least one of the time slots is in the future, the invitation should be excluded
                // @TODO normally yes but we need to confirm
                $subBuilder->expr()->lt('sub_ts.day', ':today'),
                $subBuilder->expr()->andX(
                    $subBuilder->expr()->eq('sub_ts.day', ':today'),
                    $subBuilder->expr()->lt('TIME(sub_ts.startTime)', ':time')
                ),
            ))
            ->setParameter('today', $limitDay->format('Y-m-d'))
            ->setParameter('time', $limitDay->format('H:i'));

        return $this->run($limitDay, $subQb);
    }

    private function run(\DateTime $limitDay, QueryBuilder $excludeSubQuery): array
    {
        $manager = $this->getEntityManager();

        // this is a common query
        $queryBuilder = $manager->createQueryBuilder();
        $queryBuilder->select('DISTINCT i')
            ->from(Invitation::class, 'i')
            ->innerJoin('i.timeSlots', 'ts')
            ->where($queryBuilder->expr()->notIn('i.id', $excludeSubQuery->getDQL()))
            ->setParameter('today', $limitDay->format('Y-m-d'))
            ->setParameter('time', $limitDay->format('H:i'));

        return $queryBuilder->getQuery()->getResult();
    }

    public function findConfirmedByCollaboratorOnly(): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.confirmedByCollaborator = true')
            ->andWhere('i.confirmedByDoctor = false OR i.confirmedByDoctor IS NULL')
            // @todo  we need to use the 2 flags from ** INVITATION ** entity instead
            ->getQuery()
            ->getResult();
    }

    public function findConfirmedByBoth(): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.confirmedByCollaborator = true')
            ->andWhere('i.confirmedByDoctor = true')
            // @todo  we need to use the 2 flags from ** INVITATION ** entity instead
            ->getQuery()
            ->getResult();
    }

    public function findFullyPending(): array
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.confirmedByCollaborator = false OR i.confirmedByCollaborator IS NULL')
            ->andWhere('i.confirmedByDoctor = false OR i.confirmedByDoctor IS NULL')
            // @todo  we need to use the 2 flags from ** INVITATION ** entity instead
            ->groupBy('i.id')
            ->getQuery()
            ->getResult();
    }
}
