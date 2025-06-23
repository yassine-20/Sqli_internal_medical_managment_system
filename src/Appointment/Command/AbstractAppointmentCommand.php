<?php

namespace App\Appointment\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

abstract class AbstractAppointmentCommand implements AppointmentCommandInterface
{
    public function __construct(
        protected readonly EntityManagerInterface $em,
        protected readonly ObjectMapperInterface $mapper,
    ) {
    }
}
