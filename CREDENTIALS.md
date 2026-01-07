# Identifiants Administrateur

## Compte Administrateur par défaut

Après avoir exécuté les seeders, un compte administrateur est créé automatiquement :

**Email** : `admin@smartdigital.com`  
**Mot de passe** : `admin123`

⚠️ **IMPORTANT** : Changez ce mot de passe immédiatement après la première connexion !

## Comment se connecter

1. Allez sur : `http://localhost:8000/login`
2. Entrez les identifiants ci-dessus
3. Vous serez redirigé vers le dashboard admin : `http://localhost:8000/admin/dashboard`

## Créer un autre utilisateur admin

Vous pouvez créer un autre utilisateur administrateur de plusieurs façons :

### Option 1 : Via l'interface web
1. Allez sur `http://localhost:8000/register`
2. Créez un nouveau compte
3. Connectez-vous avec ce compte

### Option 2 : Via Tinker
```bash
php artisan tinker
```
Puis :
```php
\App\Models\User::create([
    'name' => 'Votre Nom',
    'email' => 'votre@email.com',
    'password' => bcrypt('votre_mot_de_passe'),
    'email_verified_at' => now(),
]);
```

### Option 3 : Modifier le seeder
Modifiez le fichier `database/seeders/AdminUserSeeder.php` avec vos identifiants préférés, puis exécutez :
```bash
php artisan db:seed --class=AdminUserSeeder
```

## Sécurité

- Changez toujours le mot de passe par défaut
- Utilisez un mot de passe fort
- Ne partagez jamais vos identifiants
- Activez la vérification d'email si nécessaire



