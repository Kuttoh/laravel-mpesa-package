<?php

return [

	/*
	|--------------------------------------------------------------------------
	| Mpesa Configuration
	|--------------------------------------------------------------------------
	|
	| Here you may configure your settings for the Mpesa integration.
	| This includes your API credentials, environment settings, and other
	| options required to interact with the Mpesa services.
	|
	*/

	'environment' => env('MPESA_ENVIRONMENT', 'sandbox'), // Options: 'sandbox', 'production'

	'consumer_key' => env('MPESA_CONSUMER_KEY', ''),
	'consumer_secret' => env('MPESA_CONSUMER_SECRET', ''),

	'shortcode' => env('MPESA_SHORTCODE', ''),
	'passkey' => env('MPESA_PASSKEY', ''),

	'callback_url' => env('MPESA_CALLBACK_URL', ''),
];