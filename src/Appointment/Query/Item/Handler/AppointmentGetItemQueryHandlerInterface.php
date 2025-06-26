<?php

declare(strict_types=1);

namespace App\Appointment\Query\Item\Handler;

use App\Appointment\Query\Item\AppointmentQueryGetItemInterface;
use App\DTO\AppointmentInput;

interface AppointmentGetItemQueryHandlerInterface
{
    public function handle(AppointmentQueryGetItemInterface $query): AppointmentInput;
}
