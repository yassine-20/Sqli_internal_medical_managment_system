<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\DeleteAppointmentCommand;
use App\Appointment\Command\EditAppointmentCommand;
use App\Appointment\Command\Handler\DefaultHandler;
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
use App\Transformer\UserTransformer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\ValueResolver;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/appointment', name: 'app.appointment.')]
class AppointmentController extends AbstractController
{
    public function __construct(
        private readonly DefaultHandler $addHandler,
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

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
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
    public function addAppointment(Request $request, AppointmentInput $dto): Response
    {
        $collaborators = $this->collaboratorsHandler->handle(
            new GetAllCollaboratorsQuery($this->ldapEntryProvider)
        );

        $doctors = $this->doctorsHandler->handle(
            new GetAllDoctorsQuery($this->ldapEntryProvider)
        );

        $form = $this->createForm(AppointmentType::class, $dto, [
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $command = new AddAppointmentCommand($this->entityManager, $this->mapper);
            $this->addHandler->handle($command, $dto);

            $this->addFlash('success', 'appointments successfully added');

            return $this->redirectToRoute('app.appointment.add');
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'edit', requirements: ['id' => '\d+'])]
    public function editAppointment(int $id, Request $request, AppointmentInput $dto): Response
    {
        $appointment = $this->appointmentRepository->find($id);

        $dto->collaborator = UserTransformer::fromCn($appointment->getCollaboratorCn());
        $dto->doctor = UserTransformer::fromCn($appointment->getDoctor());
        $dto->visitType = $appointment->getVisitType();
        $dto->visitDate = $appointment->getVisitDate();

        $collaborators = $this->collaboratorsHandler->handle(new GetAllCollaboratorsQuery($this->ldapEntryProvider));
        $doctors = $this->doctorsHandler->handle(new GetAllDoctorsQuery($this->ldapEntryProvider));

        $form = $this->createForm(AppointmentType::class, $dto, [
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $command = new EditAppointmentCommand($this->entityManager, $this->mapper, $id);
            $this->addHandler->handle($command, $dto);

            $this->addFlash('success', 'Appointment successfully updated');

            return $this->redirectToRoute('app.appointment.list');
        }

        return $this->render('hr/appointment/edit_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route(
        path: '/delete/{inputAppointment}',
        name: 'delete',
        requirements: ['inputAppointment' => '\d+'],
        methods: ['POST', 'GET'],
    )]
    public function deleteAppointment(
        Request $request,
        #[ValueResolver(resolver: AppointmentInputResolver::class)]
        AppointmentInput $inputAppointment,
    ): Response {
        if (!$this->isCsrfTokenValid('delete_appointment_'.$inputAppointment->id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $command = new DeleteAppointmentCommand($this->entityManager, $this->mapper, $inputAppointment->id);

        $this->addHandler->handle($command, $inputAppointment);

        $this->addFlash('success', 'Appointment deleted');

        return $this->redirectToRoute('app.appointment.list');
    }
}
