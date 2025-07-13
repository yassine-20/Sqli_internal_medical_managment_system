<?php

namespace App\Service;

use App\Entity\Invitation;
use App\Mailer\Mailer;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\UriSigner;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SendConfirmationEmail
{
    public function __construct(
        private Mailer $mailer,
        private UrlGeneratorInterface $router,
        #[Autowire(env: 'NOREPLY_EMAIL')] private string $env_email,
        private UriSigner $uriSigner,
    ) {
    }

    public function sendToCollab(Invitation $invite): void
    {
        // => look for collab using id insteadd of this static data
        // $displayName = $this->CollabRepository->findCollabName($invite->getCollaboratorId());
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
        dump(__METHOD__);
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
    }

    public function sendToDoc(Invitation $invitation): void
    {
        $url = $this->router->generate(
            'doc_confirmation_pages',
            [
                'token' => $invitation->getToken(),
                'slot' => $invitation->getSelectedSlot(),
                'collabName' => 'zakariae',
            ],
            UrlGeneratorInterface::ABSOLUTE_URL
        );

        // sign url
        $signedUrl = $this->uriSigner->sign($url);

        $this->mailer->send(
            from: $this->env_email,
            to: $invitation->getDocEmail(),
            subject: 'Confirmation de date de visite de collaborateur !',
            htmlToRender: 'emails/doc_confirm.html.twig',
            context: [
                'confirmUrl' => $signedUrl,
                'slot' => $invitation->getSelectedSlot(),
                'collabName' => 'zakariae',
            ]
        );
    }

    public function sendToRh(Invitation $invitation): void
    {
        $this->mailer->send(
            from: $this->env_email,
            to: $invitation->getDocEmail(),
            subject: "La date ({$invitation->getSelectedSlot()}) est confirmé par le collaborateur {$invitation->getCollaboratorId()} et le docteur {$invitation->getDoctorId()} !",
            htmlToRender: 'emails/doc_confirm.html.twig',
            context: [
                'collabName' => 'zakariae',
                'DocName' => 'bouanane',
                'Date' => $invitation->getSelectedSlot(),
            ]
        );
    }
}
