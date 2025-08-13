<?php

namespace App\Exceptions;

use Exception;

class ErrorInvalidateTokenException extends Exception
{
    protected $message = 'Error invalidating token';
}
