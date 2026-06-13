<?php

namespace Fiscalo\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class Fiscalo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'fiscalo';
    }
}
