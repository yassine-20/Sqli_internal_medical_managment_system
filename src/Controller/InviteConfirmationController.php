<?php

namespace App\Controller;

use App\Domain\Invitation\Query\Handler\DoctrineInvitationGetItemQueryHandler;
use App\Domain\Invitation\Query\Handler\InvitationGetItemQueryHandlerInterface;
use App\Domain\TimeSlot\Command\ApproveTimeSlotCommand;
use App\Domain\TimeSlot\Command\ConfirmTimeSlotByCollaboratorCommand;
use App\Domain\TimeSlot\Command\ConfirmTimeSlotCommandInterface;
use App\Domain\TimeSlot\Command\DeclineTimeSlotCommand;
use App\Domain\TimeSlot\Command\Handler\ConfirmTimeSlotCommandHandlerInterface;
use App\Domain\TimeSlot\Command\Handler\DefaultConfirmCommandHandler;
use App\DTO\SelectedTimeSlot;
use App\Entity\Invitation;
use App\Entity\TimeSlot;
use App\Form\Type\DocConfirmationType;
use App\Form\Type\SlotSelectionType;
use App\Service\LdapUserHelper;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class InviteConfirmationController extends AbstractController
{
    #[IsGranted(message: 'Page non trouvée', attribute: 'IS_INVITATION_OWNER', statusCode: Response::HTTP_NOT_FOUND, subject: 'invitation')]
    #[Route('/pick-time/{id}', name: 'confirmation_pages', methods: ['GET', 'POST'])]
    public function pickTime(
        // @TODO we need to change the logic to handle the DTO instead of the entity.
        Invitation $invitation,
        Request $request,
        UriSigner $uriSigner,
        #[Autowire(service: DefaultConfirmCommandHandler::class)]
        ConfirmTimeSlotCommandHandlerInterface $commandHandler,
        #[Autowire(service: ConfirmTimeSlotByCollaboratorCommand::class)]
        ConfirmTimeSlotCommandInterface $command,
    ): Response {
        $uriSigner->verify($request);

        $selectedTimeSlot = new SelectedTimeSlot();

        $form = $this->createForm(
            data: $selectedTimeSlot,
            type: SlotSelectionType::class,
            options: [
                'choices' => $invitation->getFuturScheduledTimeSlots()->toArray(),
            ]
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // @TODO  : here we need to update also the invitation with a flag that will mention *Collaborator has confirmed a timeslot*
            // This will prevent re confirming another timeslot
            $commandHandler->handle($command, $selectedTimeSlot->selectedTimeSlot);

            return $this->render('confirmation_pages/thank_you.html.twig', [
                'slot' => $selectedTimeSlot->selectedTimeSlot,
            ]);
        }

        return $this->render('confirmation_pages/list.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/doc-confirm/{id}/time-slot/{slot}', name: 'doc_confirmation_pages', methods: ['GET', 'POST'])]
    #[IsGranted(subject: 'invitation', message: 'Page non trouvée', statusCode: Response::HTTP_NOT_FOUND, attribute: 'HAS_ABILITY_TO_CONFIRM')]
    public function docConfirmation(
        // @TODO we need to change the logic to handle the DTO instead of the entity.
        Invitation $invitation,
        #[Autowire(service: DoctrineInvitationGetItemQueryHandler::class)]
        InvitationGetItemQueryHandlerInterface $handler,
        Request $request,
        UriSigner $uriSigner,
        TimeSlot $slot,
        #[Autowire(service: DefaultConfirmCommandHandler::class)] ConfirmTimeSlotCommandHandlerInterface $commandHandler,
        #[Autowire(service: ApproveTimeSlotCommand::class)] ConfirmTimeSlotCommandInterface $confirmCommand,
        #[Autowire(service: DeclineTimeSlotCommand::class)] ConfirmTimeSlotCommandInterface $declineCommand,
        #[Autowire(service: LdapUserHelper::class)] LdapUserHelper $ldapHelper,
    ): Response {
        $uriSigner->verify($request);

        $form = $this->createForm(DocConfirmationType::class, $slot);
        $form->handleRequest($request);

        $doctorCn = $invitation->getDoctor();
        $collabCn = $invitation->getCollaborator();

        $doctorName = $ldapHelper->getDisplayName($doctorCn);
        $collabName = $ldapHelper->getDisplayName($collabCn);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->get('confirm')->isClicked()) {
                $commandHandler->handle($confirmCommand, $slot);

                return $this->render('confirmationPages/doc_confirmed.html.twig', [
                    'time_slot' => $slot,
                    'collabName' => $collabName,
                    'doctorName' => $doctorName,
                ]);
            } elseif ($form->get('decline')->isClicked()) {
                $commandHandler->handle($declineCommand, $slot);

                return $this->render('confirmationPages/doc_declined.html.twig', [
                    'reason' => $slot->getDeclineReason(),
                ]);
            }
        }

        return $this->render('confirmationPages/doc_confirmation.html.twig', [
            'slot' => $slot,
            'collabName' => $invitation->getCollaborator(),
            'form' => $form->createView(),
            'collabName' => $collabName,
        ]);
    }
}
