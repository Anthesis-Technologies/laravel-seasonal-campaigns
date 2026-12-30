<?php

namespace Anthesis\SeasonalCampaigns\Console;

use Anthesis\SeasonalCampaigns\Database\Seeders\ChristmasCampaignSeeder;
use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'seasonal-campaigns:install
                            {--seed : Seed the default Christmas campaign without prompting}
                            {--no-seed : Skip seeding the default Christmas campaign}';

    protected $description = 'Install the Laravel Seasonal Campaigns package (publish config & assets, run migrations)';

    public function handle(): int
    {
        $this->info('Installing Laravel Seasonal Campaigns...');

        $this->call('vendor:publish', [
            '--tag' => 'seasonal-campaigns-config',
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'seasonal-campaigns-assets',
            '--force' => true,
        ]);

        $this->call('migrate');

        $shouldSeed = $this->option('seed')
            || (! $this->option('no-seed') && $this->input->isInteractive() && $this->confirm('Seed a sample Christmas campaign?', true));

        if ($shouldSeed) {
            $this->call('db:seed', [
                '--class' => ChristmasCampaignSeeder::class,
            ]);
        }

        $adminPrefix = trim((string) config('seasonal-campaigns.admin_prefix', 'admin'), '/');
        $this->info('Laravel Seasonal Campaigns installed successfully.');
        $this->line("Manage campaigns at: /{$adminPrefix}/seasonal-campaigns");

        return self::SUCCESS;
    }
}
