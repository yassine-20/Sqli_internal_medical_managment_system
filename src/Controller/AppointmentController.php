<?php

namespace App\Controller;

use App\Appointment\Command\AddAppointmentCommand;
use App\Appointment\Command\AppointmentCommandInterface;
use App\Appointment\Command\ConfirmAppointmentCommand;
use App\Appointment\Command\DeleteAppointmentCommand;
use App\Appointment\Command\EditAppointmentCommand;
use App\Appointment\Command\CreateAppointmentAttachmentCommand;
use App\Appointment\Command\DeleteAppointmentAttachmentCommand;
use App\Appointment\Command\Handler\AppointmentCommandHandlerInterface;
use App\Appointment\Command\Handler\CreateAppointmentAttachmentHandlerInterface;
use App\Appointment\Command\Handler\DeleteAppointmentAttachmentHandlerInterface;
use App\Appointment\Confirmation\Handler\ConfirmationHandler;
use App\Appointment\Query\Collection\BaseAppointmentsQuery;
use App\Appointment\Query\Collection\Handler\BaseAppointmentsCollectionQueryHandlerInterface;
use App\Appointment\Query\Collection\Handler\DefaultAppointmentsCollectionQueryHandler;
use App\Appointment\Query\Item\AppointmentGetByIdentifierQueryGetItem;
use App\Appointment\Query\Item\Handler\AppointmentGetItemQueryHandlerInterface;
use App\Appointment\Query\Item\Handler\DoctrineAppointmentGetItemQueryHandler;
use App\DTO\Appointment;
use App\Entity\Appointment as AppointmentEntity;
use App\Entity\AppointmentAttachment;
use App\Form\Type\AppointmentType;
use App\Form\Type\AppointmentAttachmentType;
use App\Form\Type\ConfirmAppointmentType;
use App\Resolver\AppointmentInputResolver;
use Doctrine\ORM\EntityManagerInterface;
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
#[IsGranted('ROLE_HR')]
class AppointmentController extends AbstractController
{
    public function __construct(
        private readonly AppointmentCommandHandlerInterface $appointmentCommandHandler,
        private readonly CreateAppointmentAttachmentHandlerInterface $createAttachmentHandler,
        private readonly EntityManagerInterface $em,
    ) {}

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
    public function show(int $appointment): Response
    {
        $appointmentEntity = $this->em->getRepository(AppointmentEntity::class)->find($appointment);

        if (!$appointmentEntity) {
            throw $this->createNotFoundException('Rendez-vous introuvable.');
        }

        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointmentEntity,
            'attachments' => $appointmentEntity->getAttachments(),
        ]);
    }

    #[Route('/add', name: 'add')]
    public function addAppointment(
        Request $request,
        #[Autowire(service: AddAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        $appointment = new Appointment();
        $form = $this->createForm(AppointmentType::class, $appointment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->appointmentCommandHandler->handle($command, $appointment);
            $this->addFlash('success', 'Appointment successfully added');
            return $this->redirectToRoute('app.appointment.list');
        }

        return $this->render('hr/appointment/add_appointment.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{appointment}/edit', name: 'edit', requirements: ['appointment' => '\d+'], methods: ['GET', 'POST'])]
    public function editAppointment(
        Request $request,
        #[ValueResolver(resolver: AppointmentInputResolver::class)] Appointment $appointment,
        #[Autowire(service: EditAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        $form = $this->createForm(AppointmentType::class, $appointment);
        $form->handleRequest($request);

        $appointmentEntity = $this->em->getRepository(AppointmentEntity::class)->find($appointment->identifier);

        // Formulaire d'ajout PJ
        $attachmentForm = $this->createForm(AppointmentAttachmentType::class);
        $attachmentForm->handleRequest($request);

        if ($attachmentForm->isSubmitted() && $attachmentForm->isValid()) {
            $data = $attachmentForm->getData();
            $file = $attachmentForm->get('file')->getData();

            if ($file) {
                ($this->createAttachmentHandler)(new CreateAppointmentAttachmentCommand(
                    $appointmentEntity->getId(),
                    $data['label'],
                    $file
                ));

                $this->addFlash('success', 'Pièce jointe ajoutée avec succès.');
                return $this->redirectToRoute('app.appointment.edit', ['appointment' => $appointment->identifier]);
            }
        }

        // Validation du formulaire principal
        if ($form->isSubmitted() && $form->isValid()) {
            $this->appointmentCommandHandler->handle($command, $appointment);
            $this->addFlash('success', 'Appointment successfully updated');
            return $this->redirectToRoute('app.appointment.list');
        }

        return $this->render('hr/appointment/edit_appointment.html.twig', [
            'form' => $form->createView(),
            'attachmentForm' => $attachmentForm->createView(),
            'attachments' => $appointmentEntity->getAttachments(),
            'appointmentId' => $appointment->identifier,
            'appointment' => $appointment,
        ]);
    }

    #[Route('/{appointment}/attachment/{id}/delete', name: 'delete_attachment', requirements: ['appointment' => '\d+', 'id' => '\d+'], methods: ['POST'])]
    public function deleteAttachment(
        Request $request,
        int $appointment,
        int $id,
        DeleteAppointmentAttachmentHandlerInterface $deleteAttachmentHandler
    ): Response {
        if (!$this->isCsrfTokenValid('delete_attachment_' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        ($deleteAttachmentHandler)(new DeleteAppointmentAttachmentCommand($id));

        $this->addFlash('success', 'Pièce jointe supprimée avec succès.');

        return $this->redirectToRoute('app.appointment.edit', [
            'appointment' => $appointment
        ]);
    }

    #[Route('/{appointment}/attachment/{id}/edit', name: 'edit_attachment', requirements: ['appointment' => '\d+', 'id' => '\d+'], methods: ['POST'])]
    public function editAttachment(
        Request $request,
        int $appointment,
        int $id,
    ): Response {
        $file = $request->files->get('new_file');
        /** @var AppointmentAttachment $attachment */
        $attachment = $this->em->getRepository(AppointmentAttachment::class)->find($id);

        if (!$attachment || !$file) {
            $this->addFlash('error', 'Veuillez sélectionner un fichier valide.');
            return $this->redirectToRoute('app.appointment.edit', ['appointment' => $appointment]);
        }

        // Supprimer l’ancien fichier
        $oldPath = $this->getParameter('kernel.project_dir').'/public/uploads/appointments/'.$attachment->getFilename();
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }

        // Nouveau fichier
        $newFilename = uniqid().'.'.$file->guessExtension();
        $file->move($this->getParameter('kernel.project_dir').'/public/uploads/appointments', $newFilename);

        $attachment->setFilename($newFilename);
        $attachment->setOriginalName($file->getClientOriginalName());
        $attachment->setUpdatedAt(new \DateTimeImmutable());

        $this->em->flush();

        $this->addFlash('success', 'Pièce jointe mise à jour avec succès.');
        return $this->redirectToRoute('app.appointment.edit', ['appointment' => $appointment]);
    }

    #[Route('/{appointment}/delete', name: 'delete', requirements: ['appointment' => '\d+'], methods: ['POST'])]
    public function deleteAppointment(
        Request $request,
        #[ValueResolver(resolver: AppointmentInputResolver::class)] Appointment $appointment,
        #[Autowire(service: DeleteAppointmentCommand::class)] AppointmentCommandInterface $command,
    ): Response {
        if (!$this->isCsrfTokenValid('delete_appointment_' . $appointment->identifier, $request->request->get('_token'))) {
            throw new AccessDeniedHttpException('Invalid CSRF token');
        }

        $this->appointmentCommandHandler->handle($command, $appointment);
        $this->addFlash('success', 'Appointment deleted');
        return $this->redirectToRoute('app.appointment.list');
    }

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
            $appointment->confirmed = $confirmationForm->get('confirm')->getData();
            $command->execute($appointment);

            $this->addFlash('info', $appointment->confirmed
                ? 'Votre présence a été confirmée.'
                : 'Vous avez décliné le rendez-vous.');

            return $this->redirect($confirmationHandler->generateConfirmationLink($appointment));
        }

        return $this->render('appointment/confirm.html.twig', [
            'appointment' => $appointment,
            'confirmForm' => $confirmationForm,
        ]);
    }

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
}
