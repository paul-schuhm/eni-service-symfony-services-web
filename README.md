# Symfony, développer des services Back-End

- [Symfony, développer des services Back-End](#symfony-développer-des-services-back-end)
  - [Projet fil rouge](#projet-fil-rouge)
  - [Module 01 : PHP, POO, autoloading avec Composer/PSR-4](#module-01--php-poo-autoloading-avec-composerpsr-4)
  - [Bibliographie](#bibliographie)
    - [PHP/Symfony/Doctrine](#phpsymfonydoctrine)
      - [Sur le web](#sur-le-web)
      - [ORM et Doctrine (et critique des ORMs)](#orm-et-doctrine-et-critique-des-orms)
      - [Ouvrages recommandés](#ouvrages-recommandés)
    - [Services web/ROA/RESTful et design](#services-webroarestful-et-design)
      - [Sur le web](#sur-le-web-1)
      - [Conférences](#conférences)
      - [Ouvrages recommandés](#ouvrages-recommandés-1)

## Projet fil rouge

[Accéder au projet fil rouge (spécifications, guide)](projet-fil-rouge.md)

## Module 01 : PHP, POO, autoloading avec Composer/PSR-4

- [Accéder à des démos ciblées sur la POO en PHP](demos/poo/)
- [Parties 1, 2 et 3 : implémentation *vanilla* PHP sans et avec l'autoloading](demos/composer-autoloading/) et l'usage des outils de qualité de code

## Bibliographie

### PHP/Symfony/Doctrine

#### Sur le web

- [Symfony Docs](https://symfony.com/doc/current/index.html): *What else ?*
- [Blog de Fabien Potencier](https://fabien.potencier.org/);

#### ORM et Doctrine (et critique des ORMs)

- [Databases and the Doctrine ORM](https://symfony.com/doc/current/doctrine.html), on peut suivre cette page de la documentation officielle de Symfony, section après section, pour se familiariser avec l'usage de Doctrine dans une application Symfony. **Lecture recommandée**
- [Getting Started with Doctrine (tutoriel)](https://www.doctrine-project.org/projects/doctrine-orm/en/current/tutorials/getting-started.html), documentation officielle de Doctrine. Guide de démarrage pour bien comprendre l'utilisation de l'ORM. **Lecture recommandée**
- [Extra Lazy Associations](https://www.doctrine-project.org/projects/doctrine-orm/en/current/tutorials/extra-lazy-associations.html#extra-lazy-associations), optimiser les requêtes SQL lors de la récupération de données prises dans des associations;
- [Pagination](https://www.doctrine-project.org/projects/doctrine-orm/en/current/tutorials/pagination.html#pagination)
- [A Query fails, how can I debug it? (FAQ)](https://www.doctrine-project.org/projects/doctrine-orm/en/current/reference/faq.html#a-query-fails-how-can-i-debug-it)
- [Optimiser l'utilisation de Doctrine](https://zestedesavoir.com/tutoriels/1713/doctrine-2-a-lassaut-de-lorm-phare-de-php/exploiter-une-base-de-donnees-avec-doctrine-2/optimiser-lutilisation-de-doctrine/), un bon article
- [What ORMs have taught me: just learn SQL](https://wozniak.ca/blog/2014/08/03/1/index.html), de Geoff Wozniak
- [Your Database Skills Are Not 'Good to Have' And a hateful ode to Object-Relational Mappers](https://renegadeotter.com/2023/11/12/your-database-skills-are-not-good-to-have.html), de de Andrei Taranchenko

#### Ouvrages recommandés

- [*Modern PHP*](https://www.oreilly.com/library/view/modern-php/9781491905173/), de Josh Lockhart publié chez O'REILLY (2015)
- [En route pour Symfony (fr)](https://symfony.com/doc/8.1/the-fast-track/fr/index.html), livre de [Fabien Potencier](https://booknode.com/auteur/fabien-potencier/biographie) (créateur de Symfony), version française en ligne gratuite

### Services web/ROA/RESTful et design

#### Sur le web

- [Architectural Styles and the Design of Network-based Software Architectures](https://ics.uci.edu/~fielding/pubs/dissertation/top.htm), la thèse de Roy Fielding;
- [The Vision of Kay and Fielding: Growable Systems that Last for Decades](https://www.devx.com/enterprise-zone/the-vision-of-kay-and-fielding-growable-systems-that-last-for-decades/), le rapprochement entre la vision des systèmes de Fiedling, "père" des contraintes REST, et Alan Kay, "père" de la programmation orientée objet.

#### Conférences

- [La clean architecture : pourquoi ? Comment ? Pour qui ? - Nicolas DE BOOSE - AFUP Day 2020 Lille (fr)](https://www.youtube.com/watch?v=LTxJFQ6xmzM&list=PLS3XEhTy6-Ale8Et6pxRR2I3LYNt8-rX3&index=114), excellente présentation, comment faire évoluer le pattern MVC vers l'architecture hexagonale pour réduire les couplages entre les différents composants du système

#### Ouvrages recommandés
