<?php

namespace App\Entity;

use App\Repository\PostRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    public function __construct(
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        private ?int $id = null,

        #[ORM\Column(length: 120)]
        private ?string $title = null,

        #[ORM\Column]
        private ?\DateTimeImmutable $publishedAt = null,

        #[ORM\Column(length: 500)]
        private ?string $content = null,

        //Cascade sur le persist
        #[ORM\ManyToOne(inversedBy: 'posts', cascade: ['persist'])]
        private ?Category $category = null,

    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getPublishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }
}
