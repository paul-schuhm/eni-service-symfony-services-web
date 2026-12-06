<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

use App\Repository\PostRepository;
use App\Entity\Post;
use App\Dto\CreatePostDto;
use App\Dto\PostRepresentation;
use App\Dto\UpdatePostDto;

#[Route('/posts', name: 'post_',stateless: true)]
final class PostController extends AbstractController
{

    #[Route('', name: 'collection', methods: ['GET'],)]
    public function list(PostRepository $repository): JsonResponse
    {
        return $this->json(
            PostRepresentation::fromEntities(
                $repository->findAll(),
                selfUrlFor: fn(Post $post) => $this->generateUrl(
                    'post_single',
                    ['id' => $post->getId()]
                ),
                collectionUrl: $this->generateUrl('post_collection'),
            ),
        );
    }

    #[Route('/{id}', name: 'single', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Post $post): JsonResponse
    {
        return $this->json(PostRepresentation::fromEntity(
            $post,
            selfUrl: $this->generateUrl('post_single', ['id' => $post->getId()]),
            collectionUrl: $this->generateUrl('post_collection')
        ));
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] CreatePostDto $postDto,
        EntityManagerInterface $em,
    ): Response {

        $post = $postDto->toEntity();
        $em->persist($post);
        $em->flush();

        return new Response(
            status: Response::HTTP_CREATED,
            headers: ['Location' => $this->generateUrl('post_single', ['id' => $post->getId()])],
        );
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(Post $post, #[MapRequestPayload] UpdatePostDto $dto, EntityManagerInterface $em): Response
    {
        $post->update($dto->title, $dto->content, $dto->publishedAt);
        $em->flush();
        return new Response(status: Response::HTTP_NO_CONTENT); // 204 No Content
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(Post $post, EntityManagerInterface $em): Response
    {
        $em->remove($post);
        $em->flush();
        return new Response(status: Response::HTTP_NO_CONTENT);   // 204, pas de body
    }
}
