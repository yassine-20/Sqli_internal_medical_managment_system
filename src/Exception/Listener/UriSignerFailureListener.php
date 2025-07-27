<?php

declare(strict_types=1);

namespace App\Exception\Listener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Exception\SignedUriException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

#[AsEventListener]
class UriSignerFailureListener
{
    public function __construct(private Environment $twig)
    {
    }

    /**
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function __invoke(ExceptionEvent $event): void
    {
        $throwable = $event->getThrowable();

        if (!$throwable instanceof SignedUriException) {
            return;
        }

        $response = new Response();

        $response->setContent($this->twig->render('confirmation_page/invalid_invite.html.twig'));

        $event->setResponse($response);
    }
}
