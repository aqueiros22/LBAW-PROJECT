<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\Auction;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'id_auction' => 'required|exists:auction,id',
        ]);
        
        $auction = Auction::findOrFail($request->id_auction);
        $user = Auth::user();
        $bidAmount = $request->amount;

        // Check if the auction is still active
        if ($auction->end_time < now()) {
            return redirect()->back()->withErrors('The auction has already ended.');
        }

        // Verify if the user has sufficient balance
        if ($user->balance < $bidAmount) {
            return redirect()->back()->withErrors('You do not have enough balance to place this bid.');
        }

        // Check if the bid amount meets the reserve price
        if ($bidAmount < $auction->reserveprice) {
            return redirect()->back()->withErrors('Your bid must be higher than the reserve price.');
        }

        // Check if the bid amount is higher than the current highest bid
        $highestBid = Bid::where('id_auction', $request->id_auction)->orderBy('amount', 'desc')->first();
        if ($highestBid !== null && $bidAmount <= $highestBid->amount) {
            return redirect()->back()->withErrors('Your bid must be higher than the current highest bid.');
        }

        // Refund the previous highest bidder
        if ($highestBid !== null) {
            $previousHighestBidder = $highestBid->user;
            $previousHighestBidder->balance += $highestBid->amount;
            $previousHighestBidder->save();
        }

        // Increment the auction time if the bid is placed in the last 15 minutes
        $timeRemaining = $auction->end_time->diffInMinutes(now());
        if ($timeRemaining <= 15) {
            $auction->end_time = $auction->end_time->addMinutes(30);
            $auction->save();
        }

        // Create a new bid
        $bid = new Bid();
        $bid->amount = $bidAmount;
        $bid->id_user = auth()->id();
        $bid->id_auction = $request->id_auction;
        $bid->date_ = now();
        $bid->save();

        // Deduct the bid amount from the user's balance
        $user->balance -= $bidAmount;
        $user->save();

        return redirect()->back()->with('success', 'Bid placed successfully.');
    }


    public function destroy($id)
    {
        $bid = Bid::findOrFail($id);
        $bid->delete();
        return redirect()->back();
    }
} 