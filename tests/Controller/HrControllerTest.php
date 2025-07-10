<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\User;

final class HrControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();

        // Simule un utilisateur avec le rôle attendu
        $mockUser = new class implements UserInterface {
            public function getRoles(): array { return ['ROLE_TLRH']; }
            public function getPassword(): ?string { return null; }
            public function getSalt(): ?string { return null; }
            public function getUsername(): string { return 'test_user'; }
            public function getUserIdentifier(): string { return 'test_user'; }
            public function eraseCredentials(): void {}
        };

        // Se connecter avec l'utilisateur simulé
        $client->loginUser($mockUser);

        // Appeler la route protégée
        $client->request('GET', '/hr');

        // Assertion simple
        $this->assertResponseIsSuccessful(); // 200 OK
    }
}
