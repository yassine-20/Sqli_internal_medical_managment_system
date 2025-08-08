<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command\Handler;

use App\Domain\Invitation\Command\InvitationCommandInterface;
use App\Domain\Invitation\Event\InvitationCreatedEvent;
use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation as InvitationEntity;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

#[AsAlias]
class DefaultInvitationCommandHandler implements InvitationCommandHandlerInterface
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
        private readonly ObjectMapperInterface $objectMapper,
    ) {
    }

    public function handle(InvitationCommandInterface $command, InvitationEntity $invitation): void
    {
        $command->execute($invitation);

        $invitationOutputObject = $this->objectMapper->map($invitation, InvitationDTO::class);

        // dispatch the confirmation url to be sent to the collaborator
        $event = new InvitationCreatedEvent($invitationOutputObject);
        $this->dispatcher->dispatch(
            event: $event,
            eventName: 'app.event.collaborator.confirmation',
        );
    }
}
