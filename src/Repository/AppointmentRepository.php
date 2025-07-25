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

    /* Count today's appointments.
    */
    public function findTodayAppointmentsCount(): int
    {
        $today = new \DateTime('today');
        $tomorrow = new \DateTime('tomorrow');

        return $this->createQueryBuilder('a')
                    ->select('COUNT(a.id)')
                    ->where('a.visitDate >= :today')
                    ->andWhere('a.visitDate < :tomorrow')
                    ->setParameter('today', $today)
                    ->setParameter('tomorrow', $tomorrow)
                    ->getQuery()
                    ->getSingleScalarResult();
    }

    /**
     * Find current appointment (happening now).
     */
    public function findCurrentAppointment(): ?Appointment
    {
        $now = new \DateTime();
        $oneHourLater = (new \DateTime())->add(new \DateInterval('PT1H'));

        return $this->createQueryBuilder('a')
                    ->where('a.visitDate <= :now')
                    ->andWhere('a.visitDate >= :oneHourAgo')
                    ->setParameter('now', $oneHourLater)
                    ->setParameter('oneHourAgo', $now->sub(new \DateInterval('PT1H')))
                    ->orderBy('a.visitDate', 'DESC')
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getOneOrNullResult();
    }

    /**
     * Count upcoming appointments (next 7 days).
     */
    public function findUpcomingAppointmentsCount(): int
    {
        $now = new \DateTime();
        $nextWeek = (new \DateTime())->add(new \DateInterval('P7D'));

        return $this->createQueryBuilder('a')
                    ->select('COUNT(a.id)')
                    ->where('a.visitDate > :now')
                    ->andWhere('a.visitDate <= :nextWeek')
                    ->setParameter('now', $now)
                    ->setParameter('nextWeek', $nextWeek)
                    ->getQuery()
                    ->getSingleScalarResult();
    }

    public function findByScheduledAt(\DateTimeInterface $date): array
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

    public function findConfirmedBetween(\DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('a')
                    ->andWhere('a.confirmed = true')
                    ->andWhere('a.visitDate BETWEEN :start AND :end')
                    ->setParameter('start', $start)
                    ->setParameter('end', $end)
                    ->orderBy('a.visitDate', 'ASC')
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

    public function findConfirmedBetween(\DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('a')
                    ->andWhere('a.confirmed = true')
                    ->andWhere('a.visitDate BETWEEN :start AND :end')
                    ->setParameter('start', $start)
                    ->setParameter('end', $end)
                    ->orderBy('a.visitDate', 'ASC')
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

    public function findConfirmedBetween(\DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('a')
        ->andWhere('a.confirmed = true')
        ->andWhere('a.visitDate BETWEEN :start AND :end')
        ->setParameter('start', $start)
        ->setParameter('end', $end)
        ->orderBy('a.visitDate', 'ASC')
        ->getQuery()
        ->getResult();
    }
}
