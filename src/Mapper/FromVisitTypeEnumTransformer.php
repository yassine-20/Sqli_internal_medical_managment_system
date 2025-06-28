<?php

namespace App\Mapper;

use Symfony\Component\ObjectMapper\TransformCallableInterface;

class FromVisitTypeEnumTransformer implements TransformCallableInterface
{
    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        return $value->value;
    }
}
