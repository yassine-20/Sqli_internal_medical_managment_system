<?php
namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Ldap;
use Symfony\Component\Ldap\Exception\LdapException;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

class RoleFixtures extends Fixture implements FixtureGroupInterface
{
    public function __construct(
        private Ldap $ldap,
        private DecoderInterface $decoder,
        #[Autowire(env: 'SEARCH_DN')] private readonly string $searchDn,
        #[Autowire(env: 'LDAP_ADMIN_PASSWORD')] private readonly string $adminPassword,
        #[Autowire(env: 'LDAP_BASE_DN')] private readonly string $baseDn
    ) {}

    public function load(ObjectManager $manager): void
    {
        $this->ldap->bind($this->searchDn, $this->adminPassword);
        $entryManager = $this->ldap->getEntryManager();

        $path    = \dirname(__DIR__, 2) . '/fixtures/ldap/roles.json';
        $content = \file_get_contents($path);
        $entries = $this->decoder->decode($content, 'json');

        foreach ($entries as $item) {
            $dn         = $item['dn'];
            $attributes = $item['attributes'];

            if (in_array('organizationalUnit', $attributes['objectClass'], true)) {
                $search = $this->ldap
                    ->query($dn, '(objectClass=*)', ['scope' => 'base'])
                    ->execute();

                if ($search->count() > 0) {
                    $entryManager->update(new Entry($dn, $attributes));
                } else {
                    $entryManager->add(new Entry($dn, $attributes));
                }
            } else {
                try {
                    $entryManager->remove(new Entry($dn), true);
                } catch (LdapException) {
                    // ignore “not found” or permission errors
                }
                $entryManager->add(new Entry($dn, $attributes));
            }
        }
    }

    public static function getGroups(): array
    {
        return ['ldap'];
    }
}