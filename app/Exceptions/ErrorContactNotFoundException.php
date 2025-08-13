<?php

namespace App\Exceptions;

use Exception;

class ErrorContactNotFoundException extends Exception
{
    protected $message = "Contact not found";
}
