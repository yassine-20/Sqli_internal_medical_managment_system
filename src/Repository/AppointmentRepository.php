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
            ->leftJoin('a.timeSlot', 'ts')
            ->orderBy('ts.day', 'ASC')
            ->addOrderBy('ts.startTime', 'ASC')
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
        $start = (new \DateTimeImmutable('monday this week'))->setTime(0, 0);
        $end = (new \DateTimeImmutable('sunday this week'))->setTime(23, 59, 59);

        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day BETWEEN :start AND :end')
            ->setParameter('start', $start->format('Y-m-d'))
            ->setParameter('end', $end->format('Y-m-d'))
            ->orderBy('ts.day', 'ASC')
            ->addOrderBy('ts.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPastAppointmentsByCollaborator(string $userIdentifier): array
    {
        $now = new \DateTimeImmutable();

        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('a.collaboratorCn = :collaborator')
            ->andWhere('ts.day < :today')
            ->setParameter('collaborator', $userIdentifier)
            ->setParameter('today', $now->format('Y-m-d'))
            ->orderBy('ts.day', 'DESC')
            ->addOrderBy('ts.startTime', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Appointment[]
     */
    public function findByDate(\DateTimeInterface $date): array
    {
        $start = (clone $date)->setTime(0, 0);
        $end = (clone $date)->setTime(23, 59, 59);

        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day BETWEEN :start AND :end')
            ->setParameter('start', $start->format('Y-m-d'))
            ->setParameter('end', $end->format('Y-m-d'))
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Appointment[]
     */
    public function findByExactTimestamp(\DateTimeInterface $timestamp): array
    {
        $baseTime = \DateTimeImmutable::createFromInterface($timestamp);
        $date = $baseTime->format('Y-m-d');
        $start = $baseTime->sub(new \DateInterval('PT5M'))->format('H:i:s');
        $end = $baseTime->add(new \DateInterval('PT5M'))->format('H:i:s');

        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day = :day')
            ->andWhere('ts.startTime BETWEEN :start AND :end')
            ->setParameter('day', $date)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getResult();
    }

    /* Count today's appointments.
    */
    public function findTodayAppointmentsCount(): int
    {
        $today = new \DateTimeImmutable('today');
        $tomorrow = new \DateTimeImmutable('tomorrow');

        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day >= :today')
            ->andWhere('ts.day < :tomorrow')
            ->setParameter('today', $today->format('Y-m-d'))
            ->setParameter('tomorrow', $tomorrow->format('Y-m-d'))
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Find current appointment (happening now).
     */
    public function findCurrentAppointment(): ?Appointment
    {
        $now = new \DateTimeImmutable();
        $today = $now->format('Y-m-d');
        $currentTime = $now->format('H:i:s');

        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day = :today')
            ->andWhere(':now BETWEEN ts.startTime AND ts.endTime')
            ->setParameter('today', $today)
            ->setParameter('now', $currentTime)
            ->orderBy('ts.startTime', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Count upcoming appointments (next 7 days).
     */
    public function findUpcomingAppointmentsCount(): int
    {
        $now = new \DateTimeImmutable();
        $today = $now->format('Y-m-d');
        $nextWeek = $now->add(new \DateInterval('P7D'))->format('Y-m-d');

        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day > :today')
            ->andWhere('ts.day <= :nextWeek')
            ->setParameter('today', $today)
            ->setParameter('nextWeek', $nextWeek)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return Appointment[]
     */
    public function findByDoctorAndDateRange(string $doctorCn, \DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('a.doctor = :doctor')
            ->andWhere('ts.day BETWEEN :start AND :end')
            ->setParameter('doctor', $doctorCn)
            ->setParameter('start', $start->format('Y-m-d'))
            ->setParameter('end', $end->format('Y-m-d'))
            ->orderBy('ts.day', 'ASC')
            ->addOrderBy('ts.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByScheduledAt(\DateTimeInterface $date): array
    {
        $day = $date->format('Y-m-d');

        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day = :day')
            ->setParameter('day', $day)
            ->orderBy('ts.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findConfirmedBetween(\DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->andWhere('a.confirmed = true')
            ->andWhere('ts.day BETWEEN :start AND :end')
            ->setParameter('start', $start->format('Y-m-d'))
            ->setParameter('end', $end->format('Y-m-d'))
            ->orderBy('ts.day', 'ASC')
            ->addOrderBy('ts.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getAppointmentsBetweenDates(
        \DateTimeInterface $start,
        \DateTimeInterface $end,
        ?string $collaborator = null,
        ?string $doctor = null,
        ?string $type = null,
    ): array {
        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.timeSlot', 'ts')
            ->where('ts.day BETWEEN :start AND :end')
            ->setParameter('start', $start->format('Y-m-d'))
            ->setParameter('end', $end->format('Y-m-d'));

        if (!empty($collaborator)) {
            $qb->andWhere('LOWER(a.collaboratorCn) = :collaborator')
                ->setParameter('collaborator', strtolower($collaborator));
        }

        if (!empty($doctor)) {
            $qb->andWhere('LOWER(a.doctor) = :doctor')
                ->setParameter('doctor', strtolower($doctor));
        }

        if (!empty($type)) {
            $qb->andWhere('a.visitType = :type')
                ->setParameter('type', $type);
        }

        return $qb
            ->orderBy('ts.day', 'ASC')
            ->addOrderBy('ts.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function hasConflictOnTimeSlot(
        int $timeSlotId,
        ?string $doctorCn,
        ?string $collaboratorCn,
    ): bool {
        $qb = $this->createQueryBuilder('a')
            ->join('a.timeSlot', 't')
            ->where('t.id = :timeSlotId')
            ->setParameter('timeSlotId', $timeSlotId);

        if ($doctorCn) {
            $qb->andWhere('a.doctor = :doctor')
                ->setParameter('doctor', $doctorCn);
        }

        if ($collaboratorCn) {
            $qb->andWhere('a.collaboratorCn = :collaborator')
                ->setParameter('collaborator', $collaboratorCn);
        }

        return (bool) $qb->getQuery()->getOneOrNullResult();
    }

    public function getConfirmedAppointments(): array
    {
        return $this->createQueryBuilder('a')
            ->join('a.timeSlot', 'ts')
            ->where('a.confirmedByDoctor = true')
            ->andWhere('a.confirmedByCollaborator = true')
            ->join('ts.invitation', 'i')
            ->where('i.confirmedByDoctor = true')
            ->andWhere('i.confirmedByCollaborator = true')
            ->getQuery()
            ->getResult();
    }
}
