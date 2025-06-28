<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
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
use App\Security\Ldap\LdapEntryProviderInterface;
use App\Transformer\UserTransformer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\AppointmentService;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpFoundation\UriSigner;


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

            return $this->redirectToRoute('app.appointment.show', ['id' => $id]);
        }

        return $this->render('hr/appointment/edit_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // apres l'ajoute d'un list il faux changer la requete depuis get a post dans la fonction delete

    #[Route('/delete/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function deleteAppointment(int $id): Response
    {
        $appointment = $this->appointmentRepository->find($id);
        if (!$appointment) {
            throw $this->createNotFoundException('Appointment not found');
        }

        $this->entityManager->remove($appointment);
        $this->entityManager->flush();

        $this->addFlash('success', 'Appointment deleted');

        return $this->redirectToRoute('app.appointment.list');
    }


    //for the confirmation link
    #[Route('/confirm/{appointmentId}', name: 'confirm', requirements: ['appointmentId' => '\\d+'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function confirm(
        int $appointmentId,
        Request $request,
        AppointmentService $appointmentService,
        UriSigner $uriSigner
    ): Response {
        $appointment = $this->appointmentRepository->find($appointmentId);

        if (!$appointment) {
            throw $this->createNotFoundException('Appointment not found');
        }

        // to check if the link is valid & signed
        if (!$uriSigner->checkRequest($request)) {
            throw new AccessDeniedHttpException('Lien invalide ou expiré.');
        }

        // to check if the link is expired
        $expires = $request->query->get('expires');
        if ($expires && $expires < time()) {
            throw new AccessDeniedHttpException('Ce lien de confirmation est expiré.');
        }

        return $this->render('appointment/confirm.html.twig', [
            'appointment' => $appointment,
        ]);
    }

    #[Route('/confirm/{appointmentId}/submit', name: 'confirm_submit', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function confirmSubmit(
        int $appointmentId,
        Request $request,
        AppointmentService $appointmentService // add this here
    ): Response {
        $appointment = $this->appointmentRepository->find($appointmentId);

        if (!$appointment) {
            throw $this->createNotFoundException('Appointment not found');
        }

        $action = $request->request->get('action');
        if ($this->isCsrfTokenValid('confirm_' . $appointmentId, $request->request->get('_token'))) {
            if ($action === 'confirm') {
                $appointment->setConfirmed(true);
                $this->addFlash('success', 'Votre présence a été confirmée.');
            } elseif ($action === 'decline') {
                $appointment->setConfirmed(false);
                $this->addFlash('info', 'Vous avez décliné le rendez-vous.');
            }
            $this->entityManager->flush();
        } else {
            $this->addFlash('error', 'Token invalide. Veuillez réessayer.');
        }

        // Generate fresh signed URL to redirect with the correct signature & expires param
        $signedUrl = $appointmentService->generateConfirmationLink($appointmentId);

        return $this->redirect($signedUrl);
    }


    //to test the generated link
    #[Route('/test/generate-link', name: 'test_generate_link')]
    public function generateLink(AppointmentService $appointmentService): Response
    {
        try {
            $link = $appointmentService->generateConfirmationLink(4);
            return new Response("<html><body>Test Link: <a href='$link' target='_blank'>$link</a></body></html>");
        } catch (\Exception $e) {
            return new Response("Error generating link: " . $e->getMessage());
        }
    }

}
