<?php

declare(strict_types=1);

namespace App\User\Query\Collection\Handler;

use App\DTO\User;
use App\User\Query\Collection\GetSegregatedUsersHandlerInterface;
use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;
use Symfony\Component\DependencyInjection\Attribute\AutowireDecorated;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

#[AsDecorator(decorates: GetSegregatedUsersQueryHandler::class)]
class GetSegregatedUsersQueryHandlerDecorator implements GetSegregatedUsersHandlerInterface
{
    public function __construct(
        #[AutowireDecorated]
        private GetSegregatedUsersHandlerInterface $innerHandler,
        #[Target('appLdapCache')]
        private CacheInterface $ldapCache,
    ) {
    }

    /**
     * @return User[]
     *
     * @throws InvalidArgumentException
     */
    public function handle(GetSegregatedUsersQueryInterface $query): array
    {
        $groupName = $query->getGroupName();

        return $this->ldapCache->get('ldap_group_'.$groupName, function (ItemInterface $item) use ($query) {
            return $this->innerHandler->handle($query);
        });
    }
}
