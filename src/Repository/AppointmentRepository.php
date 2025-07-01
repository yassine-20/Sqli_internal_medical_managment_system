<?php

namespace App\Repository;

use App\Entity\Appointment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Appointment>
 */
class AppointmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Appointment::class);
    }

    /**
     * Find all appointments ordered by visit date time.
     *
     * @return Appointment[] Returns an array of Appointment objects
     */
    public function findAllOrderedByDate(): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.visitDateTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Appointment[]
     */
    public function findAllAppointments(): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function hasConflictOnDate(\DateTimeInterface $date, string $doctorCn, ?string $collaboratorCn = null): bool
    {
        $qb = $this->createQueryBuilder('a');

        $qb->where('a.visitDate = :date')
            ->andWhere('a.doctor = :doctor')
            ->setParameter('date', $date)
            ->setParameter('doctor', $doctorCn);

        if ($collaboratorCn) {
            $qb->orWhere('a.visitDate = :date AND a.collaboratorCn = :collaborator')
                ->setParameter('collaborator', $collaboratorCn);
        }

        return (bool) $qb->getQuery()->getOneOrNullResult();
    }

    //    /**
    //     * @return Appointment[] Returns an array of Appointment objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    /**
     * Find appointments for current week.
     *
     * @return Appointment[] Returns an array of Appointment objects
     */
    public function findCurrentWeekAppointments(): array
    {
        $startOfWeek = (new \DateTimeImmutable('monday this week'))->setTime(0, 0);
        $endOfWeek = (new \DateTimeImmutable('sunday this week'))->setTime(23, 59, 59);

        return $this->createQueryBuilder('a')
            ->where('a.visitDate BETWEEN :start AND :end')
            ->setParameter('start', $startOfWeek)
            ->setParameter('end', $endOfWeek)
            ->orderBy('a.visitDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPastAppointmentsByCollaborator(string $userIdentifier): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.collaboratorCn = :collaborator')
            ->andWhere('a.visitDate < CURRENT_TIMESTAMP()')
            ->orderBy('a.visitDate', 'DESC')
            ->setParameter('collaborator', $userIdentifier)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Appointment[]
     */
    public function findByDate(\DateTimeInterface $date): array
    {
        $start = (clone $date instanceof \DateTime ? $date : new \DateTime($date->format('c')))
            ->setTime(0, 0, 0);
        $end = (clone $start)->setTime(23, 59, 59);

        return $this->createQueryBuilder('a')
            ->andWhere('a.visitDate BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Appointment[]
     */
    public function findByExactTimestamp(\DateTimeInterface $timestamp): array
    {
        $baseTime = \DateTimeImmutable::createFromInterface($timestamp);

        $start = $baseTime->sub(new \DateInterval('PT5M'));
        $end = $baseTime->add(new \DateInterval('PT5M'));

        return $this->createQueryBuilder('a')
            ->andWhere('a.visitDate BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getResult();
    }
}
