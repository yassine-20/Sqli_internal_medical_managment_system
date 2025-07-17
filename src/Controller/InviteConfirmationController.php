<?php

namespace App\Controller;

use App\Form\Type\DocConfirmationType;
use App\Form\Type\SlotSelectionType;
use App\Invitation\Event\DoctorConfirmationRequestEvent;
use App\Invitation\Event\DoctorDeclinedEvent;
use App\Invitation\Event\VisitFullyConfirmedEvent;
use App\Invitation\Query\GetInvitationByIdQuery;
use App\Invitation\Query\Handler\DoctrineInvitationGetItemQueryHandler;
use App\Invitation\Query\Handler\InvitationGetItemQueryHandlerInterface;
use App\Mapper\InvitationMapper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Attribute\Route;

final class InviteConfirmationController extends AbstractController
{
    #[Route('/pick-time/{id}', name: 'confirmation_pages', methods: ['GET', 'POST'])]
    public function pickTime(
        int $id,
        #[Autowire(service: DoctrineInvitationGetItemQueryHandler::class)] InvitationGetItemQueryHandlerInterface $handler,
        Request $request,
        EntityManagerInterface $em,
        InvitationMapper $mapper,
        UriSigner $uriSigner,
        EventDispatcherInterface $dispatcher,
    ): Response {
        $invitation = $handler->handle(new GetInvitationByIdQuery($id));

        if ($invitation->isCollaboratorConfirmed() || !$uriSigner->checkRequest($request)) {
            return $this->render('confirmationPages/invalid_invite.html.twig');
        }

        // should be replaced by what HR chosed
        $availableSlots = [
            '2025-07-11 10:00',
            '2025-07-11 14:00',
            '2025-07-12 09:30',
        ];

        $form = $this->createForm(SlotSelectionType::class, null, ['slots' => $availableSlots]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($invitation->isCollaboratorConfirmed() || !$uriSigner->checkRequest($request)) {
                return $this->render('confirmationPages/invalid_invite.html.twig');
            }

            $selectedSlot = $form->get('slot')->getData();

            $invitation->setSelectedSlot($selectedSlot)
                ->confirmByCollaborator();

            $em->flush();

            $invitationDto = $mapper->toDto($invitation);

            $event = new DoctorConfirmationRequestEvent($invitationDto);
            $dispatcher->dispatch($event);

            return $this->render('confirmationPages/thank_you.html.twig', [
                'slot' => $selectedSlot,
            ]);
        }

        return $this->render('confirmationPages/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/doc-confirm/{id}', name: 'doc_confirmation_pages', methods: ['GET', 'POST'])]
    public function docConfirmation(
        int $id,
        #[Autowire(service: DoctrineInvitationGetItemQueryHandler::class)] InvitationGetItemQueryHandlerInterface $handler,
        Request $request,
        EntityManagerInterface $em,
        UriSigner $uriSigner,
        InvitationMapper $mapper,
        EventDispatcherInterface $dispatcher,
    ): Response {
        $invitation = $handler->handle(new GetInvitationByIdQuery($id));

        if ($invitation->isDoctorConfirmed() || !$uriSigner->checkRequest($request)) {
            return $this->render('confirmationPages/invalid_invite.html.twig');
        }

        $slot = $invitation->getSelectedSlot();
        $collabName = $request->query->get('collabName');

        $form = $this->createForm(DocConfirmationType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->get('confirm')->isClicked()) {
                $invitation->confirmByDoctor();

                // invite life cycle is done here
                if ($invitation->isFullyConfirmed()) {
                    $invitationDto = $mapper->toDto($invitation);
                    $event = new VisitFullyConfirmedEvent($invitationDto);
                    $dispatcher->dispatch($event);
                }

                $em->flush();

                return $this->render('confirmationPages/doc_confirmed.html.twig');
            } elseif ($form->get('decline')->isClicked()) {
                // Get decline reason from form
                $declineReason = $form->get('decline_reason')->getData();
                $invitationDto = $mapper->toDto($invitation);

                $event = new DoctorDeclinedEvent(
                    $invitationDto,
                    declineReason: $declineReason ?: 'Aucune raison fournie'
                );
                $dispatcher->dispatch($event);

                $em->flush();

                return $this->render('confirmationPages/doc_declined.html.twig', [
                    'reason' => $declineReason,
                ]);
            }
        }

        return $this->render('confirmationPages/doc_confirmation.html.twig', [
            'slot' => $slot,
            'collabName' => $collabName,
            'form' => $form->createView(),
        ]);
    }
}
