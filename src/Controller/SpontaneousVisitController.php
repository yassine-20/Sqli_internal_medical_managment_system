<?php

namespace App\Controller;

use App\DTO\SpontaneousVisit;
use App\Form\Type\SpontaneousVisitType;
use App\Visit\Request\SpontaneousVisit\Command\CreateSpontaneousVisitCommand;
use App\Visit\Request\SpontaneousVisit\Command\Handler\SpontaneousVisitCommandHandlerInterface;
use App\Visit\Request\SpontaneousVisit\Command\SpontaneousVisitCommandInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/visite-spontaneous', name: 'spontaneous_visit_')]
#[IsGranted('ROLE_COLLABORATOR')]
final class SpontaneousVisitController extends AbstractController
{
    public function __construct(
        private readonly SpontaneousVisitCommandHandlerInterface $handler,
    ) {
    }

    #[Route('/new', name: 'new')]
    public function new(
        Request $request,
        #[Autowire(service: CreateSpontaneousVisitCommand::class)]
        SpontaneousVisitCommandInterface $command,
    ): Response {
        $dto = new SpontaneousVisit();

        $form = $this->createForm(SpontaneousVisitType::class, $dto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $dto->collaboratorName = $user ? $user->getUserIdentifier() : 'Anonyme';

            $this->handler->handle($command, $dto);

            $this->addFlash('success', 'Demande envoyee avec succes.');

            return $this->redirectToRoute('spontaneous_visit_new');
        }

        return $this->render('spontaneous_visit/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
