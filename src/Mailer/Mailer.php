<?php

declare(strict_types=1);

namespace App\Mailer;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Twig\Environment as TwigEnvironment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class Mailer
{
    public function __construct(
        private MailerInterface $mailer,
        private TwigEnvironment $twig,
    ) {
    }

    /**
     * @throws TransportExceptionInterface
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function send(
        string $from,
        string|array $to,
        string $subject,
        string $htmlToRender,
        array $context = [],
        array $cc = [],
    ): void {
        $html = $this->twig->render($htmlToRender, $context);

        $email = (new TemplatedEmail())
            ->from($from)
            ->subject($subject)
            ->html($html)
            ->context($context);

        // Handle TO recipients
        if (\is_array($to)) {
            foreach ($to as $recipient) {
                $email->addTo($recipient);
            }
        } else {
            $email->to($to);
        }

        foreach ($cc as $ccRecipient) {
            $email->addCc($ccRecipient);
        }

        $this->mailer->send($email);
    }
}
