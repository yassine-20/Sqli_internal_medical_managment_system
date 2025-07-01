<?php

namespace App\DataFixtures;

use App\DataFixtures\Trait\RemoveTrait;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Ldap\Adapter\ExtLdap\EntryManager;
use Symfony\Component\Ldap\Ldap;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

class UserFixtures extends Fixture implements FixtureGroupInterface
{
    use RemoveTrait;

    public function __construct(
        private Ldap $ldap,
        private DecoderInterface $decoder,
        #[Autowire(env: 'SEARCH_DN')] private readonly string $searchDn,
        #[Autowire(env: 'LDAP_ADMIN_PASSWORD')] private readonly string $adminPassword,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $this->ldap->bind($this->searchDn, $this->adminPassword);

        /** @var EntryManager $entryManager */
        $entryManager = $this->ldap->getEntryManager();

        $path = \dirname(__DIR__, 2).'/fixtures/ldap/users.json';

        $this->doReload($entryManager, $path);
    }

    public static function getGroups(): array
    {
        return ['ldap'];
    }
}
