<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class NetworkStateChanged
{
    use Dispatchable;

    public $isOnline;

    public function __construct($isOnline)
    {
        $this->isOnline = $isOnline;
    }
}