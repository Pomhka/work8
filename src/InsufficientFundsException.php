<?php

namespace uzer\work8;

use Exception;

class InsufficientFundsException extends Exception
{
    public function __construct(string $message = "")
    {
        parent::__construct($message);
    }
}