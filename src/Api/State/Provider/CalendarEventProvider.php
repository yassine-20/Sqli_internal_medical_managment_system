<?php

declare(strict_types=1);

namespace App\Api\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Domain\Calendar\Factory\DefaultCalendarEventFactory;
use Symfony\Component\Security\Core\Exception\InvalidCsrfTokenException;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

final class CalendarEventProvider implements ProviderInterface
{
    public function __construct(
        private CsrfTokenManagerInterface $csrfTokenManager,
        private DefaultCalendarEventFactory $calendarEventFactory,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $parameters = $context['request']->query->all();

        // check CSRF token validity
        if (!$this->csrfTokenManager->isTokenValid(new CsrfToken('_filter_events_token', $parameters['appointment_filter']['_token']))) {
            throw new InvalidCsrfTokenException();
        }

        return $this->calendarEventFactory->getResults($context['request']);
    }
}
