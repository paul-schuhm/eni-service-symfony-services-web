<?php

namespace App\Entity;

use App\Repository\PostRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Dto\PostRepresentation;

/**
 * Rich Entity Post
 */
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
        #[ORM\Column(length: 600)]
        private ?string $content = null,
        #[ORM\Column]
        private ?\DateTimeImmutable $publishedAt = null,
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getPublishedAt(): \DateTimeImmutable
    {
        return $this->publishedAt;
    }

    //Pas besoin de valider car l'entité est TOUJOURS dans un état valide
    public function toRepresentation(): PostRepresentation
    {
        return new PostRepresentation(
            id: $this->id ?? throw new \LogicException('Post non persisté.'),
            title: $this->title,
            content: $this->content,
            publishedAt: $this->publishedAt,
        );
    }

    public function update(
        ?string $title,
        ?string $content,
        ?\DateTimeImmutable $publishedAt,
    ): void {
        $this->title = $title ?? $this->title;
        $this->content = $content ?? $this->content;
        $this->publishedAt = $publishedAt ?? $this->publishedAt;
    }
}
