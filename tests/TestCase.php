<?php

namespace Kuttoh\LaravelMpesaPackage\Tests;

use Kuttoh\LaravelMpesaPackage\MpesaServiceProvider;

class TestCase extends \Orchestra\Testbench\TestCase
{

	public function setUp() : void
	{
		parent::setUp();
	}

	protected function getPackageProviders($app)
	{
		return [
			MpesaServiceProvider::class,
		];
	}

	protected function getEnvironmentSetUp($app)
	{
		// perform environment setup
	}
}