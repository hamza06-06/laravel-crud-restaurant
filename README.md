# Restaurant CRUD – Laravel

## Présentation du projet
Ce projet est une application web développée avec le framework Laravel.
Il a pour objectif de mettre en pratique les notions vues en cours,
notamment le principe du CRUD (Create, Read, Update, Delete).

Le thème choisi est la gestion d’un restaurant.

## Fonctionnalités principales (CRUD)
- Création, modification, suppression et affichage des catégories
- Création, modification, suppression et affichage des produits
- Association des produits à une catégorie
- Validation des formulaires
- Upload d’images pour les produits

## Fonctionnalités supplémentaires
- Interface utilisateur (menu client)
- Panier
- Gestion des commandes
- Dashboard administrateur

Ces fonctionnalités ont été ajoutées dans une démarche d’amélioration personnelle.

## Technologies utilisées
- Laravel
- PHP
- MySQL
- Blade
- Tailwind CSS

## Installation du projet
```bash
git clone https://github.com/hamza06-06/laravel-crud-restaurant.git
cd laravel-crud-restaurant
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
