<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearTranslationCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translation:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all caches related to translations (cache, config, view, route)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🧹 Clearing translation caches...');
        $this->newLine();

        // Clear application cache
        $this->call('cache:clear');
        $this->line('✅ Application cache cleared');

        // Clear config cache
        $this->call('config:clear');
        $this->line('✅ Configuration cache cleared');

        // Clear view cache
        $this->call('view:clear');
        $this->line('✅ Compiled views cleared');

        // Clear route cache
        $this->call('route:clear');
        $this->line('✅ Route cache cleared');

        // Clear Filament cache if available
        try {
            $this->call('filament:optimize-clear');
            $this->line('✅ Filament cache cleared');
        } catch (\Exception $e) {
            // Filament optimize command might not be available
        }

        $this->newLine();
        $this->info('✨ All translation caches cleared successfully!');
        $this->newLine();
        $this->comment('💡 Tips:');
        $this->comment('   - Refresh your browser (Ctrl+Shift+R)');
        $this->comment('   - Make sure Language is set to "Indonesia (id)" in Settings > Localization');
        $this->newLine();

        return Command::SUCCESS;
    }
}
