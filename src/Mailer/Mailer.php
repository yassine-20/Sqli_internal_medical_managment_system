<?php

namespace App\Mailer;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Twig\Environment as TwigEnvironment;


class Mailer
{
    public function __construct(
        private MailerInterface $mailer,
        private TwigEnvironment $twig
    ) {}

    public function send(string $from , string $to, string $subject, string $htmlToRender , array $context = []): void
    {
        
        $html = $this->twig->render($htmlToRender, $context);
        $email = (new TemplatedEmail())
            ->from($from)
            ->to($to)
            ->subject($subject)
            ->html($html)
            ->context($context) ;

        $this->mailer->send($email);
    }
}
