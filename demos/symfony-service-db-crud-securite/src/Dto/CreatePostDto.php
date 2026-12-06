<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;
use App\Entity\Post;

final readonly class CreatePostDto
{
    public function __construct(
        #[Assert\NotBlank, Assert\Length(max: 120)]
        public string $title,
        #[Assert\NotBlank, Assert\Length(max: 600)]
        public string $content,
        #[Assert\GreaterThan('now')]
        public \DateTimeImmutable $publishedAt,
    ) {}

    public function toEntity(): Post
    {
        return new Post(title: $this->title, content: $this->content, publishedAt: $this->publishedAt);
    }
}
