<?php

namespace App\Domain\TimeSlot\EventListener;

use App\Domain\TimeSlot\Event\PreTimeSlotConfirmedEvent;
use App\Domain\TimeSlot\Event\PreTimeSlotDeclineEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

class PreTimeSlotConfirmationListener
{
    #[AsEventListener(priority: 100, event: 'app.invitation.event.before.decline')]
    public function declineTimeSlotByDoctor(PreTimeSlotDeclineEvent $event): void
    {
        $timeSlot = $event->getTimeSlot();
        $timeSlot->setConfirmedByDoctor(false);
    }

    #[AsEventListener(priority: 100, event: 'app.invitation.event.before.confirm')]
    public function confirmTimeSlotByDoctor(PreTimeSlotConfirmedEvent $event): void
    {
        $timeSlot = $event->getTimeSlot();
        $timeSlot->setConfirmedByDoctor(true);
    }
}
