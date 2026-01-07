# Smart Digital Groupe - Site Web

Site web professionnel pour Smart Digital Groupe, développé avec Laravel.

## Fonctionnalités

- **Pages Frontend** : Accueil, Services, À propos, Contact
- **Système d'administration** : Interface complète pour gérer le contenu des pages
- **Authentification** : Système de connexion sécurisé pour les administrateurs
- **Gestion de contenu** : Modification facile du contenu de toutes les pages depuis l'interface admin

## Installation

1. **Cloner le projet** (si nécessaire)
   ```bash
   git clone <repository-url>
   cd smartdegital
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   npm install
   ```

3. **Configurer l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurer la base de données**
   
   Modifiez le fichier `.env` avec vos informations de base de données :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smartdigital
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Exécuter les migrations et seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Créer un utilisateur administrateur**
   
   Un utilisateur administrateur est créé automatiquement lors de l'exécution des seeders :
   - **Email** : `admin@smartdigital.com`
   - **Mot de passe** : `admin123`
   
   ⚠️ **IMPORTANT** : Changez ce mot de passe après la première connexion !
   
   Vous pouvez aussi créer un utilisateur via la page d'inscription (`/register`) ou utiliser tinker.

7. **Compiler les assets**
   ```bash
   npm run build
   ```
   
   Ou pour le développement :
   ```bash
   npm run dev
   ```

8. **Lancer le serveur**
   ```bash
   php artisan serve
   ```

## Utilisation

### Accès Frontend
- Accueil : `http://localhost:8000/`
- Services : `http://localhost:8000/services`
- À propos : `http://localhost:8000/a-propos`
- Contact : `http://localhost:8000/contact`

### Accès Administration
1. Connectez-vous avec vos identifiants : `http://localhost:8000/login`
2. Accédez au tableau de bord : `http://localhost:8000/admin/dashboard`
3. Gérez les pages : `http://localhost:8000/admin/pages`

### Gestion des Pages

Dans l'interface d'administration, vous pouvez :
- **Créer** de nouvelles pages
- **Modifier** le contenu des pages existantes
- **Activer/Désactiver** des pages
- **Supprimer** des pages
- **Gérer les métadonnées** (SEO) de chaque page

### Pages par défaut

Le système crée automatiquement 4 pages lors de l'installation :
- **accueil** : Page d'accueil
- **services** : Page des services
- **a-propos** : Page à propos
- **contact** : Page de contact

Vous pouvez modifier le contenu de ces pages depuis l'interface d'administration.

## Structure du Projet

```
smartdegital/
├── app/
│   ├── Http/Controllers/
│   │   ├── PageController.php          # Contrôleur frontend
│   │   └── Admin/
│   │       └── PageController.php      # Contrôleur admin
│   └── Models/
│       └── Page.php                    # Modèle Page
├── database/
│   ├── migrations/
│   │   └── *_create_pages_table.php   # Migration pour les pages
│   └── seeders/
│       └── PageSeeder.php             # Seeder pour les pages initiales
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── frontend.blade.php     # Layout frontend
│       ├── admin/
│       │   ├── dashboard.blade.php    # Dashboard admin
│       │   └── pages/                 # Vues admin pour les pages
│       ├── home.blade.php             # Page d'accueil
│       ├── services.blade.php         # Page services
│       ├── about.blade.php            # Page à propos
│       └── contact.blade.php          # Page contact
└── routes/
    └── web.php                        # Routes de l'application
```

## Technologies Utilisées

- **Laravel 10** : Framework PHP
- **Laravel Breeze** : Authentification
- **Tailwind CSS** : Framework CSS
- **Vite** : Build tool pour les assets

## Support

Pour toute question ou problème, contactez l'équipe de développement.
