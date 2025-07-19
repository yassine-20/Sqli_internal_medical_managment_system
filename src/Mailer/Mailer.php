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

    public function send(string $from, string|array $to, string $subject, string $htmlToRender, array $context = []): void
    {
        if (\is_string($to)) {
            $destination = [$to];
        } else {
            $destination = $to;
        }

        $email = (new TemplatedEmail())
            ->from($from);

        foreach ($destination as $recipient) {
            $email->addTo($recipient);
        }

        $email->subject($subject)
            ->htmlTemplate($htmlToRender)
            ->context($context);

        $this->mailer->send($email);
    }
}
