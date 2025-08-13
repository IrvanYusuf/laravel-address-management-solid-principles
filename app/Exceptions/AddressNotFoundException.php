<?php

namespace App\Exceptions;

use Exception;

class AddressNotFoundException extends Exception
{
    protected $message = "Address Not Found";
}
