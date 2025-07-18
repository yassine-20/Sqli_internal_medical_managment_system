<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command\Handler;

use App\Domain\Invitation\Command\InvitationCommadInterface;
use App\Entity\Invitation as InvitationEntity;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias]
class DefaultInvitationCommandHandler implements InvitationCommandHandlerInterface
{
    public function handle(InvitationCommadInterface $commad, InvitationEntity $invitation): void
    {
        // @Todo : dispatch here an event. right before the persist of the invitation
        $commad->execute($invitation);
        // @Todo : dispatch here an event. right after the persist of the invitation
    }
}
