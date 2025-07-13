<?php

namespace App\Controller;

use App\Enum\RecipientType;
use App\Form\Type\DocConfirmationType;
use App\Form\Type\SlotSelectionType;
use App\Invitation\Query\GetInvitationByTokenQuery;
use App\Invitation\Query\Handler\DoctrineInvitationGetItemQueryHandler;
use App\Invitation\Query\Handler\InvitationGetItemQueryHandlerInterface;
use App\Service\SendConfirmationEmail;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\UriSigner;

final class InviteConfirmationController extends AbstractController
{
    #[Route('/pick-time/{token}', name: 'confirmation_pages', methods: ['GET', 'POST'])]
    public function pickTime(
        string $token,
        #[Autowire(service: DoctrineInvitationGetItemQueryHandler::class)] InvitationGetItemQueryHandlerInterface $handler,
         Request $request,
         SendConfirmationEmail $sendConfirmationEmail,
         EntityManagerInterface $em,
        UriSigner $uriSigner
    ): Response
    {
        $invitation = $handler->handle(new GetInvitationByTokenQuery($token));

        if ($invitation->isExpired() || $invitation->isCollaboratorConfirmed() || !$invitation->getToken() || !$uriSigner->checkRequest($request)) {
            return $this->render('confirmationPages/invalid_invite.html.twig');
        }

            $availableSlots = [
            '2025-07-11 10:00',
            '2025-07-11 14:00',
            '2025-07-12 09:30',
        ];

        $form = $this->createForm(SlotSelectionType::class, null, ['slots' => $availableSlots]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($invitation->isExpired() || $invitation->isCollaboratorConfirmed() || !$invitation->getToken() || !$uriSigner->checkRequest($request)) {
                return $this->render('confirmationPages/invalid_invite.html.twig');
            }

            $selectedSlot = $form->get('slot')->getData();

            $invitation->setSelectedSlot($selectedSlot)
                ->confirmByCollaborator();
            $em->flush();

            $sendConfirmationEmail->sendInvitationConfirmation($invitation,RecipientType::DOCTOR);

            return $this->render('confirmationPages/thank_you.html.twig', [
                'slot' => $selectedSlot,
            ]);
        }

        return $this->render('confirmationPages/index.html.twig', [
            'token' => $token,
            'form' => $form->createView(),
        ]);
    }



    #[Route('/doc-confirm/{token}', name: 'doc_confirmation_pages', methods: ['GET', 'POST'])]
    public function docConfirmation(
        string $token,
        #[Autowire(service: DoctrineInvitationGetItemQueryHandler::class)] InvitationGetItemQueryHandlerInterface $handler,
        Request $request,
        SendConfirmationEmail $sendConfirmationEmail,
        EntityManagerInterface $em,
        UriSigner $uriSigner
    ): Response
    {
        $invitation = $handler->handle(new GetInvitationByTokenQuery($token));

        if(!$invitation || $invitation->isExpired() || $invitation->isDoctorConfirmed() || !$invitation->getToken() || !$uriSigner->checkRequest($request)){
            return $this->render('confirmationPages/invalid_invite.html.twig');
        }

        $slot = $invitation->getSelectedSlot();
        $collabName = $request->query->get('collabName');

        $form = $this->createForm(DocConfirmationType::class);
        $form->handleRequest($request);


        if ($form->isSubmitted() && $form->isValid()) {

            if ($form->get('confirm')->isClicked()) {
                $invitation->confirmByDoctor();

                if($invitation->isFullyConfirmed()){
                    $sendConfirmationEmail->sendInvitationConfirmation($invitation,RecipientType::RH);
                    $invitation->setToken(null);
                }

                $em->flush();

                return $this->render('confirmationPages/doc_confirmed.html.twig');

            } elseif ($form->get('decline')->isClicked()) {
                // if Doc Declined
            }

        }

        return $this->render('confirmationPages/doc_confirmation.html.twig' , [
            'token' => $token,
            'slot' => $slot,
            'collabName' => $collabName,
            'form' => $form->createView(),
        ]);
    }
}
