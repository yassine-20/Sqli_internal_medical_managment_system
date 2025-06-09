<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HRController extends AbstractController
{
    #[Route('/hr', name: 'hr_index')]
    public function index(AppointmentRepository $appointmentRepository): Response
    {
        $startOfWeek = (new \DateTimeImmutable('monday this week'))->setTime(0, 0);
        $endOfWeek = (new \DateTimeImmutable('sunday this week'))->setTime(23, 59, 59);

        $appointments = $appointmentRepository->createQueryBuilder('a')
            ->where('a.visitDateTime BETWEEN :start AND :end')
            ->setParameter('start', $startOfWeek)
            ->setParameter('end', $endOfWeek)
            ->orderBy('a.visitDateTime', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('hr/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }

    #[Route('/hr/edit/{id}', name: 'hr_edit_appointment')]
    public function editAppointment(Request $request, int $id): Response
    {
        // Placeholder data (replace with database fetch later)
        $collaborators = ['Amine Khaldi', 'Oussama Belkadi', 'Yassine Benali'];
        $doctors = ['Abderrahmane El Amrani', 'Oussama Chafik', 'Anass Belkadi'];
        $appointment = [
            'id' => $id,
            'collaborator' => 'Amine Khaldi',
            'doctor' => 'Abderrahmane El Amrani',
            'datetime' => '2025-06-10 10:00',
            'visit_type' => 'annual',
            'status' => 'planned', // planned, in_progress, completed
        ];

        if ($request->isMethod('POST')) {
            $collaborator = $request->request->get('collaborator');
            $doctor = $request->request->get('doctor');
            $datetime = $request->request->get('datetime');
            $visitType = $request->request->get('visit_type');

            // Basic validation and status check
            if (empty($collaborator) || empty($doctor) || empty($datetime) || empty($visitType)) {
                $this->addFlash('error', 'Tous les champs sont obligatoires.');
            } elseif (in_array($appointment['status'], ['in_progress', 'completed'])) {
                $this->addFlash('error', 'Ce rendez-vous ne peut pas être modifié car il est en cours ou terminé.');
            } else {
                $this->addFlash('success', 'Rendez-vous modifié avec succès pour ' . $collaborator . ' à ' . $datetime . '.');
                return $this->redirectToRoute('hr_index');
            }
        }

        return $this->render('hr/edit_appointment.html.twig', [
            'appointment' => $appointment,
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ]);
    }
}
