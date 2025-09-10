<?php

namespace Kuttoh\LaravelMpesaPackage\Facades;

use Illuminate\Support\Facades\Facade;

class MpesaClientFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'mpesa';
    }
}