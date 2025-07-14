<?php

namespace App\Controller;

use App\DTO\SpontaneousVisit;
use App\Form\Type\SpontaneousVisitType;
use App\SpontaneousVisit\Command\CreateSpontaneousVisitCommand;
use App\SpontaneousVisit\Command\Handler\SpontaneousVisitCommandHandlerInterface;
use App\SpontaneousVisit\Command\SpontaneousVisitCommandInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/visite-spontanee', name: 'spontaneous_visit_')]
final class SpontaneousVisitController extends AbstractController
{
    public function __construct(
        private readonly SpontaneousVisitCommandHandlerInterface $handler,
    ) {
    }

    #[Route('/nouvelle', name: 'new')]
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
