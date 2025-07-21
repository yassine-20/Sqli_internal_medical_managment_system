<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\Command;

use App\Domain\TimeSlot\Event\PostTimeSlotDeclineEvent;
use App\Domain\TimeSlot\Event\PreTimeSlotDeclineEvent;
use App\Entity\TimeSlot;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class DeclineTimeSlotCommand implements ConfirmTimeSlotCommandInterface
{
    public function __construct(
        private EventDispatcherInterface $dispatcher,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function execute(TimeSlot $timeSlot): void
    {
        $preDeclineEvent = new PreTimeSlotDeclineEvent($timeSlot);
        $this->dispatcher->dispatch($preDeclineEvent, eventName: 'app.invitation.event.before_decline');

        $this->entityManager->flush();

        $preDeclineEvent = new PostTimeSlotDeclineEvent($timeSlot);
        $this->dispatcher->dispatch($preDeclineEvent, eventName: 'app.invitation.event.after_decline');
    }
}
