<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;
use Illuminate\Support\Facades\Auth;

class BidHistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bids = Bid::where('id_user', $user->id)->with('auction')->orderBy('date_', 'desc')->get();
        $highestBids = $bids->filter(function ($bid) {
            return $bid->amount == $bid->auction->bids->max('amount') && !$bid->auction->enddate->isPast();
        });
    
        $nonHighestBids = $bids->filter(function ($bid) {
            return $bid->amount != $bid->auction->bids->max('amount') && !$bid->auction->enddate->isPast();
        });
    
        $wonAuctions = $bids->filter(function ($bid) {
            return $bid->amount == $bid->auction->bids->max('amount') && $bid->auction->enddate->isPast();
        });
    
        return view('pages.bids.history', compact('highestBids', 'nonHighestBids', 'wonAuctions'));
    }
}