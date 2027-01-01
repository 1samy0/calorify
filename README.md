# Calorify

**Le projet en une phrase :** un site pour chercher un aliment, l'ajouter à sa journée et suivre ses calories.

Projet d'école (ESIEA, novembre 2024 à janvier 2025), réalisé à 4. **Lauréat du concours de l'école.**
**Mon rôle :** la base de données et des pages PHP.

## Ce qu'on peut faire

- Créer un compte et se connecter
- Chercher un aliment par son nom ou son code-barres
- L'ajouter à un repas et voir ses calories
- Revoir les jours précédents et calculer son IMC

## Lancer le projet

Il faut seulement [Docker](https://www.docker.com/products/docker-desktop/).

```bash
git clone https://github.com/samy-bekhti/calorify.git
cd calorify
docker compose up -d --build
```

Ouvrir ensuite **<http://localhost:8091>** et créer un compte.

Pour tout arrêter : `docker compose down`

## Comment c'est rangé

Le code suit le modèle **MVC** : chaque dossier a un seul travail.

| Dossier | Son travail | Comme au restaurant |
|---|---|---|
| `views/` | Afficher les pages | La salle |
| `controllers/` | Recevoir la demande et décider quoi faire | Le serveur |
| `models/` | Lire et écrire dans la base de données | La cuisine |
| `database/` | Les tables et les aliments | Le frigo |

```mermaid
flowchart LR
    U[Utilisateur] --> C[Contrôleur] --> M[Modèle] --> B[(MySQL)]
    C --> V[Vue] --> U
```

## La pipeline

Une pipeline, c'est une suite de contrôles automatiques. À chaque modification du code, GitHub lance ces 5 étapes dans l'ordre.
**Si une étape échoue, tout s'arrête.**

```mermaid
flowchart LR
    L[1. Lint] --> T[2. Tests] --> Q[3. Qualité] --> P[4. Paquet] --> D[5. Déploiement]
```

| Étape | La question posée | L'outil |
|---|---|---|
| **1. Lint** | Y a-t-il une faute dans le code PHP ? | `php -l` |
| **2. Tests** | Les calculs (IMC, conversions) sont-ils justes ? | PHP |
| **3. Qualité** | Y a-t-il des bugs ou des failles ? | SonarQube |
| **4. Paquet** | On met le site dans une image Docker et on la publie | GitHub Registry |
| **5. Déploiement de test** | On lance le site, on crée un compte, on cherche une pomme : est-ce que ça marche ? | Docker Compose |

Tout est dans un seul fichier : [`.github/workflows/ci.yml`](.github/workflows/ci.yml).

Le paquet publié : `ghcr.io/samy-bekhti/calorify`

## La sécurité

- **Mots de passe hachés** : même en lisant la base de données, on ne peut pas les retrouver directement.
- **Requêtes préparées** : elles empêchent l'injection SQL, c'est-à-dire glisser une commande dans un champ de recherche.
- **Pages protégées** : il faut être connecté pour voir son journal.

À améliorer : ajouter un jeton contre les faux formulaires (CSRF).

Une partie du code a été écrite avec l'aide d'outils d'IA, puis intégrée, testée et corrigée.
