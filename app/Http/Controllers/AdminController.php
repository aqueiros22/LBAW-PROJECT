<?php

namespace App\Http\Controllers;
use App\Models\Auction;
use App\Models\User;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Bid;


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
            DB::transaction(function () use ($user) {
        
                $user->is_blocked = true;
                $user->save();


                $auctions = Auction::where('id_user', $user->id)->get();

                foreach ($auctions as $auction) {
                    $highestBid = Bid::where('id_auction', $auction->id)->orderBy('amount', 'desc')->first();

                    if ($highestBid) {
                        $highestBidder = User::find($highestBid->id_user);
                        if ($highestBidder) {
                            $highestBidder->balance += $highestBid->amount;
                            $highestBidder->save();
                        }
                    }
                    Bid::where('id_auction', $auction->id)->delete();
                    $auction->delete();
                }
            });
        }

        return back()->with('success', 'User has been blocked and their auctions have been deleted.');
    }

    public function unblockUser($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->is_blocked = false;
            $user->save();
            $user->appeals()->delete();
        }

        return back()->with('success', 'User has been unblocked');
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

        return view('admin.users.index', compact('categories', 'users', 'auctions', 'reports', 'filter'));
    }
}
