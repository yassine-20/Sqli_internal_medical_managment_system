<?php

namespace App\Controller;

use League\Flysystem\FilesystemOperator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;

final class FileController extends AbstractController
{
    #[Route('/attachment/{filename}', name: 'view_attachment', requirements: ['filename' => '.+'])]
    public function view(
        string $filename,
        #[Autowire(service: 'default.storage')] FilesystemOperator $storage,
    ): Response {
        if (!$storage->fileExists($filename)) {
            throw $this->createNotFoundException('Fichier non trouvé.');
        }

        $stream = $storage->readStream($filename);

        return new Response(stream_get_contents($stream), 200, [
            'Content-Type' => $this->getMimeType($filename),
            'Content-Disposition' => ResponseHeaderBag::DISPOSITION_INLINE,
        ]);
    }

    private function getMimeType(string $filename): string
    {
        return match (pathinfo($filename, PATHINFO_EXTENSION)) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
