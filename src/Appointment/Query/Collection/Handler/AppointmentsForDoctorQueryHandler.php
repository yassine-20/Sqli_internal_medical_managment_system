<?php

namespace App\Appointment\Query\Collection\Handler;

use App\Appointment\Query\Collection\AppointmentsForDoctorQuery;
use App\DTO\Appointment as AppointmentDto;
use App\Repository\AppointmentRepository;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class AppointmentsForDoctorQueryHandler
{
    public function __construct(
        private readonly AppointmentRepository $repository,
        private readonly ObjectMapperInterface $mapper,
    ) {
    }

    public function handle(AppointmentsForDoctorQuery $query): array
    {
        $today = new \DateTimeImmutable('today');
        $tomorrow = new \DateTimeImmutable('tomorrow');

        $startOfWeek = new \DateTimeImmutable('tomorrow midnight');
        $endOfWeek = new \DateTimeImmutable('sunday this week 23:59:59');

        $appointmentsToday = $this->repository->findByDoctorAndDateRange(
            $query->doctorCn,
            $today,
            $tomorrow
        );

        $appointmentsWeek = $this->repository->findByDoctorAndDateRange(
            $query->doctorCn,
            $startOfWeek,
            $endOfWeek
        );

        return [
            'today' => array_map(fn ($a) => $this->mapper->map($a, AppointmentDto::class), $appointmentsToday),
            'week' => array_map(fn ($a) => $this->mapper->map($a, AppointmentDto::class), $appointmentsWeek),
        ];
    }
}
