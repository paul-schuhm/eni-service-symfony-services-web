<?php

namespace App\Dto;

use App\Entity\Category;
use App\Entity\Post as EntityPost;
use Symfony\Component\Validator\Constraints as Assert;

use DateTimeImmutable;

/**
 * DT0 pour la création et la mise à jour d'un article
 */
readonly class Post
{
    public function __construct(

        #[Assert\Length(min: 1, max: 120)]
        public ?string $title = null,

        #[Assert\Length(min: 1, max: 500)]
        public ?string $content = null,

        #[Assert\Date]
        // public ?DateTimeImmutable $publishedAt = null
        public ?string $publishedAt = null
    ) {}

    /**
     * Retourne une instance valide d'Entity\Post
     * @return \App\Entity\Post
     */
    public function toEntity(): EntityPost
    {
        return new EntityPost(
            title: $this->title,
            content: $this->content,
            // publishedAt: $this->publishedAt
            publishedAt: new DateTimeImmutable($this->publishedAt)
        );
    }
}
