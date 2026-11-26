# 🛒 Boutique PHP — architecture MVC

Mini-application web de gestion de produits (boutique de nains de jardin 🧙), en **PHP orienté objet** avec une architecture **MVC** et une base **MySQL**, le tout conteneurisé avec **Docker**.

Projet réalisé dans le cadre d'un TP de programmation web (Université de Rennes — ISTIC).

## ✨ Fonctionnalités
- Liste des produits
- Ajout, modification et suppression (CRUD complet)
- Accès à la base via **PDO** et requêtes préparées
- Redirections après chaque action

## 🏗️ Architecture
```
www/
├── config/database.php      # connexion PDO
├── modeles/Produits.php     # classe Produit : accès aux données (CRUD)
├── controleurs/             # Ajouter / Modifier / Supprimer / Liste
├── vues/                    # pages HTML/PHP
└── assets/style.css
boutique.sql                 # schéma et données de la base
docker-compose.yml           # PHP + Apache, MySQL, phpMyAdmin
```

## ▶️ Lancer le projet
```bash
docker compose up -d
```
Puis ouvrir http://localhost:8080 (phpMyAdmin : http://localhost:8081).

## 🛠️ Technologies
PHP 8 · PDO · MySQL · MVC · Docker · HTML / CSS
