<?php

namespace App\Profile\Query\Handler;

use App\DTO\User as UserDTO;
use App\Profile\Query\ProfileQueryInterface;
use App\Service\Ldap\LdapCacheService;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;

#[AsDecorator(decorates: GetUserFromLdapQueryHandler::class)]
class GetUserFromLdapQueryHandlerDecorator implements ProfileQueryHandlerInterface
{
    public function __construct(
        #[AutowireDecorated]
        private ProfileQueryHandlerInterface $innerHandler,
        private LdapCacheService $ldapCacheService,
    ) {
    }

    public function handle(ProfileQueryInterface $query): UserDTO
    {
        $key = 'ldap_user_'.$query->getUserIdentifier();

        return $this->ldapCacheService->get($key, fn () => $this->innerHandler->handle($query));
    }
}
