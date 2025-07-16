<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\PastAppointmentsQuery;
use App\Entity\Appointment;
use Doctrine\ORM\EntityManagerInterface;

class PastAppointmentsCollectionQueryHandler
{
    public function __construct(
        private readonly EntityManagerInterface $em
    ) {}

    /**
     * @return Appointment[]
     */
   public function handle(PastAppointmentsQuery $query): array
{
    $qb = $this->em->createQueryBuilder()
        ->select('a')
        ->from(Appointment::class, 'a')
        ->where('a.visitDate < :now')
        ->setParameter('now', new \DateTime());

    if ($query->collaboratorCn) {
        $qb->andWhere('a.collaboratorCn LIKE :collaborator')
           ->setParameter('collaborator', '%' . $query->collaboratorCn . '%');
    }

    if ($query->visitType) {
        $qb->andWhere('a.visitType = :visitType')
           ->setParameter('visitType', $query->visitType);
    }

    return $qb->orderBy('a.visitDate', 'DESC')
              ->getQuery()
              ->getResult();
}
}
