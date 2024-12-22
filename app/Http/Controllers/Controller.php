<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Notification;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    //Needs to be here because notifications are on the header, i.e, appear in every page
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

