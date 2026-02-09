<?php

namespace WebWagner\SeoModule\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class InstallCommand extends Command
{
    protected $signature = 'seo-module:install';
    protected $description = 'Installe le module SEO Pro';

    public function handle(): int
    {
        $this->info('🚀 Installation du module SEO Pro...');
        $this->newLine();

        // Publier la configuration
        $this->task('Publication de la configuration', function () {
            Artisan::call('vendor:publish', [
                '--tag' => 'seo-config',
                '--force' => true,
            ]);
        });

        // Publier les vues
        $this->task('Publication des vues', function () {
            Artisan::call('vendor:publish', [
                '--tag' => 'seo-views',
                '--force' => true,
            ]);
        });

        // Publier la migration
        $this->task('Publication de la migration', function () {
            Artisan::call('vendor:publish', [
                '--tag' => 'seo-migrations',
                '--force' => true,
            ]);
        });

        // Exécuter la migration
        if ($this->confirm('Voulez-vous exécuter la migration maintenant ?', true)) {
            $this->task('Exécution de la migration', function () {
                Artisan::call('migrate', [], $this->output);
            });
        }

        $this->newLine();
        $this->info('✅ Module SEO Pro installé avec succès !');
        $this->newLine();

        $this->displayUsage();

        return Command::SUCCESS;
    }

    protected function displayUsage(): void
    {
        $this->info('📚 Utilisation :');
        $this->newLine();
        
        $this->line('1️⃣  Dans vos modèles :');
        $this->line('   use WebWagner\SeoModule\Traits\HasSeoMeta;');
        $this->newLine();
        
        $this->line('2️⃣  Dans votre layout :');
        $this->line('   <x-seo-tags :model="$article ?? null" />');
        $this->newLine();
        
        $this->line('3️⃣  Mettre à jour les métadonnées :');
        $this->line('   $article->updateSeoMeta([\'title\' => \'...\']);');
        $this->newLine();
    }
}