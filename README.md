# Symfony, développer des services Back-End

- [Symfony, développer des services Back-End](#symfony-développer-des-services-back-end)
  - [Projet fil rouge](#projet-fil-rouge)
  - [Module 01 : PHP, POO, autoloading avec Composer/PSR-4](#module-01--php-poo-autoloading-avec-composerpsr-4)
  - [Clients HTTP](#clients-http)
  - [Bibliographie](#bibliographie)
    - [PHP/Symfony/Doctrine](#phpsymfonydoctrine)
      - [Faire de la veille](#faire-de-la-veille)
      - [Symfony](#symfony)
      - [ORM et Doctrine (et critique des ORMs)](#orm-et-doctrine-et-critique-des-orms)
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

## Clients HTTP

- [cURL](https://curl.se/), un outil en ligne de commande pour le transfert de données via des URL. Peut être utilisé comme un client HTTP. Attention, cURL sur Windows et cURL sur les systèmes UNIX (GNU/Linux et macOS) *ne sont pas implémentées pareil et ont des options différentes*. **Tous les exemples de cURL sur le dépôt et dans les supports de cours sont au format UNIX** (à adapter pour Windows si besoin), sinon [installer la WSL](https://learn.microsoft.com/fr-fr/windows/wsl/install) et utiliser `cURL` depuis votre instance GNU/Linux
- Sur Windows, [Invoke-RestMethod](https://learn.microsoft.com/en-us/powershell/module/microsoft.powershell.utility/invoke-restmethod?view=powershell-7.3), un client HTTP intégré à PowerShell. **Ouvrir une invite de commande PowerShell** pour l'utiliser
- [Extension VScode Thunder Client](https://www.thunderclient.com/), une extension pour effectuer des reqûetes HTTP et gérer des collections de requêtes depuis VS Code
- [Extension VSCode REST client](https://marketplace.visualstudio.com/items?itemName=humao.rest-client), une extension pour effectuer des reqûetes HTTP et gérer des collections de requêtes depuis VS Code, plus minimaliste mais efficace
- [Postman](https://www.postman.com/), l'artillerie lourde. Nécessite de créer un compte (bloated?)
- [Swagger UI](https://swagger.io/tools/swagger-ui/), servir de la documentation et de quoi tester son API directement sur son service web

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

[Symfony Docs](https://symfony.com/doc/current/index.html), *What else ?*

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

- [REST APIs must be hypertext-driven](https://roy.gbiv.com/untangled/2008/rest-apis-must-be-hypertext-driven), billet de blog de Roy T. Fiedling très intéressant sur le fait qu'une API RESTful *doit* être orientée *hypertexte* (ou de manière générale *hypermédias*)
- [Architectural Styles and the Design of Network-based Software Architectures](https://ics.uci.edu/~fielding/pubs/dissertation/top.htm), la thèse de Roy Fielding;
- [The Vision of Kay and Fielding: Growable Systems that Last for Decades](https://www.devx.com/enterprise-zone/the-vision-of-kay-and-fielding-growable-systems-that-last-for-decades/), le rapprochement entre la vision des systèmes de Fiedling, "père" des contraintes REST, et Alan Kay, "père" de la programmation orientée objet.
- [W3C: Architecture of the World Wide Web, Volume One](https://www.w3.org/TR/2004/REC-webarch-20041215/), écrit par le *W3C Technical Architecture Group*: Tim Berners-Lee (co-Chair, W3C), Tim Bray (Antarctica Systems), Dan Connolly (W3C) et *al.*. Une *bible* sur l'architecture du web
- [Welcome to the REST CookBook](https://restcookbook.com/), portail sur différents aspects de REST, *How to do stuff RESTful*
- [Fielding, Roy Thomas. Architectural Styles and the Design of Network-based Software Architectures. Doctoral dissertation, University of California, Irvine, 2000.](https://ics.uci.edu/~fielding/pubs/dissertation/fielding_dissertation.pdf), la thèse de Roy qui a "coin" le terme *REST*. La thèse de Roy Fielding sur l'architecture logicielle distribuée et comment construire et faire évoluer des grands systèmes complexes. [Voir la traduction Chapitre 5 sur REST en français](http://opikanoba.org/tr/fielding/rest/) par exemple
- [Zalando RESTful API and Event Guidelines](https://opensource.zalando.com/restful-api-guidelines/#), guide sur ce que votre API doit, devrait ou pourrait faire (must, should, may). Pour vous aider à placer le marqueur sans renoncer à construire un système hypermédia 
- [RFC 9110: HTTP Semantics](https://www.rfc-editor.org/rfc/rfc9110.html), la RFC sur **la sémantique du protocole HTTP** (sémantique des verbes, headers, concepts). La source

#### Ouvrages recommandés

<img src="./assets/RESTful Web Services.jpeg" height=200><img src="./assets/restful-wep-api.png" height=200><img src="./assets/recipes.png" height=200>

- [RESTful Web Services](https://learning.oreilly.com/library/view/restful-web-services/9780596529260/), de Leonard Richardson, Sam Ruby, O'Reilly, 2007 **S'il y a un livre à lire/étudier/feuilleter/avoir c'est celui-ci, must have**. Il commence à dater mais reste très profond et intéressant. Ce livre est passé sous licence Creative Commons dans le cadre du projet [O'Reilly Open Books](https://www.oreilly.com/openbook/). [Accéder à la version en ligne/PDF gratuite](http://restfulwebapis.org/rws.html) **LP++**
- [RESTful Web APIs](https://learning.oreilly.com/library/view/restful-web-apis/9781449359713/), de Leonard Richardson, Mike Amundsen, Sam Ruby, O'Reilly, 2013. Une version actualisée, rafraîchie de *RESTful Web Services*; **LP++**
- [REST API Design Rulebook](https://learning.oreilly.com/library/view/rest-api-design/9781449317904/), de Mark Masse, O'Reilly, 2011. **LI+** 
- [RESTful Web API Patterns and Practices Cookbook](https://www.oreilly.com/library/view/restful-web-api/9781098106737/), de Mike Amundsen, O'Reilly, 2022. Introduction un peu plus obscure, synthétique (mais intéressante !) que les livres de Richardson et al., se concentre sur les problèmes/solutions (comme son titre l'indique). *Très précieux pour mettre en application* ce que l'on a appris de Richardson, sur des cas concrets, complexes et réels. **LP+**;
- [RESTful Web Clients](https://www.oreilly.com/library/view/restful-web-clients/9781491921890/), de Mike Amundsen, O'Reilly, 2017. **LE++**
- [Bien architecturer une application REST](https://www.eyrolles.com/Informatique/Livre/bien-architecturer-une-application-rest-9782212850154/), par Olivier Gutknecht, avec la contribution de Jean Zundel, Eyrolles, 2009


### Conférences

- [Performance Optimization - Fabien Potencier - PHP Tour 2016](https://www.youtube.com/watch?v=VuwyY_akLMA&list=PLS3XEhTy6-Ale8Et6pxRR2I3LYNt8-rX3&index=53)
- [La clean architecture : pourquoi ? Comment ? Pour qui ? - Nicolas DE BOOSE - AFUP Day 2020 Lille (fr)](https://www.youtube.com/watch?v=LTxJFQ6xmzM&list=PLS3XEhTy6-Ale8Et6pxRR2I3LYNt8-rX3&index=114), excellente présentation, comment faire évoluer le pattern MVC vers l'architecture hexagonale pour réduire les couplages entre les différents composants du système
- [Alan Kay - The computer revolution hasnt happened yet (1997)](https://www.youtube.com/watch?v=oKg1hTOQXoY), conférence d'Alan Kay lors de l'[OOPLSA](https://fr.wikipedia.org/wiki/OOPSLA) 1997 à Atlanta. Sur le design de systèmes complexes qui durent dans le temps et l'ambition initiale de la programmation "orientée objet" (ou processus). Remarquez la ressemblance entre les *objets* de Kay et le réseau de services *RESTful* de Fielding.