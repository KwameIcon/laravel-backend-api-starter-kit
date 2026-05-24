<?php

namespace App\Http\Controllers;

use App\Support\ApiResponse;
use App\Traits\Pagination;


abstract class BaseController
{
    use Pagination;
}
