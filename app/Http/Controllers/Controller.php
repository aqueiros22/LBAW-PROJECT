<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Notification;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        view()->composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $notifications = Notification::where('id_user', auth()->id())
                    ->where('done', false) // Fetch only unread notifications
                    ->orderBy('date_', 'desc')
                    ->get();
                $view->with('notifications', $notifications);
            }
        });
    }

}

