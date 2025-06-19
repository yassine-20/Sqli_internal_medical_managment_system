<?php

namespace App\Transformer;

use App\DTO\User;

class UserTransformer
{
    public static function toCn(?User $user): ?string
    {
        return $user?->cn;
    }
}
