<?php
// src/DataFixtures/RoleFixtures.php
namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Symfony\Component\Ldap\LdapInterface;
use Symfony\Component\Ldap\Entry;
use Doctrine\Persistence\ObjectManager;


class RoleFixtures extends Fixture implements FixtureGroupInterface
{
    protected static string $defaultName = 'app:load-ldap-fixtures';

    private LdapInterface $ldap;
    private string $baseDn = 'dc=ldaplocal,dc=com';

    public function __construct(LdapInterface $ldap)
    {
        $this->ldap = $ldap;
    }

    public function load(ObjectManager $manager): void
    {
        // Bind as LDAP admin
        $this->ldap->bind(
            'cn=admin,' . $this->baseDn,
            $_ENV['LDAP_ADMIN_PASSWORD']
        );

        $entryManager = $this->ldap->getEntryManager();

        // Ensure 'ou=groups' exists
        $ouGroupsDn = 'ou=groups,' . $this->baseDn;
        $ouGroupsEntry = new Entry($ouGroupsDn, [
            'objectClass' => ['top', 'organizationalUnit'],
            'ou'          => ['groups'],
        ]);
        try {
            $entryManager->add($ouGroupsEntry);
        } catch (\Throwable) {
            // already exists
        }

        $usersOuDn = 'ou=users,' . $this->baseDn;

        // Collect group membership data based on LDIF definitions
        $memberships = [
            'USER' => ['cn=ikhadiri,' . $usersOuDn],
            'ADMIN' => ['cn=iboukhari,' . $usersOuDn],
            'TLRH' => ['cn=ikhadiri,' . $usersOuDn, 'cn=iboukhari,' . $usersOuDn],
        ];

        foreach ($memberships as $group => $members) {
            $dn = sprintf('cn=%s,%s', $group, $ouGroupsDn);
            // Remove old entry
            try {
                $entryManager->remove(new Entry($dn), true);
            } catch (\Throwable) {
                // ignore
            }
            // Add with correct members
            $entryManager->add(new Entry($dn, [
                'objectClass' => ['top', 'groupOfNames'],
                'cn'          => [$group],
                'member'      => $members,
            ]));
        }
    }

    public static function getGroups(): array
    {
        return ['ldap'];
    }
}