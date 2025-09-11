<?php

namespace Kuttoh\LaravelMpesaPackage\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallLaravelMpesaPackage extends Command
{
    protected $hidden = true;

	protected $signature = 'mpesa:install';

	protected $description = 'Install Laravel Mpesa package';

	public function handle()
    {
        $this->info('Installing Laravel Mpesa Package...');

        $this->info('Publishing configuration...');

        if (! $this->configExists('mpesa.php')) {
            $this->publishResources();
            $this->info('Published configuration');
        } else {
            if ($this->shouldOverwriteConfig()) {
                $this->info('Overwriting configuration file...');
                $this->publishResources(true);
            } else {
                $this->info('Existing configuration was not overwritten');
            }
        }

        $this->info('Publishing Mpesa certificates...');
        $this->publishResources(false, 'certificates');
        $this->info('Published Mpesa certificates');

        $this->info('Installed Laravel Mpesa Package successfully.');
    }

    private function configExists($fileName)
    {
        return File::exists(config_path($fileName));
    }

    private function shouldOverwriteConfig()
    {
        return $this->confirm(
            'Config file already exists. Do you want to overwrite it?',
            false
        );
    }

    private function publishResources($forcePublish = false, $tag = 'config')
    {
        $params = [
            '--provider' => "Kuttoh\LaravelMpesaPackage\MpesaServiceProvider",
            '--tag' => $tag
        ];

        if ($forcePublish === true) {
            $params['--force'] = true;
        }

       $this->call('vendor:publish', $params);
    }
}