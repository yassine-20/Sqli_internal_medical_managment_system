<?php

declare(strict_types=1);

namespace App\DTO;

class Invitation
{
    public string $signedUrl;

    public string $token;

    public string $toAddress;

    public \DateTimeImmutable $createdAt;
}
