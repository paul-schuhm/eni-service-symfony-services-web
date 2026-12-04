<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Post;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

# Préfixer toutes les routes de la classe Controller
#[Route('/posts', name: 'post')]
final class PostController extends AbstractController
{
    #[Route('', name: 'post_collection', methods: ['POST'])]
    //Injecter une instance de EntityManagerInterface dans le controleur
    public function index(EntityManagerInterface $em): Response
    {
        $post = new Post(
            title: "Lorem Ipsum",
            content: "Some content...",
            publishedAt: new DateTimeImmutable("2026-12-04"),
            category: new Category(
                code: 'sport',
                label: 'Sport'
            )
        );

        //Fait votre business avec votre entité...
        //Enregistrement un changement à apporter
        $em->persist($post);

        //Effectuer la transaction (appliquer les changements)
        $em->flush();
        
        dump($post);

        return new Response();
    }
}
