<?php

namespace App\User\Query\Collection\Handler;

use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use Psr\Cache\InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class GetSegregatedUsersQueryHandlerDecorator
{
    public function __construct(
        private GetSegregatedUsersQueryHandler $innerHandler,
        #[Target('app.ldap_cache')]
        private CacheInterface $ldapCache,
        private LoggerInterface $logger,
    ) {
    }

    /**
     * @throws InvalidArgumentException
     */
    public function handle(GetSegregatedUsersQueryInterface $query): array
    {
        $groupName = $query->getGroupName();

        return $this->ldapCache->get('ldap_group_'.$groupName, function (ItemInterface $item) use ($groupName, $query) {
            $this->logger->info('Appel LDAP pour le groupe : '.$groupName);
            $this->logger->info('Cache utilise : '.get_class($this->ldapCache));
            $item->expiresAfter(86400);

            return $this->innerHandler->handle($query);
        });
    }
}
