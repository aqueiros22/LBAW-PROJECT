<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favourite;
use App\Models\Auction;
use Illuminate\Support\Facades\Auth;

class FavouriteController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $favourites = Favourite::where('user_id', $user->id)->with('auction')->get();
        return view('pages.favourites.index', compact('favourites'));
    }
    public function toggleFavourite($auctionId)
    {
        $user = Auth::user();
        $favourite = Favourite::where('user_id', $user->id)->where('auction_id', $auctionId)->first();
        $favourited = false;

        if ($favourite) {
            $favourite->delete();
        } else {
            Favourite::create([
                'user_id' => $user->id,
                'auction_id' => $auctionId,
            ]);
            $favourited = true;
        }

        return response()->json(['success' => true, 'favourited' => $favourited]);
    }

}