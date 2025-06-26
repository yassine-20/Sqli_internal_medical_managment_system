<?php

declare(strict_types=1);

namespace App\Mapper;

use App\DTO\User;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class AppointmentToDtoMapper implements TransformCallableInterface
{
    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        // @TODO load data from the LDAP server and create the User object

        return new User(displayName: '', cn: '', mail: '');
    }
}
