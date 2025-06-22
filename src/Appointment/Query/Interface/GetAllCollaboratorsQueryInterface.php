<?php

namespace App\Appointment\Query\Interface;

use App\DTO\Collaborator;

interface GetAllCollaboratorsQueryInterface
{
    /**
     * @return Collaborator[]
     */
    public function get(): array;

}