<?php

declare(strict_types=1);

namespace App\User\Query\Collection\Handler;

use App\DTO\User;
use App\Security\Ldap\LdapEntryProviderInterface;
use App\User\Query\Collection\GetSegregatedUsersHandlerInterface;
use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias]
class GetSegregatedUsersQueryHandler implements GetSegregatedUsersHandlerInterface
{
    public function __construct(
        private LdapEntryProviderInterface $ldapEntryProvider,
    ) {
    }

    /**
     * @return User[]
     */
    public function handle(GetSegregatedUsersQueryInterface $query): array
    {
        $entries = $this->ldapEntryProvider->getUsersByGroup($query->getGroupName());

        return \array_map(fn ($e) => new User(
            $e->getAttribute('displayName')[0] ?? $e->getAttribute('cn')[0],
            $e->getAttribute('mail')[0] ?? '',
            $e->getAttribute('cn')[0]
        ), $entries);
    }
}
