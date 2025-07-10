<?php

namespace App\Controller;

use App\Form\Type\SlotSelectionType;
use App\Repository\InvitationRepository;
use App\Service\SendConfirmationEmail;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InviteConfirmationController extends AbstractController
{
    #[Route('/pick-time/{token}', name: 'confirmation_pages', methods: ['GET', 'POST'])]
    public function pickTime(
        string $token,
         Request $request,
         SendConfirmationEmail $sendConfirmationEmail,
         InvitationRepository $invRepo,
         EntityManagerInterface $em
    ): Response
    {
        $invitation = $invRepo->findOneBy(['token' => $token]);

        if (!$invitation || $invitation->isExpired() || $invitation->isCollaboratorConfirmed()) {
            return $this->render('Confirmation_pages/invalid_invite.html.twig');
        }

            $availableSlots = [
            '2025-07-11 10:00',
            '2025-07-11 14:00',
            '2025-07-12 09:30',
        ];

        $form = $this->createForm(SlotSelectionType::class, null, ['slots' => $availableSlots]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $request->isMethod('POST')) {

            if ($invitation->isExpired()) {
                throw $this->createNotFoundException("Invalid or expired token.");
            }

            $selectedSlot = $form->get('slot')->getData();

            $invitation->setSelectedSlot($selectedSlot)
                ->confirmByCollaborator();
            $em->flush();

            $sendConfirmationEmail->sendToDoc($invitation);

            return $this->render('Confirmation_pages/thank_you.html.twig', [
                'slot' => $selectedSlot,
            ]);
        }

        return $this->render('Confirmation_pages/index.html.twig', [
            'token' => $token,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/doc-confirm/{token}', name: 'doc_confirmation_pages', methods: ['GET', 'POST'])]
    public function docConfirmation(
        string $token,
        Request $request,
        SendConfirmationEmail $sendConfirmationEmail,
        InvitationRepository $invRepo,
        EntityManagerInterface $em
    ): Response
    {
        $invitation = $invRepo->findOneBy(['token' => $token]);

        if( !$invitation || $invitation->isExpired() || $invitation->isDoctorConfirmed()){
            return $this->render('Confirmation_pages/invalid_invite.html.twig');
        }

        $slot = $invitation->getSelectedSlot();
        $collabName = $request->query->get('collabName');


        if ($request->isMethod('POST')) {
            $invitation->confirmByDoctor();

            // when user click on confirme !!
            if($invitation->isFullyConfirmed()){
                $sendConfirmationEmail->sendToRh($invitation);
                $invitation->setToken(null);
            }

            $em->flush();

            return $this->render('Confirmation_pages/doc_confirmed.html.twig');
        }

        return $this->render('Confirmation_pages/doc_confirmation.html.twig' , [
            'token' => $token,
            'slot' => $slot,
            'collabName' => $collabName,
        ]);
    }
}
