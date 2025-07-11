<?php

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
    public function upload(UploadedFile $file, string $directory = ''): string
    {
        $filename = uniqid().'.'.$file->guessExtension();
        $path = rtrim($directory, '/').'/'.$filename;

        $stream = fopen($file->getPathname(), 'r');
        $this->storage->writeStream($path, $stream);
        fclose($stream);

        return $path;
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
