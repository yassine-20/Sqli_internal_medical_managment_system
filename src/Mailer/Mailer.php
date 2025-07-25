<?php

namespace App\Mailer;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Twig\Environment as TwigEnvironment;

class Mailer
{
    public function __construct(
        private MailerInterface $mailer,
        private TwigEnvironment $twig,
    ) {
    }

    /**
     * @param string|array $to           - un seul email ou un tableau d'emails
     * @param string       $htmlToRender - chemin vers le template Twig
     * @param array        $context      - variables pour le template
     */
    public function send(string $from, string|array $to, string $subject, string $htmlToRender, array $context = []): void
    {
        $html = $this->twig->render($htmlToRender, $context);

        $email = (new TemplatedEmail())
            ->from($from)
            ->subject($subject)
            ->html($html)
            ->context($context);

        if (\is_array($to)) {
            foreach ($to as $recipient) {
                $email->addTo($recipient);
            }
        } else {
            $email->to($to);
        }

        $this->mailer->send($email);
    }
}
