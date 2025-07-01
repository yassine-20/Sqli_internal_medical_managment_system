<?php

namespace App\Mapper;

use App\Enum\VisitType;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class ToVisiteTypeEnumTransformer implements TransformCallableInterface
{
    /**
     * @param mixed $value
     * @param object $source
     * @param object|null $target
     *
     * @return mixed
     */
    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        return VisitType::from($value);
    }
}
