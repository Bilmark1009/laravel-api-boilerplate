<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Closure;
use Exception;

class BaseService
{
    /**
     * Execute a callback within a database transaction.
     *
     * @param  Closure  $callback
     * @return mixed
     * @throws Exception
     */
    protected function transaction(Closure $callback)
    {
        return DB::transaction($callback);
    }
}
