<?php

namespace App\DTO;

abstract class VisiteRequest
{
    public ?string $motif = null;
    public ?string $collaboratorName = null;
}
