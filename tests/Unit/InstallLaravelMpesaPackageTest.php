<?php

namespace Kuttoh\LaravelMpesaPackage\Tests\Unit;

use Illuminate\Support\Facades\File;

class InstallLaravelMpesaPackageTest extends \Kuttoh\LaravelMpesaPackage\Tests\TestCase
{
	/** @test */
	public function it_can_run_a_basic_test()
	{
		$this->assertTrue(true);
	}

	/** @test */
	public function the_install_command_copies_the_configuration()
	{
		// make sure we're starting from a clean state
        if (File::exists(config_path('mpesa.php'))) {
            unlink(config_path('mpesa.php'));
        }

		$this->assertFileDoesNotExist(config_path('mpesa.php'));

		$this->artisan('mpesa:install')
			->expectsOutput('Installing Laravel Mpesa Package...')
			->expectsOutput('Publishing configuration...')
			->assertExitCode(0);

		$this->assertFileExists(config_path('mpesa.php'));
	}

	/** @test */
	public function when_a_config_file_is_present_users_can_choose_to_not_overwrite_it()
	{
		File::put(config_path('mpesa.php'), 'test contents');
		$this->assertTrue(File::exists(config_path('mpesa.php')));

		$command = $this->artisan('mpesa:install');

		$command->expectsConfirmation(
			'Config file already exists. Do you want to overwrite it?',
			'no'
		);

		$command->expectsOutput('Existing configuration was not overwritten');

		$this->assertEquals('test contents', file_get_contents(config_path('mpesa.php')));

		unlink(config_path('mpesa.php'));
	}

	/** @test */
	public function when_a_config_file_is_present_users_can_choose_to_do_overwrite_it()
	{
		File::put(config_path('mpesa.php'), 'test contents');
		$this->assertTrue(File::exists(config_path('mpesa.php')));

		$command = $this->artisan('mpesa:install');

		$command->expectsConfirmation(
			'Config file already exists. Do you want to overwrite it?',
			'yes'
		);

		$command->execute();

		$command->expectsOutput('Overwriting configuration file...');

		$this->assertEquals(
			file_get_contents(__DIR__.'/../config/config.php'),
			file_get_contents(config_path('mpesa.php'))
		);

		unlink(config_path('mpesa.php'));
	}

	/** @test */
	public function the_install_command_copies_mpesa_certificates()
	{
		// make sure we're starting from a clean state
		if (File::exists(storage_path('mpesa_certificates/prod_cert.cer'))) {
			unlink(storage_path('mpesa_certificates/prod_cert.cer'));
		}

		if (File::exists(storage_path('mpesa_certificates/sandbox_cert.cer'))) {
			unlink(storage_path('mpesa_certificates/sandbox_cert.cer'));
		}

		$this->assertFileDoesNotExist(storage_path('mpesa_certificates/prod_cert.cer'));
		$this->assertFileDoesNotExist(storage_path('mpesa_certificates/sandbox_cert.cer'));

		$this->artisan('mpesa:install')
			->expectsOutput('Installing Laravel Mpesa Package...')
			->expectsOutput('Publishing configuration...')
			->assertExitCode(0);

		$this->assertFileExists(storage_path('mpesa_certificates/prod_cert.cer'));
		$this->assertFileExists(storage_path('mpesa_certificates/sandbox_cert.cer'));
	}
}