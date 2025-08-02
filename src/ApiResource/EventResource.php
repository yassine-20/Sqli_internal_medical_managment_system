<?php

declare(strict_types=1);

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Api\State\Provider\CalendarEventProvider;
use App\Api\State\Provider\EventProvider;

#[ApiResource(
    operations: [
        new GetCollection(
            provider: EventProvider::class,
            formats: ['json' => ['application/vnd.api+json', 'application/json']]
        ),
        new GetCollection(
            uriTemplate: '/v2/calendar/events',
            provider: CalendarEventProvider::class,
            formats: ['json' => ['application/vnd.api+json', 'application/json']]
        ),
    ],
)]
class EventResource
{
    public function __construct(
        public \DateTime $start,
        public \DateTime $end,
        public string $title,
        public int $id,
        public string $backgroundColor,
        public string $textColor,
        public bool $editable = false,
        public string $collaborateur = '',
        public string $doctor = '',
    ) {
    }
}
