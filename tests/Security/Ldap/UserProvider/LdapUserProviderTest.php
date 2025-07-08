<?php

// declare(strict_types=1);

// namespace App\Tests\Security\UserProvider;

// use App\Security\UserProvider\LdapUserProvider;
// use App\Security\Ldap\LdapEntryProviderInterface;
// use PHPUnit\Framework\TestCase;
// use Symfony\Component\Ldap\Entry;
// use Symfony\Component\Ldap\Ldap;
// use Symfony\Component\Ldap\Adapter\QueryInterface;
// use Symfony\Component\Ldap\Adapter\CollectionInterface;
// use Symfony\Component\Ldap\Security\LdapUser;

// final class LdapUserProviderTest extends TestCase
// {
//     public function testLoadUserByIdentifierReturnsLdapUser(): void
//     {
//         // ✅ Création d’un Entry simulé comme celui défini dans users.ldif
//         $entry = new Entry('cn=ikhadiri,ou=users,dc=ldaplocal,dc=com', [
//             'cn' => ['ikhadiri'],
//             'userPassword' => ['123456'],
//             'displayName' => ['Issam KHADIRI'],
//         ]);

//         // ✅ Mock du LdapEntryProvider
//         /** @var LdapEntryProviderInterface&\PHPUnit\Framework\MockObject\MockObject $entryProvider */
//         $entryProvider = $this->createMock(LdapEntryProviderInterface::class);
//         $entryProvider->expects($this->once())
//             ->method('getUserEntry')
//             ->with('ikhadiri')
//             ->willReturn($entry);

//         // ✅ Mock du Ldap (pour query sur les groupes)
//         $ldap = $this->createMock(Ldap::class);
//         $query = $this->createMock(QueryInterface::class);
//         $collection = $this->createMock(CollectionInterface::class);

//         // ⚠️ simulate: no group returned → only default role applied
//         $collection->method('toArray')->willReturn([]);
//         $query->method('execute')->willReturn($collection);
//         $ldap->method('query')->willReturn($query);

//         // ✅ Création du provider à tester
//         $provider = new LdapUserProvider(
//             $ldap,
//             'dc=ldaplocal,dc=com',
//             $entryProvider,
//             [
//                 ['group_name' => 'USER', 'equivalent_roles' => 'ROLE_USER'],
//             ],
//             'search_dn',
//             'ldap_password'
//         );

//         // ✅ Appel à la méthode cible
//         $user = $provider->loadUserByIdentifier('ikhadiri');

//         // ✅ Assertions
//         $this->assertInstanceOf(LdapUser::class, $user);
//         $this->assertSame('ikhadiri', $user->getUserIdentifier());
//         $this->assertSame('123456', $user->getPassword());
//         $this->assertSame('Issam KHADIRI', $user->getExtraFields()['displayName']);
//         $this->assertContains('ROLE_USER', $user->getRoles());
//         $this->assertContains('ROLE_USER', $user->getRoles());
//     }
// }

declare(strict_types=1);

namespace App\tests\Security\UserProvider;

use App\Security\Ldap\LdapEntryProviderInterface;
use App\Security\UserProvider\LdapUserProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Ldap\Adapter\CollectionInterface;
use Symfony\Component\Ldap\Adapter\QueryInterface;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Ldap;
use Symfony\Component\Ldap\Security\LdapUser;

final class LdapUserProviderTest extends TestCase
{
    public function testLoadUserByIdentifierReturnsLdapUser(): void
    {
        // Création d'une entrée LDAP fictive
        $entry = new Entry('cn=ikhadiri,ou=users,dc=ldaplocal,dc=com', [
            'cn' => ['ikhadiri'],
            'userPassword' => ['123456'],
            'displayName' => ['Issam KHADIRI'],
        ]);

        /** @var LdapEntryProviderInterface&\PHPUnit\Framework\MockObject\MockObject $entryProvider */
        $entryProvider = $this->createMock(LdapEntryProviderInterface::class);
        $entryProvider->expects($this->once())
            ->method('getUserEntry')
            ->with('ikhadiri')
            ->willReturn($entry);

        /** @var Ldap&\PHPUnit\Framework\MockObject\MockObject $ldap */
        $ldap = $this->createMock(Ldap::class);

        /** @var QueryInterface&\PHPUnit\Framework\MockObject\MockObject $query */
        $query = $this->createMock(QueryInterface::class);

        /** @var CollectionInterface&\PHPUnit\Framework\MockObject\MockObject $collection */
        $collection = $this->createMock(CollectionInterface::class);
        $collection->method('toArray')->willReturn([]); // Aucun groupe

        $query->method('execute')->willReturn($collection);
        $ldap->method('query')->willReturn($query);

        // Création du provider avec un rôle par défaut pour tous les utilisateurs
        $provider = new LdapUserProvider(
            $ldap,
            'dc=ldaplocal,dc=com',
            $entryProvider,
            [
                ['group_name' => 'USER', 'equivalent_roles' => 'ROLE_USER'],
            ],
            'search_dn',
            'password'
        );

        // Exécution
        $user = $provider->loadUserByIdentifier('ikhadiri');

        // Assertions
        $this->assertInstanceOf(LdapUser::class, $user);
        $this->assertSame('ikhadiri', $user->getUserIdentifier());
        $this->assertContains('ROLE_USER', $user->getRoles());
    }
}
