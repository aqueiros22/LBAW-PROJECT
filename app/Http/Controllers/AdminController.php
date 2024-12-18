<?php

namespace App\Http\Controllers;
use App\Models\Auction;
use App\Models\User;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;


class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('is_admin');
    }

    public function blockUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->is_blocked = true;
            $user->save();
        }
        
        return back()->with('status', 'User has been blocked');
    }

    public function unblockUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->is_blocked = false;
            $user->save();
            $user->appeals()->delete();
        }

        return back()->with('status', 'User has been unblocked');
    }
    
    public function index(Request $request)
    {
        $filter = $request->get('filter');
        $categories = Category::all();
        $users = User::orderByDesc('is_blocked') // Blocked users come first
                      ->orderBy('id')  // Then order by ID
                      ->get();
        $query = Auction::query();
        $auctions = $query->with('user')->get();
        foreach ($users as $user) {
            $user->average_review = $user->reviewsReceived->avg('rating'); // Calculate average rating
        }
        $reports = Report::all();
        if ($request->ajax()) {
            return view('admin.partials.content', compact('categories', 'users', 'auctions', 'reports', 'filter'))->render();
        }
        $reports = Report::with(['user', 'auction'])->get();

        return view('admin.users.index', compact('categories', 'users', 'auctions', 'reports', 'filter'));
    }
}
