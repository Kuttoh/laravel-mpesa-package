<?php

namespace Kuttoh\LaravelMpesaPackage;

use Illuminate\Support\ServiceProvider;
use Kuttoh\LaravelMpesaPackage\Console\InstallLaravelMpesaPackage;

class MpesaServiceProvider extends ServiceProvider
{
	public function boot()
	{
		if ($this->app->runningInConsole()) {
			$this->commands([
				InstallLaravelMpesaPackage::class,
			]);

			$this->publishes([
				__DIR__.'/../config/config.php' => config_path('mpesa.php'),
			], 'config');

			$this->publishes([
            	__DIR__ . '/../storage/mpesa_certificates' => storage_path('/mpesa_certificates'),
        	], 'certificates');
		}
	}

	public function register()
	{
		$this->app->bind('mpesa', function($app) {
			return new MpesaClient();
		});

		$this->mergeConfigFrom(__DIR__.'/../config/config.php', 'mpesa');
	}
}