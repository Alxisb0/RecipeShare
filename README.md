# RecipeShare

Plateforme web de partage et de découverte de recettes de cuisine, réalisée avec **Laravel 13** dans le cadre du projet Laravel.

**Projet réalisé par Alexis Bollengier et Syntyche Djuissi.**

Les membres publient leurs recettes (ingrédients, étapes, catégorie, allergènes, photo) et découvrent celles des autres. Ils peuvent aussi les liker, les enregistrer en favori et les commenter.

---

## Fonctionnalités

**Visiteurs**
- Consulter la liste des recettes (12 par page) et le détail d'une recette
- Rechercher une recette par son nom
- Filtrer par catégorie, par ingrédient et « sans un allergène »
- Créer un compte et se connecter

**Membres connectés**
- Publier une recette, et modifier ou supprimer **ses propres** recettes
- Ingrédients proposés pendant la saisie ; un nouvel ingrédient est ajouté automatiquement à la liste commune
- Indiquer les allergènes présents et ajouter une photo
- Liker une recette, l'ajouter à ses favoris (page « Mes favoris ») et la commenter
- Modifier son profil : nom, bio et photo

**Administrateurs**
- Créer et supprimer des catégories
- Rechercher et supprimer des recettes, des commentaires et des comptes

---

## Technologies

| Rôle | Outil |
|---|---|
| Backend | Laravel 13 (PHP 8.3 ou plus) |
| Base de données | MySQL, tables créées par des migrations |
| Frontend | Vues Blade et Tailwind CSS |
| Authentification | Faite à la main avec `Auth::attempt()` (sans starter kit) |
| Droits | Gates Laravel |
| Données de démo | Seeders et factory `User` |
| Outils | Composer, npm, Vite, Artisan, Git et GitHub |

---

## Installation

**Prérequis :** PHP 8.3 ou plus, Composer, Node.js et MySQL (par exemple avec XAMPP).

1. Cloner le projet et installer les dépendances :
   ```bash
   git clone https://github.com/Alxisb0/RecipeShare
   cd RecipeShare
   composer install
   npm install
   ```

2. Créer le fichier de configuration :
   ```bash
   copy .env.example .env        # Windows (cp sous macOS / Linux)
   php artisan key:generate
   ```
   Par défaut, `.env` utilise MySQL sur `127.0.0.1:3306`, avec la base `recipeshare`, l'utilisateur `root` et un mot de passe vide.

3. Démarrer MySQL, puis créer les tables et les données de démo :
   ```bash
   php artisan migrate:fresh --seed
   ```
   Si Laravel propose de créer la base `recipeshare`, répondre **yes**.

4. Lancer le site :
   ```bash
   composer run dev
   ```
   Le site est accessible sur **http://localhost:8000**.

> ⚠️ `migrate:fresh` efface toute la base avant de la recréer.

---

## Comptes de démonstration

Tous les comptes ont le mot de passe **`password`**.

| Compte | Email |
|---|---|
| Administrateur | `admin@recipeshare.fr` |
| Membre de test | `test@example.com` |
| Membres | `camille@`, `lucas@`, `emma@`, `hugo@`, `lea@`, `nathan@`, `chloe@`, `thomas@`, `ines@`, `julien@` + `recipeshare.fr` |

La démo contient 32 recettes dans 6 catégories, avec leurs ingrédients et leurs allergènes, ainsi que des commentaires, des likes et des favoris.

---

## Organisation du code (MVC)

```
routes/web.php              → les URL et le contrôleur appelé pour chacune
app/Http/Controllers/       → la logique (Recipe, Comment, User, Session, Like, Favorite, Admin, Category)
app/Models/                 → les modèles Eloquent et leurs relations
app/Providers/AppServiceProvider.php → les Gates (droits)
database/migrations/        → la structure des tables
database/seeders/           → les données de départ et de démo
resources/views/            → les pages Blade (layout commun dans components/layout.blade.php)
public/photos/              → les photos envoyées par les membres
```

**Les tables :**
- `users`
- `categories`
- `recipes`
- `ingredients` (liste commune) et `recipe_ingredients` (ingrédients d'une recette, avec leur quantité)
- `allergens` et `allergen_recipe`
- `comments`, `likes` et `favorites`

---

## Sécurité

- Mots de passe hachés avec `Hash::make`
- Jeton `@csrf` sur tous les formulaires
- Validation de toutes les données envoyées, avec des limites de longueur
- Droits contrôlés par les Gates :
  - un membre ne modifie que ses propres recettes et son profil ;
  - l'auteur ou un admin peut supprimer une recette ou un commentaire ;
  - seuls les admins accèdent à l'espace d'administration.
- Photos : seules les images `jpg`, `jpeg`, `png`, `gif` et `webp` de 2 Mo maximum sont acceptées
- Confirmation demandée avant chaque suppression
