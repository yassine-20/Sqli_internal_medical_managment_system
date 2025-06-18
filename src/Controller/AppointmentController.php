<?php

namespace App\Controller;


use App\Entity\Appointment;
use App\Form\Type\AppointmentType;
use App\Interface\AppointmentServiceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/appointment',name: 'app.appointment.')]
class AppointmentController extends AbstractController
{
    private AppointmentServiceInterface $appointmentService;
    public function __construct(AppointmentServiceInterface $appointmentService)
    {
        $this->appointmentService=$appointmentService;
    }

//    #[Route('/{id}', name: 'appointment_show')]
//    public function show(Appointment $appointment): Response
//    {
//        return $this->render('hr/appointment/show.html.twig', [
//            'appointment' => $appointment,
//        ]);
//    }


    #[Route('/add', name: 'add')]
    public function addAppointment(Request $request): Response
    {
        $appointment = new Appointment();

        $formData=$this->appointmentService->prepareFormData();

        $form = $this->createForm(AppointmentType::class, $appointment, [
            'collaborators' => $formData["collaborators"],
            'doctors' => $formData["doctors"],
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->appointmentService->saveAppointment($appointment);
            $this->addFlash('success', 'appointments successfully added');
            return $this->redirectToRoute('app.appointment.add');
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
