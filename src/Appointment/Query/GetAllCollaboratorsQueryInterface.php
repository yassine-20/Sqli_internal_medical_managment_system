<?php

namespace App\Appointment\Query;

use App\DTO\Collaborator;

interface GetAllCollaboratorsQueryInterface
{
    /**
     * @return Collaborator[]
     */
    public function get(): array;

}