# Guide de Gestion SEO Avancée

## Vue d'ensemble

Le système de gestion SEO avancé permet de contrôler tous les aspects du référencement pour chaque page du site.

## Accès à la gestion SEO

1. Connectez-vous à l'administration : `/admin/dashboard`
2. Allez dans "Gestion des Pages" : `/admin/pages`
3. Créez ou modifiez une page
4. Utilisez les onglets pour accéder aux différentes sections SEO

## Onglets disponibles

### 1. Contenu
- **Titre de la page** : Titre principal affiché sur la page
- **Slug (URL)** : URL de la page (généré automatiquement si vide)
- **Contenu** : Contenu principal de la page
- **Page active** : Activer/désactiver la page

### 2. SEO Avancé

#### Meta Tags de base
- **Meta Title** : Titre optimisé pour les moteurs de recherche (max 70 caractères)
  - Recommandé : 50-60 caractères
  - Utilisé dans les résultats Google si différent du titre de la page
  
- **Meta Description** : Description pour les résultats de recherche (max 160 caractères)
  - Recommandé : 150-160 caractères
  - Apparaît sous le titre dans Google
  
- **Meta Keywords** : Mots-clés séparés par des virgules
  - Moins important aujourd'hui mais toujours utile

#### Optimisation avancée
- **Focus Keyword** : Le mot-clé principal ciblé pour cette page
  - Utilisé pour l'optimisation du contenu
  
- **URL Canonique** : URL canonique pour éviter le contenu dupliqué
  - Utile si la page est accessible via plusieurs URLs

#### Contrôle de l'indexation
- **Noindex** : Empêche l'indexation par les moteurs de recherche
  - Utile pour les pages privées ou en développement
  
- **Nofollow** : Empêche le suivi des liens
  - Utile pour les liens externes ou non fiables

### 3. Réseaux Sociaux

#### Open Graph (Facebook, LinkedIn)
- **OG Title** : Titre pour le partage social (max 95 caractères)
- **OG Description** : Description pour le partage (max 200 caractères)
- **OG Image** : Image de partage (recommandé : 1200x630px)
- **OG Type** : Type de contenu (website, article, product, profile)

#### Twitter Card
- **Type de carte** : Summary Large Image ou Summary
- **Twitter Title** : Titre pour Twitter (max 70 caractères)
- **Twitter Description** : Description pour Twitter (max 200 caractères)
- **Twitter Image** : Image pour Twitter (recommandé : 1200x600px)

### 4. Avancé

#### Schema.org Markup
- **JSON-LD** : Balisage structuré pour les données enrichies
  - Format JSON-LD valide
  - Exemple :
    ```json
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "Titre de la page",
      "description": "Description de la page"
    }
    ```

#### Score SEO
- **Score SEO** : Score de qualité SEO (0-100)
  - Pour suivi interne
  - Aide à identifier les pages à optimiser

## Bonnes pratiques

### Meta Title
- ✅ 50-60 caractères (max 70)
- ✅ Inclure le mot-clé principal
- ✅ Unique pour chaque page
- ✅ Attrayant et descriptif

### Meta Description
- ✅ 150-160 caractères (max 160)
- ✅ Inclure un appel à l'action
- ✅ Unique pour chaque page
- ✅ Résumer le contenu de manière attractive

### Open Graph
- ✅ Image de qualité (1200x630px minimum)
- ✅ Titre accrocheur
- ✅ Description claire et concise
- ✅ Type approprié au contenu

### Twitter Card
- ✅ Image optimisée (1200x600px)
- ✅ Titre court et percutant
- ✅ Description engageante

### Schema.org
- ✅ Utiliser le format JSON-LD
- ✅ Valider avec Google Rich Results Test
- ✅ Inclure les informations essentielles

## Affichage dans la liste des pages

La liste des pages affiche maintenant :
- Le titre et le meta title (si défini)
- Le slug
- Les informations SEO :
  - Focus keyword
  - Score SEO avec barre de progression
  - Indicateurs Noindex/Nofollow
- Le statut (active/inactive)
- La date de création

## Exécution de la migration

Si vous n'avez pas encore exécuté la migration, lancez :
```bash
php artisan migrate
```

Cela ajoutera tous les champs SEO nécessaires à la table `pages`.

## Support

Pour toute question sur l'utilisation du système SEO, consultez la documentation ou contactez l'équipe technique.

