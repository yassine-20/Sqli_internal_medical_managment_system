<?php

namespace App\Repository;

use App\Entity\Invitation;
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


    // looks for unconfirmed invites by either collab or doctor
    public function findPendingForReminder(string $reminderType, \DateTimeImmutable $threshold): array
    {
        $qb = $this->createQueryBuilder('i');

        if ('collaborator' === $reminderType) {
            // Find invitations where collaborator has NOT confirmed yet
            $qb->andWhere('i.collaboratorConfirmedAt IS NULL')
                // And the invitation was created before the threshold
                ->andWhere('i.createdAt <= :threshold');
        } elseif ('doctor' === $reminderType) {
            // Find invitations where collaborator HAS confirmed, but doctor has NOT
            $qb->andWhere('i.collaboratorConfirmedAt IS NOT NULL')
                ->andWhere('i.doctorConfirmedAt IS NULL')
                // And the collaborator confirmed (collaboratorConfirmedAt) before the threshold
                ->andWhere('i.collaboratorConfirmedAt <= :threshold');
        } else {
            throw new \InvalidArgumentException('Invalid reminder type provided.');
        }

        // Only send if no reminder has been sent yet, or if the last reminder was sent before the threshold
        $qb->andWhere('i.lastReminderSentAt IS NULL OR i.lastReminderSentAt <= :threshold')
            ->setParameter('threshold', $threshold);

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Invitation[] Returns an array of Invitation objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Invitation
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
