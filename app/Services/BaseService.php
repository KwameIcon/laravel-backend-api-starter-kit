<?php
namespace App\Services;

class BaseService
{
    protected function runInTransaction(callable $callback)
    {
        return \DB::transaction($callback);
    }
}