<?php

require './vendor/autoload.php';

use Ps\App\Models\Post;
use Ps\App\Models\User;


/**
 * Liste des users en base
 */
$users = [
    new User("John", "Doe"),
    new User("Jane", "Doe"),
];

/**
 * Liste des posts en base
 */
$posts = [
    new Post("post-a", "Article A", new DateTimeImmutable("2026-11-01"), 1, "Lorem A"),
    new Post("post-b", "Article B", new DateTimeImmutable("2026-11-02"), 2," Lorem B"),
    new Post("post-c", "Article C", new DateTimeImmutable("2026-11-03"), 1," Lorem C"),
    new Post("post-d", "Article D", new DateTimeImmutable("2026-11-04"), 2," Lorem D"),
    new Post("post-e", "Article E", new DateTimeImmutable("2026-11-05"), 1," Lorem E"),
    new Post("post-f", "Article F", new DateTimeImmutable("2026-11-06"), 2," Lorem F"),
];
