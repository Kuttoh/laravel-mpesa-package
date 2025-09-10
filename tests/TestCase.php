<?php

namespace KuttohIsaac\LaravelMpesaPackage\Tests;

use KuttohIsaac\LaravelMpesaPackage\MpesaServiceProvider;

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