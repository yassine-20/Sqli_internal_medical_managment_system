<?php

namespace App\Controller;

use App\Domain\Invitation\Command\CreateInvitationCommand;
use App\Domain\Invitation\Command\Handler\InvitationCommandHandlerInterface;
use App\Domain\Invitation\Command\UpdateInvitationCommand;
use App\DTO\BaseInvitation as BaseInvitationDTO;
use App\Entity\Invitation;
use App\Form\Type\InvitationType;
use App\Invitation\Query\Collection\GetAllInvitationsQuery;
use App\Invitation\Query\Collection\Handler\GetAllInvitationsQueryHandler;
use App\Invitation\Query\Collection\Handler\InvitationCollectionQueryHandlerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/invitation', name: 'app.invitation.')]
final class InvitationController extends AbstractController
{
    public function __construct(private InvitationCommandHandlerInterface $handler)
    {
    }

    #[Route('/new', name: 'new')]
    #[IsGranted('ROLE_HR', statusCode: Response::HTTP_NOT_FOUND, message: 'Page non trouvée')]
    public function index(Request $request, SessionInterface $session): Response
    {
        $invitation = new BaseInvitationDTO();
        $form = $this->createForm(InvitationType::class, $invitation);

        //        dd($form);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $_token = $request->request->all()['invitation']['_token'] ?? null;
            // dd($invitation, $request->request->all()['invitation'][ "_token"]);
            $session->set('invitation_step1_data', [
                'collaborator' => $invitation->collaborator,
                'doctor' => $invitation->doctor,
                'visitType' => $invitation->visitType,
                '_token' => $_token,
            ]);

            return $this->redirectToRoute('app.invitation.step2');
        }

        return $this->render('invitation/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/new/calendar', name: 'step2')]
    #[IsGranted('ROLE_HR')]
    public function calendar(Request $request): Response
    {
        $session = $request->getSession();

        $step1Data = $session->get('invitation_step1_data');

        if (!$step1Data) {
            // Prevent access to step2 directly
            return $this->redirectToRoute('app.invitation.new');
        }

//        dd($step1Data);

        return $this->render('invitation/calendar.html.twig', [
            'visitType' => $step1Data['visitType'],
            'collaboratorId' => $step1Data['collaborator'],
            'doctorId' => $step1Data['doctor'],
        ]);
    }

    #[Route('/invitation/save-timeslots', name: 'save_timeslots', methods: ['POST'])]
    #[IsGranted('ROLE_HR')]
    public function saveTimeslots(Request $request, SessionInterface $session): Response
    {
        $step1Data = $session->get('invitation_step1_data');

        if (!$step1Data) {
            return $this->redirectToRoute('app.invitation.new');
        }

        $timeslots = json_decode($request->request->get('timeslots'), true);

        // You can now process: $step1Data + $timeslots (save to DB)
        // Example: dispatch Command to handler, or directly persist entities.

        // Clear session after save
        $session->remove('invitation_step1_data');

        $this->addFlash('success', 'Invitation & créneaux enregistrés.');

        return $this->redirectToRoute('app.invitation.new');
    }

    #[Route('/list', name: 'list')]
    public function listInvitations(
        #[Autowire(service: GetAllInvitationsQueryHandler::class)]
        InvitationCollectionQueryHandlerInterface $handler,
    ): Response {
        $invitations = $handler->handle(new GetAllInvitationsQuery());

        return $this->render('invitation/list.html.twig', [
            'invitations' => $invitations,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit')]
    public function edit(
        Invitation $invitation,
        Request $request,
        EntityManagerInterface $entityManager,
        UpdateInvitationCommand $updateInvitationCommand,
    ): Response {
        if (!$invitation->isEditable()) {
            $this->addFlash('error', 'Cette invitation ne peut pas être modifiée.');

            return $this->redirectToRoute('app.invitation.list');
        }

        $form = $this->createForm(InvitationType::class, $invitation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handler->handle($updateInvitationCommand, $invitation);
            $this->addFlash('success', 'Invitation modifiée avec succès.');

            return $this->redirectToRoute('app.invitation.list');
        }

        return $this->render('invitation/edit.html.twig', [
            'form' => $form->createView(),
            'invitation' => $invitation,
        ]);
    }
}
