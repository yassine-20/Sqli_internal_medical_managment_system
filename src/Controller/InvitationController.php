<?php

declare(strict_types=1);

namespace App\Controller;

use App\Domain\Invitation\Command\CreateInvitationCommand;
use App\Domain\Invitation\Command\Handler\InvitationCommandHandlerInterface;
use App\Domain\Invitation\Command\UpdateInvitationCommand;
use App\Entity\Invitation;
use App\Form\Type\InvitationType;
use App\Invitation\Query\Collection\GetAllInvitationsQuery;
use App\Invitation\Query\Collection\GetConfirmedByBothInvitationsQuery;
use App\Invitation\Query\Collection\GetConfirmedByCollaboratorOnlyQuery;
use App\Invitation\Query\Collection\GetFullyPendingInvitationsQuery;
use App\Invitation\Query\Collection\Handler\GetAllInvitationsQueryHandler;
use App\Invitation\Query\Collection\Handler\GetConfirmedByBothInvitationsQueryHandler;
use App\Invitation\Query\Collection\Handler\GetConfirmedByCollaboratorOnlyQueryHandler;
use App\Invitation\Query\Collection\Handler\GetFullyPendingInvitationsQueryHandler;
use App\Invitation\Query\Collection\Handler\InvitationCollectionQueryHandlerInterface;
use App\Service\Reminder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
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
    public function index(Request $request, CreateInvitationCommand $invitationCommand): Response
    {
        $invitation = new Invitation();

        $form = $this->createForm(InvitationType::class, $invitation);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handler->handle($invitationCommand, $invitation);

            $this->addFlash('success', 'Invitation created.');

            return $this->redirectToRoute('app.invitation.new');
        }

        return $this->render('invitation/index.html.twig', [
            'form' => $form,
        ]);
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
    #[IsGranted(subject: 'invitation', attribute: 'CAN_EDIT_INVITATION', message: 'Cette invitation ne peut etre modifiée')]
    public function edit(
        Invitation $invitation,
        Request $request,
        UpdateInvitationCommand $updateInvitationCommand,
    ): Response {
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

    #[Route('/pending', name: 'pending')]
    public function fullyPending(
        #[Autowire(service: GetFullyPendingInvitationsQueryHandler::class)]
        InvitationCollectionQueryHandlerInterface $handler,
    ): Response {
        $invitations = $handler->handle(new GetFullyPendingInvitationsQuery());

        return $this->render('invitation/partially_confirmed.list.html.twig', [
            'invitations' => $invitations,
        ]);
    }

    #[Route('/confirmed/collaborator', name: 'confirmed_by_collaborator')]
    public function confirmedByCollaborator(
        #[Autowire(service: GetConfirmedByCollaboratorOnlyQueryHandler::class)]
        InvitationCollectionQueryHandlerInterface $handler,
    ): Response {
        $invitations = $handler->handle(new GetConfirmedByCollaboratorOnlyQuery());

        return $this->render('invitation/partially_confirmed.list.html.twig', [
            'invitations' => $invitations,
        ]);
    }

    #[Route('/confirmed/both', name: 'confirmed_by_both')]
    public function confirmedByBoth(
        #[Autowire(service: GetConfirmedByBothInvitationsQueryHandler::class)]
        InvitationCollectionQueryHandlerInterface $handler,
    ): Response {
        $invitations = $handler->handle(new GetConfirmedByBothInvitationsQuery());

        return $this->render('invitation/list.html.twig', [
            'invitations' => $invitations,
        ]);
    }

    #[Route('/{id}/send-reminder', name: 'reminder')]
    /*    #[IsGranted('ROLE_HR')] */
    public function sendReminder(
        Invitation $invitation,
        Reminder $reminder,
        ObjectMapperInterface $mapper,
    ): Response {
        if (!$invitation->isEditable()) {
            $this->addFlash('error', 'Impossible d\'envoyer un rappel : invitation non modifiable.');

            return $this->redirectToRoute('app.invitation.list');
        }

        $invitationDto = $mapper->map($invitation);
        $reminder->remind($invitationDto);

        $this->addFlash('success', 'Rappel envoyé avec succès.');

        return $this->redirectToRoute('app.invitation.list');
    }
}
