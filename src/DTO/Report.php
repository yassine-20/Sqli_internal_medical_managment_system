<?php

namespace App\DTO;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class Report
{
    public ?string $content = null;
    public ?string $attachmentName = null;

    public ?UploadedFile $attachment = null;

    public ?int $appointmentId = null;
   
}
