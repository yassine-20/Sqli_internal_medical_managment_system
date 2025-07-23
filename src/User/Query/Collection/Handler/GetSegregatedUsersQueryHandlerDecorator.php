<?php

declare(strict_types=1);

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
        $key = 'ldap_group_'.$query->getGroupName();

        return $this->ldapCacheService->get($key, fn () => $this->innerHandler->handle($query));
    }
}
