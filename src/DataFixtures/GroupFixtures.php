<?php

declare(strict_types=1);

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Ldap;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

class GroupFixtures  extends Fixture
{
    use RemoveTrait;

    public function __construct(
        private readonly Ldap $ldap,
        #[Autowire(env: 'SEARCH_DN')] private string $searchDn,
        #[Autowire(env: 'LDAP_ADMIN_PASSWORD')] private string $searchPassword,
        private readonly DecoderInterface $decoder,
    ) {

    }
    public function load(ObjectManager $manager): void
    {
        $this->ldap->bind($this->searchDn, $this->searchPassword);

        $this->removeChildEntries('dc=ldaplocal,dc=com', '(&(objectclass=groupOfNames))');

        $this->removeBaseEntry("ou=groups,dc=ldaplocal,dc=com");

        $entryManager = $this->ldap->getEntryManager();

        $usersEntries = $this->decoder->decode(
            data: \file_get_contents(__DIR__.'/Data/roles.json'),
            format: 'json',
        );

        /** @var Entry $entry */
        foreach ($usersEntries as $user) {
            $entry = new Entry(dn: $user['dn'], attributes: $user['attributes']);
            $entryManager->add($entry);
        }
    }
}
