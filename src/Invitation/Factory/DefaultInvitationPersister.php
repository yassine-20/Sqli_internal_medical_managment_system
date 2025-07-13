<?php

declare(strict_types=1);

namespace App\Invitation\Factory;

use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation as InvitationEntity;

class DefaultInvitationPersister extends AbtractInvitationPersister
{
    public function createInvitation(InvitationDTO $input): InvitationEntity
    {
        $output = new InvitationEntity();

        // @todo : create the entity instance

        return $output;
    }
}
