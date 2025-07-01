<?php

namespace App\Mapper;

use App\DTO\User;
use App\Profile\Query\GetUserProfileQuery;
use App\Profile\Query\Handler\GetUserFromLdapQueryHandler;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class AppointmentToDtoMapper implements TransformCallableInterface
{
    private ProfileQueryHandlerInterface $handler;

    public function __construct(
        #[Autowire(service: GetUserFromLdapQueryHandler::class)]
        ProfileQueryHandlerInterface $handler,
    ) {
        $this->handler = $handler;
    }

    /**
     * @param mixed $value
     * @param object $source
     * @param object|null $target
     *
     * @return mixed
     */
    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        // @TODO load data from the LDAP server and create the User object

        return $this->handler->handle(new GetUserProfileQuery($value));
    }
}
