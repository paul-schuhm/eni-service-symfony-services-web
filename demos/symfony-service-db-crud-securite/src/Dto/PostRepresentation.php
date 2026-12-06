<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Serializer\Attribute\SerializedName;

use App\Entity\Post;

/**
 * Représentation d'un Post retourné par le service
 * Remarque: pas besoin de revalider ici car le DTO
 * est construit à partir d'une Entité qui est toujours
 * dans un état valide par définition !
 */
final readonly class PostRepresentation
{
    public function __construct(
        /**
         * Clé réservée pour les liens (format HAL)
         * #[SerializedName('_links')] indique au Serializer de Symfony quel nom de clé utiliser dans le JSON pour une propriété PHP, quand il diffère du nom de la propriété.
         * @var array
         */
        #[SerializedName('_links')]
        public array $links,
        public int $id,
        public string $title,
        public string $content,
        public \DateTimeImmutable $publishedAt,
    ) {}

    public static function fromEntity(
        Post $post,
        string $selfUrl,
        string $collectionUrl
    ): self {
        return new self(
            links: [
                'self' => ['href' => $selfUrl],
                'collection' => ['href' => $collectionUrl],
            ],
            id: $post->getId() ?? throw new \LogicException('Post non persisté.'),
            title: $post->getTitle(),
            content: $post->getContent(),
            publishedAt: $post->getPublishedAt(),

        );
    }

    /**
     * @param iterable<Post> $posts
     * @return list<self>
     */
    public static function fromEntities(
        iterable $posts,
        callable $selfUrlFor,
        string $collectionUrl
    ): array {
        $result = [];
        foreach ($posts as $post) {
            $result[] = self::fromEntity($post, $selfUrlFor($post), $collectionUrl);
        }

        return $result;
    }
}
