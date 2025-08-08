<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command;

use App\Entity\Invitation;

interface InvitationCommandInterface
{
    public function execute(Invitation $invitation): void;
}
