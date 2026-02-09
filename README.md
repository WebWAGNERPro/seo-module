# SEO Module for Laravel

Module SEO polymorphique pour Laravel avec gestion automatique des balises Meta, OpenGraph et Twitter Cards.

## Installation
```bash
composer require webwagner/seo-module
```

Puis exécutez la commande d'installation :
```bash
php artisan seo-module:install
```

## Utilisation

### 1. Ajouter le trait à vos modèles
```php
use WebWagner\SeoModule\Traits\HasSeoMeta;

class Article extends Model
{
    use HasSeoMeta;
}
```

### 2. Ajouter le composant dans votre layout
```blade
<head>
    <x-seo-tags :model="$article ?? null" />
</head>
```

### 3. Gérer les métadonnées
```php
$article->updateSeoMeta([
    'title' => 'Mon titre SEO',
    'description' => 'Ma description',
    'og_image' => 'https://example.com/image.jpg',
]);
```

## Configuration

Publiez la configuration :
```bash
php artisan vendor:publish --tag=seo-config
```

## License

MIT