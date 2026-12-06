# Projet démo

Projet de CMS headless, utilisé comme support pour les modules 4 et 5.

- [Projet démo](#projet-démo)
  - [Installation](#installation)
  - [Tests (avec cURL et jq)](#tests-avec-curl-et-jq)
  - [Spécifications et implémentation](#spécifications-et-implémentation)
  - [Ressources utiles](#ressources-utiles)

## Installation

~~~bash
composer install
php bin/console doctrine:migrations:migrate
docker compose up -d
symfony server:start --port=8000 -d

# Check
symfony server:ls
docker compose ps
php bin/console debug:router
~~~

## Tests (avec cURL et jq)

~~~
# Créer un compte
curl -X POST https://localhost:8000/register \
  -H 'Content-Type: application/json' \
  -d '{"email":"jane@example.com","password":"motdepasse123"}'

# Se connecter
curl -X POST https://localhost:8000/login \
  -H 'Content-Type: application/json' \
  -d '{"username":"jane@example.com","password":"motdepasse123"}'
  
# Accéder aux ressources
curl -w "%{http_code}" https://localhost:8000/posts | jq

# Publier un article
curl -i -X POST https://localhost:8000/posts \
  -H "Content-Type: application/json" \
  -d '{"title":"Mon titre","content":"Mon contenu","publishedAt":"2030-01-01T10:00:00+00:00"}'

# Test de la mise à jour
curl -i -X PUT https://localhost:8000/posts/7 \
  -w "%{http_code}" \
  -H "Content-Type: application/json" \
  -d '{"title":"Titre modifié","content":"Contenu modifié","publishedAt":"2030-01-01T10:00:00+00:00"}'

# Suppression
curl -w "%{http_code}" -X DELETE https://localhost:8000/posts/1

# Requête avec token
curl -i -X POST https://localhost:8000/posts \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"title":"Mon titre","content":"Mon contenu","publishedAt":"2030-01-01T10:00:00+00:00"}'
~~~

> Jouer avec le pare-feu et les permissions pour protéger les différentes ressources et opérations

## Spécifications et implémentation

Implémentation à poursuivre...

[Se servir du projet TP fil rouge comme source d'inspirations pour les spécifications](https://github.com/paul-schuhm/eni-service-symfony-services-web/blob/main/projet-fil-rouge.md) et pratique ce qui a été vu en formation.

Tester ensuite de refactorer une partie [avec API Platform](https://api-platform.com/) et de poursuivre le travail sur les hypermédias.

## Ressources utiles

- [Accéder à ces supports (format HTML et PDF)](https://ftp.pschuhmacher.com/symfony-rest/), mis à jour/adaptés au besoin au cours de la formation
- [Accéder au dépôt associé à la formation (sources, démos et bibliographie)](https://github.com/paul-schuhm/eni-service-symfony-services-web)
