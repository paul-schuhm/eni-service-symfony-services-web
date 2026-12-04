<?php

namespace App\Controller;

use App\Dto\Post as DtoPost;
use App\Entity\Category;
use App\Entity\Post;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

# Préfixer toutes les routes de la classe Controller
#[Route('/posts', name: 'post_')]
final class PostController extends AbstractController
{

    #[Route('/{id}', name: 'single', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function single(EntityManagerInterface $em, int $id): JsonResponse
    {
        $post = $em->getRepository(Post::class)->findBy(['id' => $id]);
        return $this->json([
            'data' => $post
        ]);
    }

    #[Route('', name: 'collection', methods: ['POST'])]
    //Injecter une instance de EntityManagerInterface dans le controleur
    public function list(
        #[
            MapRequestPayload(
                validationFailedStatusCode: Response::HTTP_UNPROCESSABLE_ENTITY
            )
        ] DtoPost $postDto,
        EntityManagerInterface $em,
        UrlGeneratorInterface $url
    ): Response {

        $post = $postDto->toEntity();
        //Valide la composition (via persist en cascade)
        $em->persist($post);
        //Effectuer la transaction (appliquer les changements)
        $em->flush();
        return new Response(
            status: Response::HTTP_CREATED,
            headers: [
                ['Location' =>
                $url->generate(
                    'post_single',
                    ['id' => $post->getId()]
                )]
            ]
        );
    }
}
