<?php

namespace App\Controller;

use App\DTO\SpontaneousVisit;
use App\Form\Type\SpontaneousVisitType;
use App\Visit\Request\SpontaneousVisit\Command\CreateSpontaneousVisitCommand;
use App\Visit\Request\SpontaneousVisit\Command\Handler\VisitRequestCommandHandlerInterface;
use App\Visit\Request\SpontaneousVisit\Command\VisitRequestCommandInterface;
use App\Visit\Request\SpontaneousVisit\Query\Collection\DefaultPendingVisitsQueryHandler;
use App\Visit\Request\SpontaneousVisit\Query\Collection\PendingVisitsQueryHandlerInterface;
use App\Visit\Request\SpontaneousVisit\Query\PendingSpontaneousVisitsQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/visite-spontaneous', name: 'spontaneous_visit_')]
final class SpontaneousVisitController extends AbstractController
{
    public function __construct(
        private readonly VisitRequestCommandHandlerInterface $handler,
    ) {
    }

    #[Route('/new', name: 'new')]
    #[IsGranted('ROLE_COLLABORATOR')]
    public function new(
        Request $request,
        #[Autowire(service: CreateSpontaneousVisitCommand::class)]
        VisitRequestCommandInterface $command,
    ): Response {
        $dto = new SpontaneousVisit();

        $form = $this->createForm(SpontaneousVisitType::class, $dto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $dto->collaboratorIdentifier = $user->getUserIdentifier();

            $this->handler->handle($command, $dto);

            $this->addFlash('success', 'Demande envoyee avec succes.');

            /*return $this->redirectToRoute('spontaneous_visit_new');*/
        }

        return $this->render('spontaneous_visit/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    public function showRecentlyAddedSpontaneousVisits(
        #[Autowire(service: DefaultPendingVisitsQueryHandler::class)] PendingVisitsQueryHandlerInterface $handler,
    ): Response {
        $query = new PendingSpontaneousVisitsQuery();

        $visits = $handler->handle($query);

        return $this->render('spontaneous_visit/show.html.twig', [
            'entries' => $visits,
        ]);
    }
}
