<?php

namespace App\Domain\Invitation\Query\Handler;

use App\Domain\Invitation\Query\GetTimeSlotByInvitationIdQuery;
use App\Entity\TimeSlot;
use Symfony\Component\Console\Output\OutputInterface;

interface GetTimeSlotByInvitationIdInterface
{
    public function handleMultipleInvitations(GetTimeSlotByInvitationIdQuery $query): void;
}
