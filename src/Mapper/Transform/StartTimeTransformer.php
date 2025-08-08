<?php

namespace App\Mapper\Transform;

use App\Entity\TimeSlot;
use App\Service\Utils\Date\BuildDate;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class StartTimeTransformer implements TransformCallableInterface
{
    public function __construct(
        #[Autowire(service: BuildDate::class)]
        private BuildDate $buildDate,
    ) {
    }

    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        if (!$value instanceof TimeSlot) {
            return null;
        }

        return $this->buildDate->buildDatetimeFrom($value->getDay(), $value->getStartTime());
    }
}
