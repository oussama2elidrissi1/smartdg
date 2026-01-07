# Guide d'Installation Rapide

## Étapes d'installation

### 1. Configuration de la base de données

Modifiez le fichier `.env` et configurez votre base de données :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartdigital
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 2. Exécuter les migrations et seeders

```bash
php artisan migrate
php artisan db:seed
```

Cela créera :
- La table `pages` dans votre base de données
- 4 pages par défaut (accueil, services, a-propos, contact)
- La table `users` pour l'authentification

### 3. Créer un utilisateur administrateur

**Option 1 : Via l'interface web**
1. Allez sur `http://localhost:8000/register`
2. Créez un compte avec votre email et mot de passe

**Option 2 : Via Tinker**
```bash
php artisan tinker
```
Puis exécutez :
```php
\App\Models\User::create([
    'name' => 'Administrateur',
    'email' => 'admin@smartdigital.com',
    'password' => bcrypt('votre_mot_de_passe'),
]);
```

### 4. Compiler les assets

Pour la production :
```bash
npm run build
```

Pour le développement (avec hot reload) :
```bash
npm run dev
```

### 5. Lancer le serveur

```bash
php artisan serve
```

Le site sera accessible sur `http://localhost:8000`

## Accès

- **Frontend** : `http://localhost:8000`
- **Connexion Admin** : `http://localhost:8000/login`
- **Dashboard Admin** : `http://localhost:8000/admin/dashboard`
- **Gestion des Pages** : `http://localhost:8000/admin/pages`

## Première utilisation

1. Connectez-vous avec vos identifiants
2. Allez dans "Gestion des Pages"
3. Modifiez le contenu des pages selon vos besoins
4. Les modifications seront visibles immédiatement sur le site

## Notes importantes

- Les pages sont identifiées par leur `slug` (URL)
- Les slugs par défaut sont : `accueil`, `services`, `a-propos`, `contact`
- Vous pouvez créer de nouvelles pages depuis l'interface admin
- Les pages peuvent être activées ou désactivées
- Le contenu supporte le HTML (utilisez avec précaution)



