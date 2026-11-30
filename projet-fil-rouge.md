# Pratique : Projet fil rouge (mini CMS headless)

[Pratique : Projet fil rouge (mini CMS headless)](#pratique--projet-fil-rouge-mini-cms-headless)

- [Pratique : Projet fil rouge (mini CMS headless)](#pratique--projet-fil-rouge-mini-cms-headless)
  - [Spécifications](#spécifications)
  - [Prérequis](#prérequis)
  - [Module 01 : PHP moderne](#module-01--php-moderne)
    - [Spécifications à implémenter](#spécifications-à-implémenter)
    - [Partie 1 : *Vanilla* PHP](#partie-1--vanilla-php)
    - [Partie 2 : migration vers du PHP *moderne* avec l'*autoloading* PSR-4 et Composer](#partie-2--migration-vers-du-php-moderne-avec-lautoloading-psr-4-et-composer)
    - [Partie 3 : Qualité et tests](#partie-3--qualité-et-tests)
      - [Appliquer les *coding standards* de Symfony](#appliquer-les-coding-standards-de-symfony)
      - [Analyse statique avec phpStan](#analyse-statique-avec-phpstan)
      - [Générer la documentation](#générer-la-documentation)
      - [Tests](#tests)
  - [Module 02 : CMS headless avec Symfony et Doctrine](#module-02--cms-headless-avec-symfony-et-doctrine)
    - [Spécifications à implémenter](#spécifications-à-implémenter-1)

## Spécifications

Nous souhaitons concevoir et développer un service web de gestion de *contenus* (*Content Managment System (CMS)* headless).

Le service permet au public de consulter les articles et aux membres de la rédaction de publier des articles tout en garantissant un *processus éditorial*.

Le *processus éditorial* est le suivant : lorsqu'un·e auteur·ice rédige un article il est à l'état de *brouillon* (*draft*). Une fois terminé, l'article passe dans un état *révision* (*pending*) et doit être validé par un·e *éditeur·ice* avant d'être publié. Un·e *éditeur·ice* peut modifier n'importe quel article, un·e auteur·ice ne peut modifier que ses propres articles.

> On implémentera les spécifications de manière progressive au cours de la formation. Spécifications laissées incomplètes volontairement, ouvert aux suggestions !

## Prérequis

- PHP 8+
- Composer
- [cURL](https://curl.se/)
- [jq](https://jqlang.org/)

## Module 01 : PHP moderne

### Spécifications à implémenter

- Le système retourne une liste de publications au format `application+json` (mime-type) sur l'URL racine (`/`), avec un code status `200`.
- La liste de publications est présentée par défaut de la plus récente à la plus ancienne.

Bonus :

- Le système permet de *paginer* la ressource *via* un argument d'URL `page` (ex: `?page=1`). Le nombre de publications par page est égal à 5 par défaut.
- Le système *gère les erreurs* (ressource introuvable, query parameter incorrect, erreur interne) via des réponses 400, 404 et 500.

### Partie 1 : *Vanilla* PHP

> Si on a le temps, sinon [utiliser directement Composer et l'autoloading PSR-4 (voir partie 2)](#partie-2--migration-vers-du-php-moderne-avec-lautoloading-psr-4-et-composer).

1. **Préparer** le projet avec la structure suivante :

~~~php
demo_autoloading/
├── index.php            
├── config.php      
├── db.php (simulera une petite base de données)             
└── src/
    ├── Model/
        └── User.php
        └── Post.php   
~~~

1. **Créer** les modèles suivants :

   1. `User.php` définit une classe `User`. Un `User` est défini par :
      1. un **identifiant unique** (`int`),
      2. un **prénom** et un **nom**.

        Un `User` **peut être l'auteur·ice d'une ou plusieurs publications** (de type `Post`).

   2. `Post.php` définit une classe `Post`. Une publication (*post*) est définie par :
      1. un **identifiant unique** (`int`),
      2. un **slug** (identifiant alphanumérique en lowercase path d'URL),
      3. un **titre**,
      4. un **body** (corps de l'article. On utilisera du *Lorem Ipsum*)
      5. un **statut** (draft, pending ou published)
      6. une **date de publication** (de type [`DateTimeImmutable`](https://www.php.net/manual/fr/class.datetimeimmutable.php)),
      7. l'**identifiant de son auteur·ice** (de type `User`).

Les identifiants des `User` et `Post` **commencent à 1** et doivent être **incrémentés de manière automatique**.

Les autres fichiers :

   1. Le fichier `index.php` est le **point d'entrée de l'application** (*core* et *controller*), produit la sortie,
   2. Le fichier `config.php` contient des éléments de configuration du projet :
      1. Définit une constante `ABS_PATH` égale à  `__DIR__ . '/'`. *Remarque : Cette constante vous sera utile pour importer vos scripts*;
      2. Définit une constante `POSTS_PER_PAGE` égale à `5`, indiquant **le nombre maximum de posts qui doivent être affichés** sur la page,
   3. Le fichier `db.php` simulera un accès à une source de données (base de données, service web, etc.). Il définit *deux* collections:
      1. `$users` : une collection de 2 users,
      2. `$posts` : une collection de 6 posts.

~~~php
/*fichier db.php*/

/* Liste des users en base */
$users = [
    new User("John", "Doe"),
    new User("Jane", "Doe"),
];

/* Liste des posts en base */
$posts = [
    new Post("post-a", "Article A", new DateTimeImmutable("2026-11-01"), 1, "Lorem A"),
    new Post("post-b", "Article B", new DateTimeImmutable("2026-11-02"), 2," Lorem B"),
    new Post("post-c", "Article C", new DateTimeImmutable("2026-11-03"), 1," Lorem C"),
    new Post("post-d", "Article D", new DateTimeImmutable("2026-11-04"), 2," Lorem D"),
    new Post("post-e", "Article E", new DateTimeImmutable("2026-11-05"), 1," Lorem E"),
    new Post("post-f", "Article F", new DateTimeImmutable("2026-11-06"), 2," Lorem F"),
];

~~~

Contenu attendu suite à la requête `GET /` :

~~~JSON
{
  "data": [
    {
      "id": 6,
      "title": "Article F",
      "slug": "post-f",
      "url": "/post-f",
      "date_publication": "2026-11-06T00:00:00+00:00",
      "author": 2,
      "body": " Lorem F"
    },
    ...
    {
      "id": 2,
      "title": "Article B",
      "slug": "post-b",
      "url": "/post-b",
      "date_publication": "2026-11-02T00:00:00+00:00",
      "author": 2,
      "body": " Lorem B"
    }
  ],
  "meta": {
    "page": 1,
    "per_page": 5,
    "total": 6,
    "total_pages": 2
  },
  "links": {
    "self": "?page=1",
    "prev": null,
    "next": "?page=2"
  }
}
~~~

Pour trier les posts, **trouver** la fonction primitive PHP la plus adaptée [parmi cette liste](https://www.php.net/manual/en/array.sorting.php).

> Permet de (re)découvrir les primitives de PHP pour le web et la manipulation de document JSON : http_response_code(), header(), $_SERVER, $_GET, http_build_query(), json_encode(), filter_input(), etc.

> **Conseil** : pour la date en français, utiliser un formateur international de dates [`IntlDateFormatter`](https://www.php.net/manual/fr/intldateformatter.create.php)

1. **Servir** le projet **avec le serveur intégré de PHP** sur l'URL `localhost:5001`;
2. **Tester** : `curl -w '%{http_code}\n' localhost:5001 | jq`, `curl -w '%{http_code}\n' localhost:5001?page=2 | jq`, `curl -w '%{http_code}\n' localhost:5001/wrong-url | jq` ou [avec votre navigateur favori](http://localhost:5001). Que remarquez-vous sur la gestion des dépendances entre scripts ? Est-ce *simple* ? Est-ce *fun* ?

> L'*autoloading* a pour but de **régler tous ces problèmes**, une bonne fois pour toutes, *pour toujours* !

> [Accéder à/Télécharger une proposition commentée](https://github.com/paul-schuhm/eni-service-symfony-services-web/tree/main/demos/composer-autoloading/cms_sans_autoloading)

### Partie 2 : migration vers du PHP *moderne* avec l'*autoloading* PSR-4 et Composer

1. **Refactoriser** le projet afin qu'il utilise **l'*autoloading* PSR-4 et le gestionnaire de dépendances Composer** :
   1. Initialiser le projet avec `composer init`;
   2. **Appliquer les modifications nécessaires** (retirer les `require`);
   3. Déplacer le fichier `congig.php` dans `src` pour qu'il soit chargé automatiquement;
   4. Commentaires :
      1. `index.php` joue le rôle de *client* du contenu `src`. Il invoquera l'*autoloader* (`require ./vendor/autoload.php`).
      2. Laisser `db.php` en dehors de la stratégie d'*autoloading*.

Voici la structure finale du projet :

~~~bash
├── composer.json
├── db.php
├── index.php (front controller, point d'entrée de l'application)
├── README.md
├── src
│   ├── config.php
│   └── Models
│       ├── Post.php
│       └── User.php
└── vendor
~~~

2. **Installer** [le composant var_dumper](https://symfony.com/doc/current/components/var_dumper.html)
3. L'**utiliser** dans `index.php` pour afficher la collection de posts.
4. **Créer** un fichier `.gitignore` correctement configuré pour versionner le projet.

### Partie 3 : Qualité et tests

> Si on a le temps

#### Appliquer les *coding standards* de Symfony

~~~bash
# Lister les standards installés
./bin/vendor/phpcs -i
./bin/vendor/phpcs --standard=PSR12 src
~~~

Puis, pour **corriger** les violations qui peuvent l'être de manière automatique :

~~~bash
./bin/vendor/phpcbf --standard=PSR12 src
~~~

1. **Corriger** les autres manuellement.
2. **Vérifier** jusqu'à ce que `phpcs` retourne un code égal à `0` (aucune erreur) : `echo $?`

#### Analyse statique avec phpStan

~~~bash
./vendor/bin/phpstan analyze -l8 src
echo $?
~~~

#### Générer la documentation

**Générer** la doc du dossier `src` :

~~~bash
docker run --rm -v "$(pwd):/data" phpdoc/phpdoc:3 -d src -t docs
~~~

#### Tests

**Créer** un test unitaire dans le fichier `tests/PostTest.php` :

~~~php
<?php

use PHPUnit\Framework\TestCase;
use Ps\App\Models\Post;

final class PostTest extends TestCase
{
    protected function setUp(): void
    {
        // Réinitialiser $last_id avant chaque test
        $reflection = new \ReflectionProperty(Post::class, 'last_id');
        $reflection->setAccessible(true);
        $reflection->setValue(null, 1);
    }

    public function testAutomaticIdIncrement(): void
    {
        $post1 = new Post(slug: 'first', title: 'First Post', date_publication: new \DateTimeImmutable(), author: 1);
        $post2 = new Post(slug: 'second', title: 'Second Post', date_publication: new \DateTimeImmutable(), author: 2);

        $this->assertSame(1, $post1->id);
        $this->assertSame(2, $post2->id);
    }
}
~~~

**Lancer** le test :

~~~bash
./vendor/bin/phpunit --testdox tests
echo $?
~~~

## Module 02 : CMS headless avec Symfony et Doctrine

### Spécifications à implémenter

- Le système retourne une liste de publications au format `application+json` (mime-type) sur l'URL racine (`/`), avec un code status `200`;
- La liste de publications est présentée par défaut de la plus récente à la plus ancienne;
- Le système permet de :
  - *paginer* la ressource *via* un argument d'URL `page` (ex: `?page=1`). Le nombre de publications par page est égal à 5 par défaut,
  - *filtrer* les posts par année;
- Le système *gère les erreurs* (ressource introuvable, *query parameter* incorrect, erreur interne) *via* des réponses 400, 404 et 500;
- Le système implémente une *partie* du processus éditorial : un article doit passer de l'état brouillon (*draft*), à révision (*pending*) à publié (*published*) avant d'être exposé comme une ressource.

> Dans un premier temps on laissera de côté les contraintes liées à l'authentification et aux permissions. Abordées au module 5 dédiée à la sécurité.

<!-- 

Commencer simple par le contrôleur de Post et /posts et query param

Créer controleur Post
Créer un service qui fournira les données (abstraction) sous forme tableau associatif, on remplacera par la bdd apres.
~~~
$posts = [
            ['slug' => 'post-a', 'title' => 'Article A', 'date_publication' => '2026-11-01', 'author' => 1, 'body' => 'Lorem A'],
            ['slug' => 'post-b', 'title' => 'Article B', 'date_publication' => '2026-11-02', 'author' => 2, 'body' => 'Lorem B'],
            ['slug' => 'post-c', 'title' => 'Article C', 'date_publication' => '2026-11-03', 'author' => 1, 'body' => 'Lorem C'],
            ['slug' => 'post-d', 'title' => 'Article D', 'date_publication' => '2026-11-04', 'author' => 2, 'body' => 'Lorem D'],
            ['slug' => 'post-e', 'title' => 'Article E', 'date_publication' => '2026-11-05', 'author' => 1, 'body' => 'Lorem E'],
            ['slug' => 'post-f', 'title' => 'Article F', 'date_publication' => '2026-11-06', 'author' => 2, 'body' => 'Lorem F'],
        ];
~~~

Check auto wiring (injectable)

php bin/console debug:autowiring post --all

Check route et contraintes :
php bin/console debug:route

curl https://127.0.0.1:8001/posts | jq


Ensuite faire le travail de design pour le processus éditorial (les ressources, URL, représentations). Pour l'instant on retourne du json avec data seulement et qq métadonnées one ne soucie par des réponses.


On laisse de côté authentification et autorisation on verra ca au module 5 (firewall, jwt)

 -->