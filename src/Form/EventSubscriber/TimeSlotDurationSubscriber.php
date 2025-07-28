<?php

namespace App\Form\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class TimeSlotDurationSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::SUBMIT => 'onSubmit',
        ];
    }

    public function onSubmit(FormEvent $event): void
    {
        $slot = $event->getData();

        if (!$slot) {
            return;
        }

        $start = $slot->getStartTime();
        $duration = $slot->getDuration();

        if ($start && $duration && !$slot->getEndTime()) {
            $end = (clone $start)->modify("+{$duration} minutes");
            $slot->setEndTime($end);
        }

        $event->setData($slot);
    }
}
