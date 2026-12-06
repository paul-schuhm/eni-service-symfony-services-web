<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\AccessToken;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class ApiLoginController extends AbstractController
{
    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function index(
        #[CurrentUser] ?User $user,
        EntityManagerInterface $em,
    ): Response {
        if (null === $user) {
            return $this->json(['message' => 'missing credentials'], Response::HTTP_UNAUTHORIZED);
        }


        $plainToken = bin2hex(random_bytes(32));
        $em->persist(new AccessToken($user, $plainToken, new \DateTimeImmutable('+1 hour')));
        $em->flush();

        return $this->json([
            'user'  => $user->getUserIdentifier(),
            'token' => $plainToken,
        ]);
    }
}
