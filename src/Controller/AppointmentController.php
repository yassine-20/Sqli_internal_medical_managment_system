<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\Handler\AddAppointmentHandler;
use App\Appointment\Query\GetAllAppointmentsQuery;
use App\Appointment\Query\GetAppointmentByIdQuery;
use App\Appointment\Query\GetFormDataQuery;
use App\Appointment\Query\Handler\GetAllAppointmentsHandler;
use App\Appointment\Query\Handler\GetAppointmentByIdHandler;
use App\Appointment\Query\Handler\GetFormDataHandler;
use App\DTO\AppointmentInput;
use App\Entity\Appointment;
use App\Form\Type\AppointmentType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/appointment', name: 'app.appointment.')]
class AppointmentController extends AbstractController
{
    public function __construct(
        private readonly AddAppointmentHandler     $addHandler,
        private readonly GetAllAppointmentsHandler $getAllHandler,
        private readonly GetAppointmentByIdHandler $getByIdHandler,
        private readonly GetFormDataHandler        $getFormDataHandler,
    ) {

    }

    #[Route('/list', name: 'list')]
    public function listAppointments(): Response
    {
        $appointments = $this->getAllHandler->handle(new GetAllAppointmentsQuery());


        return $this->render('hr/appointment/list.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $appointment = $this->getByIdHandler->handle(new GetAppointmentByIdQuery($id));
        if (!$appointment) {
            throw $this->createNotFoundException('there is no appointment with this id');
        }

        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }


    #[Route('/add', name: 'add')]
    public function addAppointment(Request $request, ObjectMapperInterface $mapper): Response
    {
        $dto = new AppointmentInput();
        $formData = $this->getFormDataHandler->handle(new GetFormDataQuery());
        $form = $this->createForm(AppointmentType::class, $dto, [
            'collaborators' => $formData['collaborators'],
            'doctors' => $formData['doctors'],
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $appointment = $mapper->map($dto, Appointment::class);
            $this->addHandler->handle(new AddAppointmentCommand($appointment));
            $this->addFlash('success', 'appointments successfully added');

            return $this->redirectToRoute('app.appointment.add');
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
