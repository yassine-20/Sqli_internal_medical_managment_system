<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command\Handler;

use App\Domain\Invitation\Command\InvitationCommandInterface;
use App\Entity\Invitation as InvitationEntity;

interface InvitationCommandHandlerInterface
{
    public function handle(InvitationCommandInterface $command, InvitationEntity $invitation): void;
}
