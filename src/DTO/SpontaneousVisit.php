<?php

namespace App\DTO;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class SpontaneousVisit extends VisiteRequest
{
    /** @var UploadedFile[]|null */
    public ?array $attachments = [];
}
