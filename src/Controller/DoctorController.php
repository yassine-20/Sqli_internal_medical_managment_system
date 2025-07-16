<?php

namespace App\Controller;

use App\Appointment\Query\Collection\AppointmentsForDoctorQuery;
use App\Appointment\Query\Collection\Handler\AppointmentsForDoctorQueryHandler;
use App\Doctor\Report\Command\CreateReportCommand;
use App\Doctor\Report\Command\Handler\ReportCommandHandlerInterface;
use App\Doctor\Report\Command\ReportCommandInterface;
use App\DTO\Report;
use App\Entity\Appointment;
use App\Form\Type\ReportType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/doctor/appointments')]
#[IsGranted('ROLE_DOCTOR')]
class DoctorController extends AbstractController
{
    #[Route('/list', name: 'doctor_appointments_list')]
    public function index(AppointmentsForDoctorQueryHandler $handler): Response
    {
        $doctorCn = $this->getUser()->getUserIdentifier();

        $query = new AppointmentsForDoctorQuery($doctorCn);
        $result = $handler->handle($query);

        return $this->render('doctor/appointments/index.html.twig', [
            'appointments_today' => $result['today'],
            'appointments_week' => $result['week'],
        ]);
    }

    #[Route('/{id}/start', name: 'doctor_appointment_start', methods: ['GET', 'POST'])]
    public function start(
        Request $request,
        Appointment $appointment,
        #[Autowire(service: CreateReportCommand::class)] ReportCommandInterface $command,
        ReportCommandHandlerInterface $handler,
    ): Response {
        $dto = new Report();
        $dto->appointmentId = $appointment->getId();

        $form = $this->createForm(ReportType::class, $dto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $handler->handle($command, $dto);

            return $this->redirectToRoute('doctor_appointment_start', ['id' => $appointment->getId()]);
        }

        return $this->render('doctor/appointments/start.html.twig', [
            'appointment' => $appointment,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/finish', name: 'doctor_appointment_finish', methods: ['POST'])]
    public function finish(Appointment $appointment, EntityManagerInterface $em): Response
    {
        $appointment->setStatus('termine');
        $em->flush();

        $this->addFlash('success', 'Le rendez-vous a ete marque comme termine.');

        return $this->redirectToRoute('doctor_appointments_list');
    }
}
