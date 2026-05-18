# E-Learning UPF — Projet de fin de module TW2 (GINFO3)

Plateforme e-learning complète développée avec **Laravel 12**, **MySQL/MariaDB** et **Tailwind CSS**.
Les formateurs publient des cours (chapitres + PDF), les apprenants s'inscrivent, suivent leur progression, passent des quiz et obtiennent un certificat.

> Projet réalisé dans le cadre du module **Technologie Web 2** — Pr. Marwane KZADRI — UPF 2025-2026.

---

## Aperçu en chiffres (après seed)

- **22 cours** (21 publiés, 1 brouillon) couvrant 7 catégories
- **7 formateurs**, chacun spécialisé sur 2-3 cours
- **51 chapitres** rédigés avec contenu pédagogique réel
- **2 quiz** complets (questions à choix unique + correction automatique)
- **22 photos de couverture** uniques téléchargées au seed
- **15 inscriptions** + **1 certificat** déjà émis pour la démo

---

## Comptes de test

Tous les comptes utilisent le mot de passe : **`password`**

### Administrateur
| Email                        | Description                          |
|------------------------------|--------------------------------------|
| `admin@elearning.test`       | Accès complet — gestion des utilisateurs |

### Formateurs
| Email                          | Nom              | Spécialité                            |
|--------------------------------|------------------|---------------------------------------|
| `marwane@elearning.test`       | Marwane Kzadri   | Laravel, PHP OOP, APIs REST           |
| `fatima@elearning.test`        | Fatima El Idrissi| SQL, MongoDB, Merise & UML            |
| `ahmed@elearning.test`         | Ahmed Bennani    | JavaScript, TypeScript, React, Vue.js |
| `leila@elearning.test`         | Leila Saidi      | Python, Django, Algorithmes           |
| `karim.t@elearning.test`       | Karim Tahiri     | Git, Docker, Linux CLI                |
| `sophia@elearning.test`        | Sophia Amrani    | HTML/CSS, Tailwind, UX/UI             |
| `hassan@elearning.test`        | Hassan El Mahdi  | Sécurité OWASP, Architecture MVC      |

### Apprenants
| Email                        | Nom              | État de la démo                      |
|------------------------------|------------------|--------------------------------------|
| `salma@elearning.test`       | Salma Tazi       | Cours Laravel terminé + **certificat émis** |
| `youssef@elearning.test`     | Youssef Benali   | Inscrit à 5 cours, progression partielle |
| `karim@elearning.test`       | Karim Alaoui     | Inscrit à 2 cours                     |
| `nadia@elearning.test`       | Nadia Cherkaoui  | Inscrite à 3 cours                    |

---

## Installation

### Prérequis

- **PHP 8.2** ou supérieur avec les extensions : `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_mysql`, `curl`, `zip`
- **Composer 2.x**
- **MySQL/MariaDB** (XAMPP recommandé sous Windows)
- **Node.js 18+** et **npm**

### Étapes

```bash
# 1. Décompresser le projet, puis dans le dossier :
composer install
npm install
npm run build

# 2. Copier le .env (le projet est déjà fourni avec un .env, sinon :
cp .env.example .env
php artisan key:generate

# 3. Configurer la base de données dans .env :
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=elearning
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Créer la base et importer le dump (OU lancer les migrations) :
#    --- Option A (rapide) : utiliser le dump fourni ---
mysql -uroot -e "CREATE DATABASE elearning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -uroot elearning < database/dump.sql

#    --- Option B : repartir des migrations + seeders ---
#    (nécessite une connexion internet pour télécharger les images de couverture)
php artisan migrate:fresh --seed

# 5. Créer le lien symbolique pour les fichiers uploadés :
php artisan storage:link

# 6. Lancer le serveur :
php artisan serve
```

L'application est accessible à **http://127.0.0.1:8000**.

> 💡 **Connexion internet au seed** : le seeder télécharge 22 photos de couverture depuis loremflickr/picsum.photos. Si vous êtes hors-ligne, les cours sont créés quand même — les couvertures basculent automatiquement sur un dégradé coloré avec les initiales.

---

## Fonctionnalités principales

### Côté apprenant
- Parcourir le **catalogue** avec recherche + filtre par catégorie (pilules)
- S'inscrire à un cours, suivre les chapitres dans l'ordre
- Lire le contenu pédagogique + télécharger les **PDF d'accompagnement**
- Passer les **quiz à choix multiples** — note + seuil de réussite + meilleur score conservé
- Suivre sa **progression** (% de chapitres terminés, barre de progression animée)
- Obtenir un **certificat** une fois le cours 100% terminé
- Page **publique de vérification de certificat** par code
- Personnaliser son **profil** : photo, bio, nom, email, mot de passe

### Côté formateur
- Créer / éditer / supprimer ses cours
- Uploader une **image de couverture** (prévisualisation live, remplacement, suppression)
- Joindre un **support de cours PDF** (syllabus, ressource, ebook — 20 MB max)
- Ajouter des chapitres (texte + **PDF par chapitre** optionnel)
- Construire des quiz avec un **éditeur dynamique** (Alpine.js)
- Voir le nombre d'inscrits + tableau de bord personnel

### Côté administrateur
- Tableau de bord global (statistiques)
- Gestion des utilisateurs : changement de rôle, suppression
- Accès à tous les cours, chapitres, quiz

---

## Architecture

### Base de données — 9 tables métier

| Table              | Rôle                                                |
|--------------------|-----------------------------------------------------|
| `users`            | Utilisateurs avec rôle, **photo de profil**, bio    |
| `courses`          | Cours (titre, slug, description, niveau, formateur, **image de couverture**, **PDF de support**) |
| `chapters`         | Chapitres d'un cours (contenu + PDF + position)     |
| `enrollments`      | Inscription d'un apprenant à un cours               |
| `quizzes`          | Quiz attaché à un chapitre                          |
| `questions`        | Questions d'un quiz                                 |
| `answers`          | Réponses possibles + bonne réponse                  |
| `progressions`     | Progression d'un apprenant sur un chapitre + score  |
| `certificates`     | Certificat émis avec code unique de vérification    |

(en plus des tables Laravel standard : `password_reset_tokens`, `sessions`, `personal_access_tokens`, `cache`, `jobs`, `migrations`)

### Stack technique

- **Backend** : Laravel 12 (PHP 8.2)
- **Authentification web** : Laravel Breeze (Blade + Tailwind)
- **Authentification API** : Laravel Sanctum (tokens Bearer)
- **Frontend** : Blade + Tailwind CSS 3 + Alpine.js
- **Base de données** : MySQL / MariaDB
- **Stockage fichiers** : disque `public` (images cours, PDF chapitres, **photos de profil**)

### Composants Blade réutilisables

- `<x-avatar :user="$user" size="md" />` — avatar avec fallback dégradé + initiales
- `<x-flash />` — bandeau de notification (success / error / status)
- Composants Breeze : `<x-input-label>`, `<x-text-input>`, `<x-input-error>`, `<x-primary-button>`, `<x-dropdown>`...

---

## API REST (JSON, token-auth)

Toutes les routes nécessitent un header `Authorization: Bearer <token>` sauf `/api/login`.

| Méthode | Endpoint                  | Description                          |
|---------|---------------------------|--------------------------------------|
| POST    | `/api/login`              | Récupérer un token (email + password)|
| POST    | `/api/logout`             | Révoquer le token courant            |
| GET     | `/api/me`                 | Infos de l'utilisateur connecté      |
| GET     | `/api/courses`            | Liste paginée des cours publiés      |
| GET     | `/api/courses/{slug}`     | Détail d'un cours + chapitres        |
| GET     | `/api/my/enrollments`     | Mes inscriptions                     |
| GET     | `/api/my/certificates`    | Mes certificats                      |

### Exemple d'utilisation

```bash
# 1. Récupérer un token
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"salma@elearning.test","password":"password"}'

# Réponse : {"user":{...},"token":"1|abc...xyz"}

# 2. Utiliser le token
curl http://127.0.0.1:8000/api/courses \
  -H "Authorization: Bearer 1|abc...xyz" \
  -H "Accept: application/json"
```

---

## Sécurité et droits d'accès

- Toutes les pages sensibles sont protégées par le middleware `auth`.
- Le middleware personnalisé `role:` filtre les pages par rôle (ex: `role:formateur,admin`).
- Les formulaires sont **validés côté serveur** (FormRequest) — les erreurs sont affichées clairement à l'utilisateur.
- Tous les formulaires POST/PUT/DELETE incluent un token CSRF (`@csrf`).
- Mots de passe **hashés** (bcrypt, 12 rounds).
- Tokens API stockés **hashés** (Sanctum).
- Un formateur ne peut modifier que **ses propres cours** (vérification dans chaque action).
- Un apprenant ne peut accéder à un chapitre que s'il est **inscrit au cours**.
- Les uploads sont validés (type MIME + taille max : 2 MB pour images, 10 MB pour PDF).
- Les anciens fichiers (avatars, couvertures) sont supprimés du disque lors d'un remplacement.

---

## Fichiers livrés

```
projectphp/
├── app/                          # Models, Controllers, Middleware, Requests
│   ├── Http/Controllers/
│   │   ├── Admin/                # UserController (gestion utilisateurs)
│   │   ├── Api/                  # AuthController, CourseController (API)
│   │   ├── Auth/                 # Controllers Breeze
│   │   └── *.php                 # Course, Chapter, Quiz, Enrollment...
│   ├── Http/Middleware/EnsureUserHasRole.php
│   ├── Http/Requests/ProfileUpdateRequest.php
│   └── Models/                   # 9 modèles Eloquent
├── bootstrap/app.php             # Config middleware (alias 'role')
├── config/
├── database/
│   ├── migrations/               # 12 migrations
│   ├── seeders/DatabaseSeeder.php
│   └── dump.sql                  # ⭐ Dump SQL avec toutes les données de test
├── public/                       # Point d'entrée web + lien storage
├── resources/
│   ├── css/app.css               # Tailwind + classes utilitaires custom
│   ├── js/app.js                 # Alpine.js
│   └── views/                    # Toutes les vues Blade
│       ├── components/avatar.blade.php
│       ├── components/flash.blade.php
│       ├── layouts/              # app, navigation, guest
│       ├── auth/                 # login, register (Breeze adapté)
│       ├── dashboard/            # admin, formateur, apprenant
│       ├── courses/              # index, show, create, edit, mine
│       ├── chapters/             # show, create, edit
│       ├── quizzes/              # show, create
│       ├── enrollments/          # index
│       ├── certificates/         # index, show, verify
│       ├── admin/users/          # index
│       └── profile/              # edit + partials
├── routes/
│   ├── web.php                   # Routes web
│   ├── api.php                   # Routes API (Sanctum)
│   └── auth.php                  # Routes Breeze
├── storage/                      # uploads + cache + logs
├── .env                          # ⚠ à adapter à votre environnement
├── composer.json / composer.lock
├── package.json / package-lock.json
├── tailwind.config.js
├── vite.config.js
└── README.md                     # ce fichier
```

> ⚠ Le dossier `vendor/` n'est **pas inclus** (à régénérer avec `composer install`).
> ⚠ Le dossier `node_modules/` n'est **pas inclus** (à régénérer avec `npm install`).
> ✓ Les **photos de couverture** des cours sont incluses dans `storage/app/public/courses/`.

---

## Rapport de présentation

Le rapport académique du projet est disponible dans le dossier `documentation/` :

- **`documentation/Rapport-E-Learning-UPF.pdf`** — rapport final (≈3 MB, illustré de 12 captures d'écran)
- `documentation/rapport.html` — source HTML du rapport (modifiable)
- `documentation/screenshots/` — captures d'écran utilisées

Le rapport est structuré en 6 sections (cover + 5 sections de contenu) sur ~15 pages A4, couvrant l'architecture, le côté apprenant, le côté formateur, l'administration et l'API REST.

**Pour régénérer le PDF** après modification du HTML :
```powershell
$browser = "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
$src = "documentation\rapport.html"
& $browser --headless=new --disable-gpu --no-pdf-header-footer `
  --print-to-pdf="documentation\Rapport-E-Learning-UPF.pdf" `
  "file:///$((Resolve-Path $src).Path.Replace('\','/'))"
```

---

## Auteurs

Binôme — GINFO3 — UPF 2025-2026
Module Technologie Web 2 — Pr. Marwane KZADRI
