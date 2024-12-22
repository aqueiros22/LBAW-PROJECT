<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Notification;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {

        if (auth()->check() && auth()->user()->isAdmin()) {
            return $next($request);
        }

        abort(403, 'Unauthorized action.');
    }

    public function __construct()
{
    view()->composer('layouts.app', function ($view) {
        if (auth()->check()) {
            $notifications = Notification::where('id_user', auth()->id())
                ->where('done', false)
                ->orderBy('date_', 'desc')
                ->get();
            $view->with('notifications', $notifications);
        }
    });
}
}
