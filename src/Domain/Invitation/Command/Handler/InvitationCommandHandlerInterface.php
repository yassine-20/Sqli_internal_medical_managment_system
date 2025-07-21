<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command\Handler;

use App\Domain\Invitation\Command\InvitationCommadInterface;
use App\Entity\Invitation as InvitationEntity;

interface InvitationCommandHandlerInterface
{
    public function handle(InvitationCommadInterface $command, InvitationEntity $invitation): void;
}
