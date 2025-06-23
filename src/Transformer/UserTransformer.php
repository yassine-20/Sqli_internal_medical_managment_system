<?php

namespace App\Transformer;

use App\DTO\User;

class UserTransformer
{
    public static function toCn(?User $user): ?string
    {
        return $user?->cn;
    }

    public static function fromCn(?string $cn): ?User
    {
        if (!$cn) {
            return null;
        }

        $user = new User();
        $user->cn = $cn;

        return $user;
    }
}
