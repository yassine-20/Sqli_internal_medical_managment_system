<?php

declare(strict_types=1);

namespace App\Domain\TimeSlot\EventListener;

use App\Domain\TimeSlot\Event\PostTimeSlotDeclineEvent;
use App\DTO\User;
use App\Mailer\Mailer;
use App\Profile\Query\GetUserProfileQuery;
use App\Profile\Query\Handler\GetUserFromLdapQueryHandler;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

class SendDeclineNotificationListener
{
    public function __construct(
        private Mailer $mailer,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $companyEmail,
        #[Autowire(param: 'app.hr.recipients')] private array $recipients,
        #[Autowire(service: GetUserFromLdapQueryHandler::class)] private ProfileQueryHandlerInterface $queryHandler,
    ) {
    }

    #[AsEventListener(event: 'app.invitation.event.after_decline')]
    public function sendNotificaitonToHr(PostTimeSlotDeclineEvent $event): void
    {
        $timeSlot = $event->getTimeSlot();

        /** @var User $collaborator */
        $collaborator = $this->queryHandler
            ->handle(new GetUserProfileQuery($timeSlot->getInvitation()->getCollaborator()));

        /** @var User $doctor */
        $doctor = $this->queryHandler
            ->handle(new GetUserProfileQuery($timeSlot->getInvitation()->getDoctor()));

        $this->mailer->send(
            from: $this->companyEmail,
            to: $this->recipients,
            subject: "Visite médicale refusée - {$collaborator->displayName} et Dr. {$doctor->displayName}",
            htmlToRender: 'emails/doctor_declined.html.twig',
            context: [
                'collabName' => $collaborator->displayName,
                'doctorName' => $doctor->displayName,
                'slot' => \sprintf(
                    'Le %s de %s à %s',
                    $timeSlot->getDay()->format('d/m/Y'),
                    $timeSlot->getStartTime()->format('H:i'),
                    $timeSlot->getEndTime()->format('H:i'),
                ),
                'declineReason' => $timeSlot->getDeclineReason() ?? '(N/A)',
                'invitationId' => $timeSlot->getInvitation()->getId(),
            ]
        );
    }
}
