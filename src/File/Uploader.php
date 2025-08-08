<?php

declare(strict_types=1);

namespace App\File;

use League\Flysystem\FilesystemException;
use League\Flysystem\FilesystemOperator;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class Uploader
{
    public function __construct(
        private FilesystemOperator $storage,
    ) {
    }

    /**
     * @throws FilesystemException
     */
    public function upload(UploadedFile $file): string
    {
        $originalName = \pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->guessExtension();
        $filename = $originalName.'_'.\uniqid().'.'.$extension;

        $stream = \fopen($file->getPathname(), 'r');
        $this->storage->writeStream($filename, $stream);
        \fclose($stream);

        return $filename;
    }

    /**
     * @throws FilesystemException
     */
    public function delete(string $path): void
    {
        if ($this->storage->fileExists($path)) {
            $this->storage->delete($path);
        }
    }
}
