<?php

namespace App\Profile\Query\Handler;

use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use App\Profile\Query\ProfileQueryInterface;
use App\Service\Ldap\LdapCacheService;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;

#[AsDecorator(decorates: DefaultProfileQueryHandler::class)]
class DefaultProfileQueryHandlerDecorator implements ProfileQueryHandlerInterface
{
    public function __construct(
        #[AutowireDecorated]
        private ProfileQueryHandlerInterface $innerHandler,
        private LdapCacheService $ldapCacheService
    ) {}

    public function handle(ProfileQueryInterface $query): mixed
    {
        $key = 'ldap_user_' . $query->getUserIdentifier();

        return $this->ldapCacheService->get($key, fn () => $this->innerHandler->handle($query));
    }
}
