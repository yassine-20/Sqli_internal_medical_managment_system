<?php

namespace App\Controller;

use App\DTO\Invitation as InvitationDTO;
use App\Invitation\Command\AddInvitationCommand;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class InvitationController extends AbstractController
{
    #[Route('/invitation/add', name: 'invitation_add')]
    public function addInvitation(
        Request $request,
        AddInvitationCommand $command,
    ): Response {
        $invitationDto = new InvitationDTO();

        $form = $this->createForm(InvitationType::class, $invitationDto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $command->execute($invitationDto);

                $this->addFlash('success', 'Invitation and time slots created successfully.');

                return $this->redirectToRoute('app.appointment.list');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Error: '.$e->getMessage());
            }
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
