<?php

namespace App\Service;

use App\Entity\Invitation;
use App\Enum\RecipientType;
use App\Mailer\Mailer;
use App\Repository\InvitationRepository;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\UriSigner;

class SendConfirmationEmail
{
    public function __construct(
        private Mailer $mailer,
        private UrlGeneratorInterface $router,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $env_company_email,
        #[Autowire(env: 'DAILY_RDV_RECIPIENTS')] private string $env_rh_email,
        private UriSigner $uriSigner
    ) {}

    public function sendInvitationConfirmation(Invitation $invitation, RecipientType $recipientType): void
    {
        $displayName = "Zakariae"; // normalement depuis CollabRepository
        $docName = "Issam";     // normalement depuis DocRepository

        $url = match ($recipientType) {
            RecipientType::COLLABORATOR => $this->router->generate(
                'confirmation_pages',
                ['token' => $invitation->getToken()],
                UrlGeneratorInterface::ABSOLUTE_URL
            ),
            RecipientType::DOCTOR => $this->router->generate(
                'doc_confirmation_pages',
                [
                    'token' => $invitation->getToken(),
                    'slot' => $invitation->getSelectedSlot(),
                    'collabName' => $displayName,
                ],
                UrlGeneratorInterface::ABSOLUTE_URL
            ),
            RecipientType::RH => null
        };


        $signedUrl = $url ? $this->uriSigner->sign($url , new \DateTimeImmutable('+24 hours')) : null;

        [$to, $subject, $template, $context] = match ($recipientType) {
            RecipientType::COLLABORATOR => [
                $invitation->getCollabEmail(),
                'Confirmation de date de visite',
                'emails/pick_time.html.twig',
                [
                    'displayName' => $displayName,
                    'pick_time_url' => $signedUrl,
                ]
            ],
            RecipientType::DOCTOR => [
                $invitation->getDocEmail(),
                'Confirmation de date de visite de collaborateur !',
                'emails/doc_confirm.html.twig',
                [
                    'confirmUrl' => $signedUrl,
                    'slot' => $invitation->getSelectedSlot(),
                    'collabName' => $displayName,
                ]
            ],
            RecipientType::RH => [
                explode(',', $this->env_rh_email)[0],
                "La date ({$invitation->getSelectedSlot()}) est confirmé par le collaborateur {$invitation->getCollaboratorId()} et le docteur {$invitation->getDoctorId()} !",
                'emails/Rh_alert_confirmation.html.twig',
                [
                    'collabName' => $displayName,
                    'DocName' => $docName,
                    'slot' => $invitation->getSelectedSlot()
                ]
            ]

        };

    $this->mailer->send(
        from: $this->env_company_email,
        to: $to,
        subject: $subject,
        htmlToRender: $template,
        context: $context
    );
}

//    public function sendToCollab(Invitation $invite): void
//    {
//        // => look for collab using id insteadd of this static data
//        //$displayName = $this->CollabRepository->findCollabName($invite->getCollaboratorId());
//        $displayName = "Zakariae";
//
//        $url = $this->router->generate(
//            'confirmation_pages',
//            [
//                'token' => $invite->getToken()
//            ],
//            UrlGeneratorInterface::ABSOLUTE_URL
//        );
//
//        // sign url
//        $signedUrl = $this->uriSigner->sign($url);
//
//        $this->mailer->send(
//            from: $this->env_email,
//            to: $invite->getCollabEmail(),
//            subject: 'Confirmation de date de visite',
//            htmlToRender: 'emails/pick_time.html.twig',
//            context: [
//                'displayName' => $displayName,
//                'pick_time_url' => $signedUrl
//            ]
//        );
//    }
//
//
//    public function sendToDoc(Invitation $invitation): void
//    {
//
//        $url = $this->router->generate(
//            'doc_confirmation_pages',
//            [
//                'token' => $invitation->getToken(),
//                'slot' => $invitation->getSelectedSlot(),
//                'collabName' => "zakariae"
//            ],
//            UrlGeneratorInterface::ABSOLUTE_URL
//        );
//
//        // sign url
//        $signedUrl = $this->uriSigner->sign($url);
//
//        $this->mailer->send(
//            from: $this->env_email,
//            to: $invitation->getDocEmail(),
//            subject: 'Confirmation de date de visite de collaborateur !',
//            htmlToRender: 'emails/doc_confirm.html.twig',
//            context: [
//                'confirmUrl' => $signedUrl,
//                'slot' => $invitation->getSelectedSlot(),
//                'collabName' => "zakariae"
//            ]
//        );
//    }
//
//
//    public function sendToRh(Invitation $invitation): void
//    {
//        $this->mailer->send(
//            from: $this->env_email,
//            to: $invitation->getDocEmail(),
//            subject: "La date ({$invitation->getSelectedSlot()}) est confirmé par le collaborateur {$invitation->getCollaboratorId()} et le docteur {$invitation->getDoctorId()} !",
//            htmlToRender: 'emails/Rh_alert_confirmation.html.twig',
//            context: [
//                'collabName' => "zakariae",
//                'DocName' => "bouanane",
//                'slot' => $invitation->getSelectedSlot()
//            ]
//        );
//    }
}
