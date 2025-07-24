<?php

namespace App\Domain\Invitation\Query;

use Symfony\Component\Console\Output\OutputInterface;

class GetTimeSlotByInvitationIdQuery
{
    public function __construct(private array $invitations, private string $reminderType, private OutputInterface $output)
    {
    }

    public function getInvitations(): array
    {
        return $this->invitations;
    }

    public function getReminderType(): string
    {
        return $this->reminderType;
    }

    public function getOutput(): OutputInterface
    {
        return $this->output;
    }

}
