# Calorify – suivi nutritionnel en PHP (MVC) et MySQL

Projet de 1re année à l'**ESIEA** (S2, novembre 2024 – janvier 2025), réalisé en équipe de 4.
**Lauréat du concours de projets de l'école.**

Calorify permet de chercher un aliment (par nom ou par code-barres), de l'ajouter à son journal du jour, puis de suivre ses calories et ses macronutriments.

> **Mon rôle :** base de données (schéma SQL, import des données OpenFoodFacts) et pages PHP. Je me suis aidé d'outils d'IA pour une partie du code, que j'ai intégré, testé et corrigé.

## Fonctionnalités

- Inscription et connexion (mots de passe hachés avec `password_hash` / `password_verify`)
- Recherche d'aliments par nom ou par code-barres (scanner)
- Données nutritionnelles issues d'**OpenFoodFacts** (énergie, lipides, glucides, protéines, Nutri-Score)
- Journal alimentaire par jour et par repas, historique, objectif calorique, calcul de l'IMC

## Architecture MVC

```
index.php                 routeur (paramètre ?action=...)
controllers/              logique : AuthController, ProductController, UserController
models/                   accès aux données : ProductModel, UserModel (PDO)
views/                    pages : login, register, searchForm, searchResults, Journal, history, imc...
database/schema.sql       schéma de la base (users, openfood, meals, journal...)
```

```mermaid
flowchart LR
    N[Navigateur] -->|?action=| R[index.php]
    R --> C[Contrôleurs]
    C --> M[Modèles PDO]
    M --> DB[(MySQL)]
    C --> V[Vues PHP]
    V --> N
```

## Sécurité

- **Requêtes préparées PDO** partout : protection contre l'injection SQL
- Mots de passe **hachés** (bcrypt via `password_hash`)
- Pages protégées par vérification de session

Points à améliorer : déplacer les identifiants de connexion dans des variables d'environnement, échapper systématiquement l'affichage avec `htmlspecialchars`, ajouter un jeton CSRF sur les formulaires.

## Installation (XAMPP)

1. Copier le dossier dans `htdocs/calorify`
2. Dans phpMyAdmin, importer `database/schema.sql`
3. Ouvrir `http://localhost/calorify/index.php`

## Intégration continue

GitHub Actions vérifie la syntaxe de tous les fichiers PHP (`php -l`) à chaque push.

## Équipe

Projet réalisé à 4 dans le cadre du semestre 2 de l'ESIEA.
