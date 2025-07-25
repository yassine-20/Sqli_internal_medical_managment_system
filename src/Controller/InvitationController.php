<?php

namespace App\Controller;

use App\Domain\Invitation\Command\CreateInvitationCommand;
use App\Domain\Invitation\Command\Handler\InvitationCommandHandlerInterface;
use App\Domain\Invitation\Command\UpdateInvitationCommand;
use App\Domain\Invitation\Event\InvitationCreatedEvent;
use App\Domain\Invitation\Event\TimeSlotCreatedEvent;
use App\Domain\Invitation\Reminder\Reminder;
use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation;
use App\Form\Type\InvitationType;
use App\Invitation\Query\Collection\GetAllInvitationsQuery;
use App\Invitation\Query\Collection\Handler\GetAllInvitationsQueryHandler;
use App\Invitation\Query\Collection\Handler\InvitationCaseEnum;
use App\Invitation\Query\Collection\Handler\InvitationCollectionQueryHandlerInterface;
use App\Mapper\InvitationMapper;
use App\Mapper\TimeSlotMapper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/invitation', name: 'app.invitation.')]
final class InvitationController extends AbstractController
{
    public function __construct(
        private InvitationCommandHandlerInterface $handler,
        private InvitationMapper $invitationMapper,
        private TimeSlotMapper $timeSlotMapper,
        private EventDispatcherInterface $dispatcher,
    ) {
    }

    #[Route('/new', name: 'new')]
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

    #[Route('/list/{status}', name: 'list')]
    public function listInvitations(
        #[Autowire(service: GetAllInvitationsQueryHandler::class)]
        InvitationCollectionQueryHandlerInterface $handler,
        InvitationCaseEnum $status,
    ): Response {
        $invitations = $handler->handle(new GetAllInvitationsQuery(), $status);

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

    #[Route('/{id}/send-reminder', name: 'reminder')]
    public function sendReminder(
        Invitation $invitation,
        ObjectMapperInterface $mapper,
        Reminder $reminder,
    ): Response {
        if (!$invitation->isEditable()) {
            $this->addFlash('error', 'Impossible d\'envoyer un rappel : invitation non modifiable.');

            return $this->redirectToRoute('app.invitation.list');
        }

        /** @var InvitationDTO $outputObject */
        $outputObject = $mapper->map($invitation);

        $reminder->remind($outputObject);

        /*foreach ($invitation->getTimeSlots() as $timeSlot) {
            $timeSlotDto = $this->timeSlotMapper->toDTO($timeSlot);
            $this->dispatcher->dispatch(new TimeSlotCreatedEvent($outputObject, $timeSlotDto), 'app.event.doctor.confirmation');
        }*/

        die;
        return $this->redirectToRoute('app.invitation.list');
    }
}
