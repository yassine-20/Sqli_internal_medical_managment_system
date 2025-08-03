<?php

namespace App\Appointment\Query\Collection;

class AppointmentsForDoctorQuery implements AppointmentsQueryInterface
{
    public function __construct(
        public readonly string $doctorCn,
        public readonly \DateTimeImmutable $todayStart,
        public readonly \DateTimeImmutable $todayEnd,
        public readonly \DateTimeImmutable $weekStart,
        public readonly \DateTimeImmutable $weekEnd,
    ) {
    }
}
