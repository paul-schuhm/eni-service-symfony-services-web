<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Dto pour la mise à jour d'un article (via PUT ou PATCH)
 * Remarque : possibilité de le refactorer avec CreatePostDto pour
 * limiter le nombre de classes. Il faut seulement que les champs
 * soient nullables (mise à jour partielle)!
 */
class UpdatePostDto
{
    public function __construct(
        #[Assert\NotBlank(allowNull: true), Assert\Length(max: 120)]
        public ?string $title = null,
        #[Assert\NotBlank(allowNull: true), Assert\Length(max: 600)]
        public ?string $content = null,
        #[Assert\GreaterThan('now')]
        public ?\DateTimeImmutable $publishedAt = null,
    ) {}
}
