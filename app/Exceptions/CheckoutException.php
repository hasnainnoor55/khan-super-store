<?php

namespace App\Exceptions;

use RuntimeException;

/** A problem we can explain to the customer, e.g. "Only 2 of X available". */
class CheckoutException extends RuntimeException
{
}