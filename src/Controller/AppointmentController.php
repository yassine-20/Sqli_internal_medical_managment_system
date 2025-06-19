<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Query\GetAllAppointmentsQuery;
use App\Appointment\Query\GetAppointmentByIdQuery;
use App\Appointment\Query\GetFormDataQuery;
use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use App\Form\Type\AppointmentType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/appointment', name: 'app.appointment.')]
class AppointmentController extends AbstractController
{
    use HandleTrait;

    public function __construct(
        #[Autowire(service: 'command.bus')]
        private MessageBusInterface $commandBus,

        #[Autowire(service: 'query.bus')]
        private MessageBusInterface $messageBus,
    ) {
    }

    #[Route('/list', name: 'list')]
    public function listAppointments(): Response
    {
        $appointments = $this->handle(new GetAllAppointmentsQuery());

        return $this->render('hr/appointment/list.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $appointment = $this->handle(new GetAppointmentByIdQuery($id));
        if (!$appointment) {
            throw $this->createNotFoundException('there is no appointment with this id');
        }

        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }

    /**
     * @throws ExceptionInterface
     */
    #[Route('/add', name: 'add')]
    public function addAppointment(Request $request, ObjectMapperInterface $mapper): Response
    {
        $dto = new AppointmentInput();
        $formData = $this->handle(new GetFormDataQuery());
        $form = $this->createForm(AppointmentType::class, $dto, [
            'collaborators' => $formData['collaborators'],
            'doctors' => $formData['doctors'],
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $appointment = $mapper->map($dto, Appointment::class);
            $this->commandBus->dispatch(new AddAppointmentCommand($appointment));
            $this->addFlash('success', 'appointments successfully added');

            return $this->redirectToRoute('app.appointment.add');
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
