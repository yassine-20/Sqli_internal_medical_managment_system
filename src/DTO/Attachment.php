<?php

declare(strict_types=1);

namespace App\DTO;

class Attachment
{
    public ?string $title = null;
    public ?string $filename = null;
    public ?string $originalName = null;
    public ?\DateTimeImmutable $uploadedAt = null;
}
