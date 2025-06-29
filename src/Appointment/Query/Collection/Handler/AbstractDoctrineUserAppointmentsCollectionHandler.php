<?php

declare(strict_types=1);

namespace App\Appointment\Query\Collection\Handler;

use Doctrine\ORM\EntityManagerInterface;

abstract class AbstractDoctrineUserAppointmentsCollectionHandler
{
    public function __construct(protected EntityManagerInterface $entityManager)
    {
    }
}
