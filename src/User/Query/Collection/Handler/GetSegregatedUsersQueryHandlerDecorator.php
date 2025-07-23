<?php

namespace App\User\Query\Collection\Handler;

use App\Service\Ldap\LdapCacheService;
use App\User\Query\Collection\GetSegregatedUsersHandlerInterface;
use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;

#[AsDecorator(decorates: GetSegregatedUsersQueryHandler::class)]
class GetSegregatedUsersQueryHandlerDecorator implements GetSegregatedUsersHandlerInterface
{
    public function __construct(
        #[AutowireDecorated]
        private GetSegregatedUsersHandlerInterface $innerHandler,
        private LdapCacheService $ldapCacheService,
    ) {
    }

    public function handle(GetSegregatedUsersQueryInterface $query): array
    {
        $key = $this->getCacheKey('ldap_group', $query->getGroupName());

        return $this->ldapCacheService->get($key, fn () => $this->innerHandler->handle($query));
    }

    private function getCacheKey(string $prefix, string $identifier): string
    {
        return sprintf('%s_%s', $prefix, $identifier);
    }
}
