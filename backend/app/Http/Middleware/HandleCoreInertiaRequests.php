<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class HandleCoreInertiaRequests extends Middleware
{
  /**
   * Core Root View
   */
  protected $rootView = 'core::dashboard.layouts.master';

}
