<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\AppointmentCommandInterface;
use App\Appointment\Command\ConfirmAppointmentCommand;
use App\Appointment\Command\DeleteAppointmentCommand;
use App\Appointment\Command\EditAppointmentCommand;
use App\Appointment\Command\Handler\AppointmentCommandHandlerInterface;
use App\Appointment\Confirmation\Handler\ConfirmationHandler;
use App\Appointment\Query\Collection\BaseAppointmentsQuery;
use App\Appointment\Query\Collection\Handler\BaseAppointmentsCollectionQueryHandlerInterface;
use App\Appointment\Query\Collection\Handler\DefaultAppointmentsCollectionQueryHandler;
use App\Appointment\Query\Collection\Handler\PastAppointmentsCollectionQueryHandler;
use App\Appointment\Query\Collection\PastAppointmentsQuery;
use App\Appointment\Query\Item\AppointmentGetByIdentifierQueryGetItem;
use App\Appointment\Query\Item\Handler\AppointmentGetItemQueryHandlerInterface;
use App\Appointment\Query\Item\Handler\DoctrineAppointmentGetItemQueryHandler;
use App\DTO\Appointment;
use App\Enum\VisitType;
use App\Form\Type\AppointmentType;
use App\Form\Type\ConfirmAppointmentType;
use App\Resolver\AppointmentInputResolver;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\HttpKernel\Attribute\ValueResolver;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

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
        Appointment $appointment,
    ): Response {
        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }

    #[Route('/add', name: 'add')]
    #[IsGranted('ROLE_ADMIN')]
    public function addAppointment(
        Request $request,
        #[Autowire(service: AddAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        $appointment = new Appointment();

        $form = $this->createForm(AppointmentType::class, $appointment);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->appointmentCommandHandler->handle($command, $appointment);

            $this->addFlash('success', 'appointments successfully added');

            return $this->redirectToRoute('app.appointment.list');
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
        Appointment $appointment,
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
        #[ValueResolver(resolver: AppointmentInputResolver::class)] Appointment $appointment,
        #[Autowire(service: DeleteAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        if (
            !$this->isCsrfTokenValid(
                'delete_appointment_' . $appointment->identifier,
                $request->request->get('_token'),
            )
        ) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $this->appointmentCommandHandler->handle($command, $appointment);

        $this->addFlash('success', 'Appointment deleted');

        return $this->redirectToRoute('app.appointment.list');
    }

    // for the confirmation link
    #[Route('/confirm/{appoinement}', name: 'confirm', requirements: ['appoinement' => '\d+'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function confirm(
        #[ValueResolver(resolver: AppointmentInputResolver::class)] Appointment $appoinement,
        Request $request,
        UriSigner $uriSigner,
        #[Autowire(service: DoctrineAppointmentGetItemQueryHandler::class)] AppointmentGetItemQueryHandlerInterface $handler,
        #[Autowire(service: ConfirmAppointmentCommand::class)] ConfirmAppointmentCommand $command,
        ConfirmationHandler $confirmationHandler,
    ): Response {
        if (!$uriSigner->checkRequest($request)) {
            throw new AccessDeniedHttpException('Lien invalide ou expiré.');
        }

        $query = new AppointmentGetByIdentifierQueryGetItem($appoinement->identifier);

        $appointment = $handler->handle($query);

        $confirmationForm = $this->createForm(ConfirmAppointmentType::class, $appointment);
        $confirmationForm->handleRequest($request);

        if ($confirmationForm->isSubmitted() && $confirmationForm->isValid()) {
            $appointment->confirmed = $confirmationForm->get('confirm')->isClicked();

            $command->execute($appointment);

            $this->addFlash(
                'info',
                $appointment->confirmed ? 'Votre présence a été confirmée.' : 'Vous avez décliné le rendez-vous.'
            );

            $signedUrl = $confirmationHandler->generateConfirmationLink($appointment);

            return $this->redirect($signedUrl);
        }

        return $this->render('appointment/confirm.html.twig', [
            'appointment' => $appointment,
            'confirmForm' => $confirmationForm,
        ]);
    }

    // note l3echran: this route is used for testing purposes to generate a confirmation link, it should be deleted later
    #[Route('/test/{appoinement}/generate-link', name: 'test_generate_link')]
    public function generateLink(
        ConfirmationHandler $confirmationHandler,
        #[ValueResolver(resolver: AppointmentInputResolver::class)] Appointment $appointment,
    ): Response {
        try {
            $link = $confirmationHandler->generateConfirmationLink($appointment);

            return new Response("<html><body>Test Link: <a href='$link' target='_blank'>$link</a></body></html>");
        } catch (\Exception $e) {
            return new Response('Error generating link: ' . $e->getMessage());
        }
    }


    #[Route('/history', name: 'history')]
    #[IsGranted('ROLE_ADMIN')]
    public function history(
        Request $request,
        #[Autowire(service: PastAppointmentsCollectionQueryHandler::class)]
        PastAppointmentsCollectionQueryHandler $handler,
    ): Response {
        $collaborator = $request->query->get('collaborator');
        $visitType = $request->query->get('visitType');

        $query = new PastAppointmentsQuery(
            collaboratorCn: $collaborator,
            visitType: $visitType,
        );

        $appointments = $handler->handle($query);

        return $this->render('appointment/history.html.twig', [
            'appointments' => $appointments,
            'filters' => [
                'collaborator' => $collaborator,
                'visitType' => $visitType
            ],
            'visitTypeChoices' => VisitType::choices(),
        ]);
    }

}
