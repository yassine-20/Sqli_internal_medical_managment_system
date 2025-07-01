<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\AppointmentCommandInterface;
use App\Appointment\Command\DeleteAppointmentCommand;
use App\Appointment\Command\EditAppointmentCommand;
use App\Appointment\Command\Handler\AppointmentCommandHandlerInterface;
use App\Appointment\Query\Collection\BaseAppointmentsQuery;
use App\Appointment\Query\Collection\Handler\BaseAppointmentsCollectionQueryHandlerInterface;
use App\Appointment\Query\Collection\Handler\DefaultAppointmentsCollectionQueryHandler;
use App\DTO\AppointmentInput;
use App\Form\Type\AppointmentType;
use App\Repository\AppointmentRepository;
use App\Resolver\AppointmentInputResolver;
use App\Service\AppointmentService;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\HttpKernel\Attribute\ValueResolver;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Appointment\Query\Item\Handler\DoctrineAppointmentGetItemQueryHandler;
use App\Appointment\Query\Item\Handler\AppointmentGetItemQueryHandlerInterface;
use App\Appointment\Query\Item\AppointmentGetByIdentifierQueryGetItem;
use App\Appointment\Command\Handler\DefaultHandler;
use App\Appointment\Command\ConfirmAppointmentCommand;



#[Route('/appointments', name: 'app.appointment.')]
class AppointmentController extends AbstractController
{
    private AppointmentRepository $appointmentRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(
        private readonly AppointmentCommandHandlerInterface $appointmentCommandHandler,
        AppointmentRepository $appointmentRepository,
        EntityManagerInterface $entityManager,
    ) {
        $this->appointmentRepository = $appointmentRepository;
        $this->entityManager = $entityManager;
    }

    #[Route('/list', name: 'list')]
    public function listAppointments(
        #[Autowire(service: DefaultAppointmentsCollectionQueryHandler::class)]
        BaseAppointmentsCollectionQueryHandlerInterface $handler,
    ): Response {
        $appointments = $handler->handle(new BaseAppointmentsQuery());

        return $this->render('hr/appointment/list.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/{appointment}/view', name: 'show', requirements: ['appointment' => '\d+'])]
    public function show(
        #[ValueResolver(resolver: AppointmentInputResolver::class)]
        AppointmentInput $appointment,
    ): Response {
        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }

    #[Route('/add', name: 'add')]
    public function addAppointment(
        Request $request,
        #[Autowire(service: AddAppointmentCommand::class)] AppointmentCommandInterface $command,
        GetSegregatedUsersQueryHandler $queryHandler,
    ): Response {
        $appointment = new AppointmentInput();

        $form = $this->createForm(AppointmentType::class, $appointment);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->appointmentCommandHandler->handle($command, $appointment);

            $this->addFlash('success', 'appointments successfully added');

            return $this->redirectToRoute('app.appointment.add');
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route(
        path: '/{appointment}/edit',
        name: 'edit',
        requirements: ['appointment' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function editAppointment(
        Request $request,
        #[ValueResolver(resolver: AppointmentInputResolver::class)]
        AppointmentInput $appointment,
        #[Autowire(service: EditAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        $form = $this->createForm(AppointmentType::class, $appointment);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->appointmentCommandHandler->handle($command, $appointment);

            $this->addFlash('success', 'Appointment successfully updated');

            return $this->redirectToRoute('app.appointment.list');
        }

        return $this->render('hr/appointment/edit_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route(
        path: '/{appointment}/delete',
        name: 'delete',
        requirements: ['appointment' => '\d+'],
        methods: ['POST'],
    )]
    public function deleteAppointment(
        Request $request,
        #[ValueResolver(resolver: AppointmentInputResolver::class)] AppointmentInput $appointment,
        #[Autowire(service: DeleteAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_appointment_'.$appointment->identifier,
            $request->request->get('_token'),
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $this->appointmentCommandHandler->handle($command, $appointment);

        $this->addFlash('success', 'Appointment deleted');

        return $this->redirectToRoute('app.appointment.list');
    }

    // for the confirmation link
    #[Route('/confirm/{appointmentId}', name: 'confirm', requirements: ['appointmentId' => '\d+'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function confirm(
        int $appointmentId,
        Request $request,
        UriSigner $uriSigner,
        #[Autowire(service: DoctrineAppointmentGetItemQueryHandler::class)]
        AppointmentGetItemQueryHandlerInterface $handler
    ): Response {
        if (!$uriSigner->checkRequest($request)) {
            throw new AccessDeniedHttpException('Lien invalide ou expiré.');
        }

        $query = new AppointmentGetByIdentifierQueryGetItem((string)$appointmentId);
        $appointment = $handler->handle($query);

        if (!$appointment) {
            throw $this->createNotFoundException('Appointment not found');
        }

        $appointment->identifier = (string)$appointmentId;

        return $this->render('appointment/confirm.html.twig', [
            'appointment' => $appointment,
        ]);
    }


    #[Route('/confirm/{appointmentId}/submit', name: 'confirm_submit', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function confirmSubmit(
        int $appointmentId,
        Request $request,
        AppointmentService $appointmentService,
        #[Autowire(service: ConfirmAppointmentCommand::class)]
        ConfirmAppointmentCommand $command,
        #[ValueResolver(resolver: AppointmentInputResolver::class)]
        AppointmentInput $appointment
    ): Response {
        $appointment->identifier = (string)$appointmentId; // Match resolver's string expectation
        $appointment->action = $request->request->get('action');

        if (!$this->isCsrfTokenValid('confirm_' . $appointmentId, $request->request->get('_token'))) {
            $this->addFlash('error', 'Token invalide. Veuillez réessayer.');
            $signedUrl = $appointmentService->generateConfirmationLink($appointmentId);
            return $this->redirect($signedUrl);
        }

        $command->execute($appointment);

        $this->addFlash(
            $appointment->action === 'confirm' ? 'success' : 'info',
            $appointment->action === 'confirm' ? 'Votre présence a été confirmée.' : 'Vous avez décliné le rendez-vous.'
        );

        $signedUrl = $appointmentService->generateConfirmationLink($appointmentId);
        return $this->redirect($signedUrl);
    }

    #[Route('/test/generate-link', name: 'test_generate_link')]
    public function generateLink(AppointmentService $appointmentService): Response
    {
        try {
            $link = $appointmentService->generateConfirmationLink(7);

            return new Response("<html><body>Test Link: <a href='$link' target='_blank'>$link</a></body></html>");
        } catch (\Exception $e) {
            return new Response('Error generating link: ' . $e->getMessage());
        }
    }
}
