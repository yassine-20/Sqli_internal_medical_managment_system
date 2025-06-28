<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\AppointmentCommandInterface;
use App\Appointment\Command\DeleteAppointmentCommand;
use App\Appointment\Command\EditAppointmentCommand;
use App\Appointment\Command\Handler\AppointmentCommandHandlerInterface;
use App\Appointment\Query\Collection\GetAllAppointmentsQuery;
use App\Appointment\Query\GetAppointmentByIdQuery;
use App\Appointment\Query\Handler\GetAllAppointmentsHandler;
use App\Appointment\Query\Handler\GetAppointmentByIdHandler;
use App\DTO\AppointmentInput;
use App\Form\Type\AppointmentType;
use App\Repository\AppointmentRepository;
use App\Resolver\AppointmentInputResolver;
use App\Security\Ldap\LdapEntryProviderInterface;
use App\User\Query\GetAllCollaboratorsQuery;
use App\User\Query\GetAllDoctorsQuery;
use App\User\Query\Handler\GetAllCollaboratorsHandler;
use App\User\Query\Handler\GetAllDoctorsHandler;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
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
        #[Autowire(service: EditAppointmentCommand::class)] AppointmentCommandInterface $command,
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
}
