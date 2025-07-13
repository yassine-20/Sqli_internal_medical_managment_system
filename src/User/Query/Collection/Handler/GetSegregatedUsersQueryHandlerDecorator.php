<?php

declare(strict_types=1);

namespace App\User\Query\Collection\Handler;

use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use App\User\Query\Collection\GetSegregatedUsersHandlerInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class GetSegregatedUsersQueryHandlerDecorator implements GetSegregatedUsersHandlerInterface
{
    public function __construct(
        private GetSegregatedUsersHandlerInterface $innerHandler,
        #[Target('app.ldap_cache')]
        private CacheInterface $ldapCache,
    ) {}

    public function handle(GetSegregatedUsersQueryInterface $query): array
    {
        $groupName = $query->getGroupName();

        return $this->ldapCache->get('ldap_group_' . $groupName, function (ItemInterface $item) use ($query) {
            $item->expiresAfter(86400); 
            return $this->innerHandler->handle($query);
        });
    }
}
