<?php

namespace App\Appointment\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

abstract class AbstractAppointmentCommand implements AppointmentCommandInterface
{
    protected readonly EntityManagerInterface $em;
    protected readonly ObjectMapperInterface $mapper;

    public function __construct(EntityManagerInterface $em, ObjectMapperInterface $mapper)
    {
        $this->em = $em;
        $this->mapper = $mapper;
    }
}
