# Symfony, développer des services Back-End

- [Symfony, développer des services Back-End](#symfony-développer-des-services-back-end)
  - [Projet fil rouge](#projet-fil-rouge)
  - [Module 01 : PHP, POO, autoloading avec Composer/PSR-4](#module-01--php-poo-autoloading-avec-composerpsr-4)
  - [Démos](#démos)
  - [Kit d'outils pour assurer du développement de qualité](#kit-doutils-pour-assurer-du-développement-de-qualité)
    - [Formateur (coding standards)](#formateur-coding-standards)
    - [Analyse statique (linter)](#analyse-statique-linter)
    - [Tests](#tests)
    - [Clients HTTP](#clients-http)
    - [Documentation](#documentation)
  - [Bibliographie](#bibliographie)
    - [PHP/Symfony/Doctrine](#phpsymfonydoctrine)
      - [Faire de la veille](#faire-de-la-veille)
      - [Symfony](#symfony)
      - [ORM et Doctrine](#orm-et-doctrine)
      - [Critiques (utiles) des ORMs](#critiques-utiles-des-orms)
      - [Ouvrages recommandés](#ouvrages-recommandés)
    - [Services web/ROA/RESTful et design](#services-webroarestful-et-design)
      - [Sur le web](#sur-le-web)
      - [Ouvrages recommandés](#ouvrages-recommandés-1)
    - [Conférences](#conférences)

## Projet fil rouge

[Accéder au projet fil rouge (spécifications, guide)](projet-fil-rouge.md)

## Module 01 : PHP, POO, autoloading avec Composer/PSR-4

- [Accéder à une fiche d'exercices de POO PHP](./exercices-poo.md) pour pratiquer.
- [Accéder à des démos ciblées sur la POO en PHP](demos/poo/)
- [Parties 1, 2 et 3 : implémentation *vanilla* PHP sans et avec l'autoloading](demos/composer-autoloading/) et l'usage des outils de qualité de code

## Démos

[Accéder à une démo d'un service web Symfony](https://github.com/paul-schuhm/eni-service-symfony-services-web/tree/main/demos/symfony-service-db-crud-securite) implémentant les points abordés aux [module 4](https://ftp.pschuhmacher.com/symfony-rest/module04-api-symfony.html) et [module 5](https://ftp.pschuhmacher.com/symfony-rest/module05-securite.html).

## Kit d'outils pour assurer du développement de qualité

### Formateur (coding standards)

- [PHP_CodeSniffer](https://github.com/PHPCSStandards/PHP_CodeSniffer/), l'outil puissant pour appliquer des standards de manière semi-automatisé à son code source. Composé de deux programmes: `phpcs` pour détecter les erreurs dans votre code et `phpcbs` pour corriger automatiquement celles qui peuvent l'être
- [PHP Coding Standards Fixer (PHP CS)](https://cs.symfony.com/), un outil de qualité de code qui analyse et corrige automatiquement les sources au regard des standards définis par les règles des PSR et de Symfony. Développé par Fabien Potencier et Dariusz Rumiński (Symfony)

### Analyse statique (linter)

- [phpStan](https://phpstan.org/), l'analyseur statique (*at compile time*) du code PHP par excellence. *Find bugs without writing tests*

### Tests

- [phpUnit](https://phpspec.net/en/stable/), le framework de test de référence en PHP
- [Testing the API](https://api-platform.com/docs/v2.5/distribution/testing/), par API Platform. Tout ce qu'il vous faut pour tester votre API (test réponses http, tests unitaires, etc.)

### Clients HTTP

- [cURL](https://curl.se/), le meilleur outil en ligne de commande pour le transfert de données via des URL
- Sur Windows, [Invoke-RestMethod](https://learn.microsoft.com/en-us/powershell/module/microsoft.powershell.utility/invoke-restmethod?view=powershell-7.3), un client HTTP intégré nativement à PowerShell
- [Extension VSCode REST client](https://marketplace.visualstudio.com/items?itemName=humao.rest-client), une extension pour effectuer des reqûetes HTTP et gérer des collections de requêtes depuis VS Code, plus minimaliste mais efficace

### Documentation

- [Swagger UI (openAPI)](https://swagger.io/tools/swagger-ui/), servir de la documentation standardisée d'API interactive (exposée sur une URL) 
- [PHP Documentor](https://docs.phpdoc.org/), produire de la documentation directement à partir des sources (via les symboles et les *docblocks*)

## Bibliographie

### PHP/Symfony/Doctrine

#### Faire de la veille

- [Dépôt dédié à la veille sur PHP](https://github.com/paul-schuhm/veille-php), canaux à suivre, cycles de conférences, etc.
- [PHP.Watch](https://php.watch/), PHP News, Articles, Upcoming Changes, and more
- [Blog des Tilleuls.coop](https://les-tilleuls.coop/blog)
- [Blog de Fabien Potencier](https://fabien.potencier.org/);
- [Blog de Symfony (flux RSS)](https://feeds.feedburner.com/symfony/blog)
- [PHPWeekly](https://www.phpweekly.com/), newsletter hebdomadaire sur l'écosystème PHP (engine, frameworks dont Symfony, articles, conférences)

#### Symfony

- [Symfony Docs](https://symfony.com/doc/current/index.html), *What else ?*
- [5 Ways to Optimize Symfony Application Performance](https://dev.to/inspector/5-ways-to-optimize-symfony-application-performance-5ap8)
- [Fixing Our OPcache Config Sped Up Our PHP Application By 3x](https://engineering.oneutilitybill.co/fixing-our-opcache-config-sped-up-our-php-application-by-3x-871c6fe49be1)

#### ORM et Doctrine 

- [Databases and the Doctrine ORM](https://symfony.com/doc/current/doctrine.html), on peut suivre cette page de la documentation officielle de Symfony, section après section, pour se familiariser avec l'usage de Doctrine dans une application Symfony. **Lecture recommandée**
- [Getting Started with Doctrine (tutoriel)](https://www.doctrine-project.org/projects/doctrine-orm/en/current/tutorials/getting-started.html), documentation officielle de Doctrine. Guide de démarrage pour bien comprendre l'utilisation de l'ORM. **Lecture recommandée**
- [Pagination](https://www.doctrine-project.org/projects/doctrine-orm/en/current/tutorials/pagination.html#pagination)
- [A Query fails, how can I debug it? (FAQ)](https://www.doctrine-project.org/projects/doctrine-orm/en/current/reference/faq.html#a-query-fails-how-can-i-debug-it)
- [Optimiser l'utilisation de Doctrine](https://zestedesavoir.com/tutoriels/1713/doctrine-2-a-lassaut-de-lorm-phare-de-php/exploiter-une-base-de-donnees-avec-doctrine-2/optimiser-lutilisation-de-doctrine/), un bon article

#### Critiques (utiles) des ORMs

- [What ORMs have taught me: just learn SQL](https://wozniak.ca/blog/2014/08/03/1/index.html), de Geoff Wozniak
- [Your Database Skills Are Not 'Good to Have' And a hateful ode to Object-Relational Mappers](https://renegadeotter.com/2023/11/12/your-database-skills-are-not-good-to-have.html), de de Andrei Taranchenko

#### Ouvrages recommandés

- [*Modern PHP*](https://www.oreilly.com/library/view/modern-php/9781491905173/), de Josh Lockhart publié chez O'REILLY (2015)
- [En route pour Symfony (fr)](https://symfony.com/doc/8.1/the-fast-track/fr/index.html), livre de [Fabien Potencier](https://booknode.com/auteur/fabien-potencier/biographie) (créateur de Symfony), version française, toujours à jour, version en ligne gratuite

### Services web/ROA/RESTful et design

#### Sur le web

- [REST APIs must be hypertext-driven](https://roy.gbiv.com/untangled/2008/rest-apis-must-be-hypertext-driven), billet de blog de Roy T. Fiedling très intéressant sur le fait qu'une API RESTful *doit* être orientée *hypertexte* (ou de manière générale *hypermédias*)
- [Welcome to the REST CookBook](https://restcookbook.com/), portail sur différents aspects de REST, *How to do stuff RESTful*
- [Zalando RESTful API and Event Guidelines](https://opensource.zalando.com/restful-api-guidelines/#), guide sur ce que votre API doit, devrait ou pourrait faire (must, should, may). Pour vous aider à placer le marqueur sans renoncer à construire un système hypermédia
- [RFC 9110: HTTP Semantics](https://www.rfc-editor.org/rfc/rfc9110.html), la RFC sur **la sémantique du protocole HTTP** (sémantique des verbes, headers, concepts). La source

#### Ouvrages recommandés

<img src="./assets/RESTful Web Services.jpeg" height=200><img src="./assets/restful-wep-api.png" height=200><img src="./assets/recipes.png" height=200>

- [RESTful Web Services](https://learning.oreilly.com/library/view/restful-web-services/9780596529260/), de Leonard Richardson, Sam Ruby, O'Reilly, 2007 **S'il y a un livre à lire/étudier/feuilleter/avoir c'est celui-ci, must have**. Il commence à dater mais reste très profond et intéressant. Ce livre est passé sous licence Creative Commons dans le cadre du projet [O'Reilly Open Books](https://www.oreilly.com/openbook/). [Accéder à la version en ligne/PDF gratuite](http://restfulwebapis.org/rws.html) **LP++**
- [RESTful Web APIs](https://learning.oreilly.com/library/view/restful-web-apis/9781449359713/), de Leonard Richardson, Mike Amundsen, Sam Ruby, O'Reilly, 2013. Une version actualisée, rafraîchie de *RESTful Web Services*; **LP++**
- [RESTful Web API Patterns and Practices Cookbook](https://www.oreilly.com/library/view/restful-web-api/9781098106737/), de Mike Amundsen, O'Reilly, 2022. Introduction un peu plus obscure, synthétique (mais intéressante !) que les livres de Richardson et al., se concentre sur les problèmes/solutions (comme son titre l'indique). *Très précieux pour mettre en application* ce que l'on a appris de Richardson, sur des cas concrets, complexes et réels. **LP+**;
- [RESTful Web Clients](https://www.oreilly.com/library/view/restful-web-clients/9781491921890/), de Mike Amundsen, O'Reilly, 2017. **LE++**

### Conférences

- [Performance Optimization - Fabien Potencier - PHP Tour 2016](https://www.youtube.com/watch?v=VuwyY_akLMA&list=PLS3XEhTy6-Ale8Et6pxRR2I3LYNt8-rX3&index=53)
- [La clean architecture : pourquoi ? Comment ? Pour qui ? - Nicolas DE BOOSE - AFUP Day 2020 Lille (fr)](https://www.youtube.com/watch?v=LTxJFQ6xmzM&list=PLS3XEhTy6-Ale8Et6pxRR2I3LYNt8-rX3&index=114), excellente présentation, comment faire évoluer le pattern MVC vers l'architecture hexagonale pour réduire les couplages entre les différents composants du système
- [Alan Kay - The computer revolution hasnt happened yet (1997)](https://www.youtube.com/watch?v=oKg1hTOQXoY), conférence d'Alan Kay lors de l'[OOPLSA](https://fr.wikipedia.org/wiki/OOPSLA) 1997 à Atlanta. Sur le design de systèmes complexes qui durent dans le temps et l'ambition initiale de la programmation "orientée objet" (ou processus). Remarquez la ressemblance entre les *objets* de Kay et le réseau de services *RESTful* de Fielding.
