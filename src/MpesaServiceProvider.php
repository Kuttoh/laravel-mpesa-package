<?php

namespace KuttohIsaac\LaravelMpesaPackage;

use Illuminate\Support\ServiceProvider;

class MpesaServiceProvider extends ServiceProvider
{
	public function boot()
	{
		//
	}

	public function register()
	{
		$this->app->bind('mpesa', function($app) {
			return new MpesaClient();
		});
	}
}