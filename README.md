# Bibliothèque en Ligne — Projet Développement Web (HTML/CSS/JS/PHP/MySQL)

## 1. Installation sous XAMPP

1. Copiez le dossier complet `bibliotheque/` dans `C:\xampp\htdocs\` (Windows) ou `/Applications/XAMPP/htdocs/` (Mac).
2. Démarrez **Apache** et **MySQL** depuis le panneau de contrôle XAMPP.
3. Ouvrez `http://localhost/phpmyadmin/` dans votre navigateur.
4. Cliquez sur l'onglet **Importer**, choisissez le fichier `sql/bibliotheque.sql`, puis cliquez sur **Exécuter**.
   → Cela crée automatiquement la base `bibliotheque_municipale`, les 3 tables et un jeu de données de démonstration.
5. Ouvrez `http://localhost/bibliotheque/index.php` dans votre navigateur. Le site est prêt.

## 2. Configuration de la connexion

Le fichier `config/db.php` utilise les identifiants MySQL par défaut de XAMPP :
- utilisateur : `root`
- mot de passe : *(vide)*

Si votre configuration MySQL est différente, modifiez simplement les variables `$user` et `$pass` dans ce fichier.

## 3. Structure du projet

```
bibliotheque/
├── config/
│   └── db.php                 → connexion PDO à MySQL
├── includes/
│   ├── bootstrap.php          → session + connexion + fonctions (inclus partout)
│   ├── functions.php          → toutes les fonctions métier (CRUD, requêtes préparées)
│   ├── header.php             → en-tête HTML + navigation
│   └── footer.php             → pied de page HTML
├── actions/                   → scripts de traitement des formulaires (POST) + redirections
│   ├── livre_add.php / livre_update.php / livre_delete.php
│   ├── lecteur_add.php / lecteur_delete.php
│   └── wishlist_add.php / wishlist_remove.php
├── css/style.css              → styles responsive du site
├── js/app.js                  → confirmation avant suppression
├── sql/bibliotheque.sql       → script de création de la base + données de test
├── index.php                  → page d'accueil + recherche
├── results.php                → résultats de recherche
├── details.php                → détails d'un livre + emprunt
├── wishlist.php                → liste de lecture (emprunts actifs) + retour
├── admin_livres.php           → CRUD des livres
└── admin_lecteurs.php         → gestion des lecteurs
```

## 4. Fonctionnalités couvertes

- Recherche de livres par titre et/ou auteur (`LIKE`)
- Fiche détaillée d'un livre + emprunt vers un lecteur (table `liste_lecture`)
- Liste de lecture avec retour de livre (suppression + réincrémentation du stock)
- CRUD complet sur les livres (ajout, modification, suppression)
- Gestion des lecteurs (inscription, suppression)
- Contraintes d'intégrité gérées côté SQL **et** côté PHP :
  - Clé primaire composite `(id_livre, id_lecteur)` → empêche le double emprunt
  - `ON DELETE CASCADE` → la suppression d'un livre/lecteur nettoie ses emprunts
  - Stock jamais négatif (vérifié avant chaque emprunt, transaction PDO)
  - E-mail de lecteur unique (contrainte `UNIQUE` + message d'erreur clair)
- Requêtes 100% préparées (PDO) → protection contre les injections SQL
- Design responsive (CSS Grid / Flexbox, media queries)

## 5. Notes de sécurité

- Toutes les sorties HTML passent par `htmlspecialchars()` (fonction `e()`) pour éviter le XSS.
- Toutes les requêtes SQL utilisent des requêtes préparées avec paramètres nommés.
- Les actions de suppression sont en méthode POST avec confirmation JavaScript côté client.
