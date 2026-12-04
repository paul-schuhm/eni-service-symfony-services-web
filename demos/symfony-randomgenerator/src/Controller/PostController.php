<?php

namespace App\Controller;

use App\Dto\Post as DtoPost;
use App\Entity\Category;
use App\Entity\Post;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

# Préfixer toutes les routes de la classe Controller
#[Route('/posts', name: 'post')]
final class PostController extends AbstractController
{
    #[Route('', name: 'post_collection', methods: ['POST'])]
    //Injecter une instance de EntityManagerInterface dans le controleur
    public function index(
        #[MapRequestPayload] DtoPost $postDto,
        EntityManagerInterface $em
    ): Response {

        $post = $postDto->toEntity();
        //Valide la composition (via persist en cascade)
        $em->persist($post);
        //Effectuer la transaction (appliquer les changements)
        $em->flush();
        dump($post);
        return new Response();
    }
}
