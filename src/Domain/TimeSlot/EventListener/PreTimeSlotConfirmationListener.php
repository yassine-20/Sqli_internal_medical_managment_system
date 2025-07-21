<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\EventListener;

use App\Domain\TimeSlot\Event\PreTimeSlotDeclineEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

class PreTimeSlotConfirmationListener
{
    #[AsEventListener(priority: 100, event: 'app.invitation.event.before_decline')]
    public function declineTimeslotByDoctor(PreTimeSlotDeclineEvent $event): void
    {
        $timeSlot = $event->getTimeSlot();
        $timeSlot->setConfirmedByDoctor(false)
            ->setDeclineReason(null);

        $event->setTimeSlot($timeSlot);
    }
}
