<?php

namespace App\Controller;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestLogController
{
    #[Route('/test-log')]
    public function __invoke(LoggerInterface $logger): Response
    {
        $logger->error('Test log rotation prod OK');
        return new Response('Log created in prod');
    }
}
