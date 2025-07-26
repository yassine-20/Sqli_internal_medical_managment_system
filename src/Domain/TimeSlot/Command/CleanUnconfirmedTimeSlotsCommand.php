<?php

namespace App\Domain\TimeSlot\Command;

use App\Entity\TimeSlot;
use App\Repository\TimeSlotRepository;
use Doctrine\ORM\EntityManagerInterface;

class CleanUnconfirmedTimeSlotsCommand implements ConfirmTimeSlotCommandInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private TimeSlotRepository $timeSlotRepository,
    ) {
    }

    public function execute(TimeSlot $timeSlot): void
    {
        // @TODO disable temporarly this command
        // @TODO we need to remove the timeslots only after approval of both doctor and collaborator
        return;

        $invitation = $timeSlot->getInvitation();

        $otherSlots = $this->timeSlotRepository->cleanUnconfirmedTimeSlots($timeSlot, $invitation);

        foreach ($otherSlots as $slot) {
            $this->entityManager->remove($slot);
        }
        $this->entityManager->flush();
    }
}
