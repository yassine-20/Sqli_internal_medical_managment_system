<?php

declare(strict_types=1);

namespace App\Controller;
use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

#[Route('/hr', name: 'app.hr.')]
class HRController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(AppointmentRepository $appointmentRepository): Response
    {
        $appointments = $appointmentRepository->findCurrentWeekAppointments();
        return $this->render('hr/calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }

//    #[Route('/add', name: 'add')]
//    public function addAppointment(Request $request): Response
//    {
//        // Placeholder data
//        $collaborators = ['Abderrahmane Salmi', 'Oussama El Amrani', 'Anass Aouissi', 'Yassine Tbibi', 'Issam Khadiri'];
//        $doctors = ['Amine Khaldi', 'Oussama Belkadi', 'Yassine Benali'];
//
//        if ($request->isMethod('POST')) {
//            $collaborator = $request->request->get('collaborator');
//            $doctor = $request->request->get('doctor');
//            $datetime = $request->request->get('datetime');
//            $visitType = $request->request->get('visit_type');
//
//            // validation
//            if (empty($collaborator) || empty($doctor) || empty($datetime) || empty($visitType)) {
//                $this->addFlash('error', 'Tous les champs sont obligatoires.');
//            } else {
//                $this->addFlash('success', 'Rendez-vous ajouté avec succès pour ' . $collaborator . ' à ' . $datetime . '.');
//                return $this->redirectToRoute('hr_add_appointment');
//            }
//        }
//
//        return $this->render('hr/add_appointment.html.twig', [
//            'collaborators' => $collaborators,
//            'doctors' => $doctors,
//        ]);
//    }


//    #[Route('/hr/calendar', name: 'hr_calendar')]
//    public function calendar(AppointmentRepository $appointmentRepository): Response
//    {
//        $appointments = $appointmentRepository->findAllOrderedByDate();
//        return $this->render('hr/calendar/index.html.twig', [
//            'appointments' => $appointments,hr_edit_appointment
//        ]);
//    }

    #[Route('/edit/{id}', name: 'edit')]
    public function editAppointment(Request $request, int $id): Response
    {
        // Placeholder data (will be replaced with LDAP fetched data)
        $doctors = ['Amine Khaldi', 'Oussama Belkadi', 'Yassine Benali'];
        $collaborators = ['Abderrahmane Salmi', 'Oussama El Amrani', 'Anass Aouissi', 'Yassine Tbibi', 'Issam Khadiri'];
        $appointment = [
            'id' => $id,
            'collaborator' => 'Abderrahmane Salmi',
            'doctor' => 'Amine Khaldi',
            'datetime' => '2025-06-10 10:00',
            'visit_type' => 'annual',
            'status' => 'planned', // (planned, in_progress, completed)
        ];

        if ($request->isMethod('POST')) {
            $collaborator = $request->request->get('collaborator');
            $doctor = $request->request->get('doctor');
            $datetime = $request->request->get('datetime');
            $visitType = $request->request->get('visit_type');

            // validation and status check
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
