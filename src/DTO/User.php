<?php

namespace App\DTO;

namespace App\DTO;

class User
{
    public ?string $displayName = null;
    public ?string $mail = null;
    public ?string $cn = null;
    public ?string $identifier = null;

    public function __construct(?string $displayName = null, ?string $mail = null, ?string $cn = null)
    {
        $this->displayName = $displayName;
        $this->mail = $mail;
        $this->cn = $this->identifier = $cn;
    }

    public function getFullName(): string
    {
        return $this->displayName ?? $this->cn ?? 'N/A';
    }
}
