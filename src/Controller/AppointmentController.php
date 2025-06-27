<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\AppointmentCommandInterface;
use App\Appointment\Command\DeleteAppointmentCommand;
use App\Appointment\Command\EditAppointmentCommand;
use App\Appointment\Command\Handler\AppointmentCommandHandlerInterface;
use App\Appointment\Query\GetAllAppointmentsQuery;
use App\Appointment\Query\GetAllCollaboratorsQuery;
use App\Appointment\Query\GetAllDoctorsQuery;
use App\Appointment\Query\GetAppointmentByIdQuery;
use App\Appointment\Query\Handler\GetAllAppointmentsHandler;
use App\Appointment\Query\Handler\GetAllCollaboratorsHandler;
use App\Appointment\Query\Handler\GetAllDoctorsHandler;
use App\Appointment\Query\Handler\GetAppointmentByIdHandler;
use App\DTO\AppointmentInput;
use App\Form\Type\AppointmentType;
use App\Repository\AppointmentRepository;
use App\Resolver\AppointmentInputResolver;
use App\Security\Ldap\LdapEntryProviderInterface;
use App\Service\AppointmentService;
use App\Transformer\UserTransformer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Attribute\ValueResolver;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/appointments', name: 'app.appointment.')]
class AppointmentController extends AbstractController
{
    public function __construct(
        private readonly AppointmentCommandHandlerInterface $addHandler,
        private readonly GetAllAppointmentsHandler $getAllHandler,
        private readonly GetAppointmentByIdHandler $getByIdHandler,
        private readonly EntityManagerInterface $entityManager,
        private readonly ObjectMapperInterface $mapper,
        private readonly AppointmentRepository $appointmentRepository,
        private readonly LdapEntryProviderInterface $ldapEntryProvider,
        private readonly GetAllCollaboratorsHandler $collaboratorsHandler,
        private readonly GetAllDoctorsHandler $doctorsHandler,
    ) {
    }

    #[Route('/list', name: 'list')]
    public function listAppointments(): Response
    {
        $query = new GetAllAppointmentsQuery($this->appointmentRepository);
        $appointments = $this->getAllHandler->handle($query);

        return $this->render('hr/appointment/list.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/{id}/view', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $query = new GetAppointmentByIdQuery($id, $this->appointmentRepository);
        $appointment = $this->getByIdHandler->handle($query);

        if (!$appointment) {
            throw $this->createNotFoundException('there is no appointment with this id');
        }

        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }

    #[Route('/add', name: 'add')]
    public function addAppointment(
        Request $request,
    ): Response {
        $collaborators = $this->collaboratorsHandler->handle(
            new GetAllCollaboratorsQuery($this->ldapEntryProvider)
        );

        $doctors = $this->doctorsHandler->handle(
            new GetAllDoctorsQuery($this->ldapEntryProvider)
        );
        $appointment = new AppointmentInput();
        $form = $this->createForm(AppointmentType::class, $appointment, [
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $command = new AddAppointmentCommand($this->entityManager, $this->mapper);
            $this->addHandler->handle($command, $appointment);

            $this->addFlash('success', 'appointments successfully added');

            return $this->redirectToRoute('app.appointment.add');
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route(
        path: '/{inputAppointment}/edit',
        name: 'edit',
        requirements: ['inputAppointment' => '\d+'],
        methods: ['GET', 'POST']
    )]
    public function editAppointment(
        Request $request,
        #[ValueResolver(resolver: AppointmentInputResolver::class)]
        AppointmentInput $inputAppointment,
    ): Response {
        $doctors = $this->doctorsHandler->handle(
            new GetAllDoctorsQuery($this->ldapEntryProvider)
        );
        $collaborators = $this->collaboratorsHandler->handle(
            new GetAllCollaboratorsQuery($this->ldapEntryProvider)
        );

        $form = $this->createForm(AppointmentType::class, $inputAppointment, [
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $command = new EditAppointmentCommand($this->entityManager, $this->mapper);
            $this->addHandler->handle($command, $inputAppointment);

            $this->addFlash('success', 'Appointment successfully updated');

            return $this->redirectToRoute('app.appointment.list');
        }

        return $this->render('hr/appointment/edit_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route(
        path: '/{inputAppointment}/delete',
        name: 'delete',
        requirements: ['inputAppointment' => '\d+'],
        methods: ['POST'],
    )]
    public function deleteAppointment(
        Request $request,
        #[ValueResolver(resolver: AppointmentInputResolver::class)] AppointmentInput $inputAppointment,
        #[Autowire(service: DeleteAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_appointment_'.$inputAppointment->identifier,
            $request->request->get('_token'),
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $this->addHandler->handle($command, $inputAppointment);

        $this->addFlash('success', 'Appointment deleted');

        return $this->redirectToRoute('app.appointment.list');
    }

    // for the confirmation link
    #[Route('/confirm/{appointmentId}', name: 'confirm', requirements: ['appointmentId' => '\\d+'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function confirm(
        int $appointmentId,
        Request $request,
        AppointmentService $appointmentService,
        UriSigner $uriSigner,
    ): Response {
        $appointment = $this->appointmentRepository->find($appointmentId);

        if (!$appointment) {
            throw $this->createNotFoundException('Appointment not found');
        }

        // to check if the link is valid & signed
        if (!$uriSigner->checkRequest($request)) {
            throw new AccessDeniedHttpException('Lien invalide ou expiré.');
        }

        // to check if the link is expired
        $expires = $request->query->get('expires');
        if ($expires && $expires < time()) {
            throw new AccessDeniedHttpException('Ce lien de confirmation est expiré.');
        }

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
    ): Response {
        $appointment = $this->appointmentRepository->find($appointmentId);

        if (!$appointment) {
            throw $this->createNotFoundException('Appointment not found');
        }

        $action = $request->request->get('action');
        if ($this->isCsrfTokenValid('confirm_'.$appointmentId, $request->request->get('_token'))) {
            if ('confirm' === $action) {
                $appointment->setConfirmed(true);
                $this->addFlash('success', 'Votre présence a été confirmée.');
            } elseif ('decline' === $action) {
                $appointment->setConfirmed(false);
                $this->addFlash('info', 'Vous avez décliné le rendez-vous.');
            }
            $this->entityManager->flush();
        } else {
            $this->addFlash('error', 'Token invalide. Veuillez réessayer.');
        }

        // Generate fresh signed URL to redirect with the correct signature & expires param
        $signedUrl = $appointmentService->generateConfirmationLink($appointmentId);

        return $this->redirect($signedUrl);
    }

    // to test the generated link
    #[Route('/test/generate-link', name: 'test_generate_link')]
    public function generateLink(AppointmentService $appointmentService): Response
    {
        try {
            $link = $appointmentService->generateConfirmationLink(5);

            return new Response("<html><body>Test Link: <a href='$link' target='_blank'>$link</a></body></html>");
        } catch (\Exception $e) {
            return new Response('Error generating link: '.$e->getMessage());
        }
    }
}
