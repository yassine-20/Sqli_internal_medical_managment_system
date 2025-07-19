<?php

namespace App\Controller;

use App\Domain\Invitation\Command\CreateInvitationCommand;
use App\Domain\Invitation\Command\Handler\InvitationCommandHandlerInterface;
use App\Entity\Invitation;
use App\Form\Type\InvitationType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/invitation', name: 'app.invitation.')]
final class InvitationController extends AbstractController
{
    public function __construct(private InvitationCommandHandlerInterface $handler)
    {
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
}
