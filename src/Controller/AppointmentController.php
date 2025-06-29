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
use App\Resolver\AppointmentInputResolver;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\ValueResolver;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/appointments', name: 'app.appointment.')]
class AppointmentController extends AbstractController
{
    public function __construct(
        private readonly AppointmentCommandHandlerInterface $appointmentCommandHandler,
    ) {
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
}
