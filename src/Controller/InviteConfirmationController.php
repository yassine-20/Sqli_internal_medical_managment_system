<?php

namespace App\Controller;

use App\Domain\Invitation\Query\GetInvitationByIdQuery;
use App\Domain\Invitation\Query\Handler\DoctrineInvitationGetItemQueryHandler;
use App\Domain\Invitation\Query\Handler\InvitationGetItemQueryHandlerInterface;
use App\Domain\TimeSlot\Command\ApproveTimeSlotCommand;
use App\Domain\TimeSlot\Command\ConfirmTimeSlotByCollaboratorCommand;
use App\Domain\TimeSlot\Command\ConfirmTimeSlotCommandInterface;
use App\Domain\TimeSlot\Command\DeclineTimeSlotCommand;
use App\Domain\TimeSlot\Command\Handler\ConfirmTimeSlotCommandHandlerInterface;
use App\Domain\TimeSlot\Command\Handler\DefaultConfirmCommandHandler;
use App\DTO\SelectedTimeSlot;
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

final class InviteConfirmationController extends AbstractController
{
    #[Route('/pick-time/{id}', name: 'confirmation_pages', methods: ['GET', 'POST'])]
    public function pickTime(
        int $id,
        #[Autowire(service: DoctrineInvitationGetItemQueryHandler::class)]
        InvitationGetItemQueryHandlerInterface $handler,
        Request $request,
        UriSigner $uriSigner,
        #[Autowire(service: DefaultConfirmCommandHandler::class)] ConfirmTimeSlotCommandHandlerInterface $commandHandler,
        #[Autowire(service: ConfirmTimeSlotByCollaboratorCommand::class)] ConfirmTimeSlotCommandInterface $command,
    ): Response {
        $uriSigner->verify($request);

        $invitation = $handler->handle(new GetInvitationByIdQuery($id));

        $selectedTimeSlot = new SelectedTimeSlot();

        $form = $this->createForm(
            data: $selectedTimeSlot,
            type: SlotSelectionType::class,
            options: [
                'choices' => $invitation->getTimeSlots()->toArray(),
            ]
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $commandHandler->handle($command, $selectedTimeSlot->selectedTimeSlot);

            return $this->render('confirmationPages/thank_you.html.twig', [
                'slot' => $selectedTimeSlot->selectedTimeSlot,
            ]);
        }

        return $this->render('confirmationPages/index.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/doc-confirm/{id}/time-slot/{slot}', name: 'doc_confirmation_pages', methods: ['GET', 'POST'])]
    public function docConfirmation(
        int $id,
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

        $invitation = $handler->handle(new GetInvitationByIdQuery($id));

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
            'form' => $form->createView(),
            'collabName' => $collabName,
            'doctorName' => $doctorName,
        ]);
    }
}
