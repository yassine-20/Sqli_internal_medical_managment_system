<?php

namespace App\DTO;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class SpontaneousVisit
{
    public ?string $motif = null;

    /** @var UploadedFile[]|null */
    public ?array $attachments = [];

    public ?string $collaboratorName = null;
}
