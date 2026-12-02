# Problèmes à résoudre avec Symfony

- [Problèmes à résoudre avec Symfony](#problèmes-à-résoudre-avec-symfony)
  - [Problème 1 : exposer une ressource de nombres aléatoires avec Symfony](#problème-1--exposer-une-ressource-de-nombres-aléatoires-avec-symfony)
    - [Spécifications de la ressource](#spécifications-de-la-ressource)
    - [Créer un contrôleur](#créer-un-contrôleur)
    - [Valider et gérer les erreurs](#valider-et-gérer-les-erreurs)
    - [Refactoring en service](#refactoring-en-service)
    - [Réflexions](#réflexions)

## Problème 1 : exposer une ressource de nombres aléatoires avec Symfony

**Créer** une ressource HTTP `GET /random-numbers` qui retourne une liste de nombres aléatoires en JSON, paramétrée par la query string. 

> Mettre en pratique le routage, lecture et validation de la requête, séparation contrôleur/service, codes de statut HTTP.

### Spécifications de la ressource

`GET /random-numbers?min=1&max=100&type=int&count=5`

| Paramètre | Type   | Défaut | Contraintes         |
| --------- | ------ | ------ | ------------------- |
| `min`     | nombre | `0`    | `min <= max`        |
| `max`     | nombre | `100`  | `min <= max`        |
| `type`    | enum   | `int`  | `int` ou `float`    |
| `count`   | entier | `1`    | `1 <= count <= 100` |

Réponse `200` :

```json
{
  "type": "int",
  "min": 1,
  "max": 100,
  "numbers": [42, 7, 93, 18, 66]
}
```

Réponse `400` (paramètre invalide) :

```json
{
  "errors": {
    "min": "min must be less than or equal to max"
  }
}
```

### Créer un contrôleur

1. **Créer** `RandomNumberController` avec une action `all()` annotée `#[Route('/random-numbers', methods: ['GET'], stateless: true)]`.
2. **Lire** les paramètres avec `Request::query` (`$request->query->get(...)`) en appliquant les valeurs par défaut.
3. Retourner un `JsonResponse` avec les nombres générés (`random_int()` pour les entiers, `mt_rand() / mt_getrandmax()` mis à l'échelle pour les flottants).

Test :

```bash
curl -s "https://localhost:8001/random-numbers?min=1&max=10&count=3" -k | jq
```
### Valider et gérer les erreurs

1. **Retourner** `400` avec le détail des erreurs si :
   - un paramètre n'est pas numérique ;
   - `min > max` ;
   - `type` n'est ni `int` ni `float` ;
   - `count` est hors de `[1, 100]`.
2. Définir `type` comme un `enum RandomNumberType: string` (`Int = 'int'`, `Float = 'float'`) et l'obtenir via `RandomNumberType::tryFrom()`.

### Refactoring en service

1. **Extraire** la génération de nombre aléatoires placée pour le moment dans le Contrôleur dans un service `RandomNumberGenerator`, sans dépendance à `Request` ni à HTTP.
2. **Introduire** un DTO d'entrée `RandomNumberQuery` (propriétés `min`, `max`, `type`, `count`) et le lier avec `#[MapQueryString]` :

```php
public function all(#[MapQueryString] RandomNumberQuery $query = new RandomNumberQuery()): JsonResponse
```

3. **Exprimer** les contraintes avec `symfony/validator` (`#[Assert\Range]`, `#[Assert\Choice]`, contrainte de classe ou `#[Assert\Callback]` pour `min <= max`).
4. **Introduire** un DTO de sortie `RandomNumbersResponse` et le retourner via `$this->json()`.

### Réflexions

1. Pourquoi `GET` plutôt que `POST` pour cette ressource ? Cette ressource est-elle idempotente ? Cacheable ?
2. Quel en-tête `Cache-Control` faut-il renvoyer, et pourquoi ?
3. Où placer la validation : contrôleur, DTO ou service ? Quelles sont les conséquences sur la testabilité ?
4. Quelle différence entre `random_int()` et `mt_rand()` ? Dans quel cas l'un est-il obligatoire ?
