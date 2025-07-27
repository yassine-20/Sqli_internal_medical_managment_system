<?php

namespace App\Controller;

use App\Appointment\Query\Collection\AppointmentsForDoctorQuery;
use App\Appointment\Query\Collection\Handler\AppointmentsForDoctorQueryHandler;
use App\Appointment\Query\Item\AppointmentGetByIdentifierQueryGetItem;
use App\Appointment\Query\Item\Handler\AppointmentGetItemQueryHandlerInterface;
use App\Doctor\Report\Command\CreateReportCommand;
use App\Doctor\Report\Command\Handler\ReportCommandHandlerInterface;
use App\Doctor\Report\Command\ReportCommandInterface;
use App\Doctor\Report\Query\GetReportByAppointmentQuery;
use App\Doctor\Report\Query\Handler\GetReportByAppointmentQueryHandler;
use App\DTO\Report;
use App\Entity\Appointment;
use App\Form\Type\ReportType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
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
    public function index(
        AppointmentsForDoctorQueryHandler $handler,
        Security $security,
    ): Response {
        $doctorCn = $security->getUser()->getUserIdentifier();

        $todayStart = new \DateTimeImmutable('today 00:00:00');
        $todayEnd = new \DateTimeImmutable('tomorrow 00:00:00');

        $weekStart = new \DateTimeImmutable('tomorrow midnight');
        $weekEnd = new \DateTimeImmutable('sunday this week 23:59:59');

        $query = new AppointmentsForDoctorQuery(
            doctorCn: $doctorCn,
            todayStart: $todayStart,
            todayEnd: $todayEnd,
            weekStart: $weekStart,
            weekEnd: $weekEnd,
        );
        $appointments = $handler->handle($query);

        return $this->render('doctor/appointments/index.html.twig', [
            'appointments_today' => $appointments['today'],
            'appointments_week' => $appointments['week'],
        ]);
    }

    #[Route('/{id}/start', name: 'doctor_appointment_start', methods: ['GET', 'POST'])]
    public function start(
        Request $request,
        int $id,
        AppointmentGetItemQueryHandlerInterface $appointmentQueryHandler,
        #[Autowire(service: CreateReportCommand::class)] ReportCommandInterface $command,
        ReportCommandHandlerInterface $handler,
        GetReportByAppointmentQueryHandler $reportQueryHandler,
    ): Response {
        $query = new AppointmentGetByIdentifierQueryGetItem((string) $id);
        $appointmentDTO = $appointmentQueryHandler->handle($query);

        $reportEntity = $reportQueryHandler->handle(
            new GetReportByAppointmentQuery($appointmentDTO->identifier)
        );

        $dto = new Report();
        $dto->appointmentId = $appointmentDTO->identifier;

        if ($reportEntity) {
            $dto->content = $reportEntity->getContent();
        }

        $form = $this->createForm(ReportType::class, $dto);
        $form->handleRequest($request);

        $isEditMode = $request->query->getBoolean('edit');

        if ($form->isSubmitted() && $form->isValid()) {
            $handler->handle($command, $dto);

            return $this->redirectToRoute('doctor_appointment_start', ['id' => $appointmentDTO->identifier]);
        }

        return $this->render('doctor/appointments/start.html.twig', [
            'appointment' => $appointmentDTO,
            'form' => $form->createView(),
            'report' => $reportEntity,
            'is_edit_mode' => $isEditMode,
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

    #[Route('/{id}/presence/absent', name: 'doctor_appointment_mark_absent', methods: ['POST'])]
    public function markAbsent(Appointment $appointment, EntityManagerInterface $em): Response
    {
        $appointment->setIsPresent(false);
        $em->flush();

        $this->addFlash('success', 'Le collaborateur a été marqué comme absent.');

        return $this->redirectToRoute('doctor_appointment_start', ['id' => $appointment->getId()]);
    }
}
