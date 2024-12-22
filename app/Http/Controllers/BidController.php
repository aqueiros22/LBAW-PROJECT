<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\Auction;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    // Function to store a new bid and validate if the bid is valid
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'id_auction' => 'required|exists:auction,id',
        ]);

        $auction = Auction::findOrFail($request->id_auction);

        \Log::info("Attempting to place a bid - Auction ID: {$auction->id}");
        \Log::info("Auction End Date: {$auction->enddate}, Current Time: " . now());

        $user = Auth::user();
        $bidAmount = $request->amount;

        // Check if the user's balance is sufficient
        if ($user->balance < $bidAmount) {
            return redirect()->back()->withErrors('You do not have enough balance to place this bid.');
        }

        // Check if the auction has started
        if ($auction->startdate > now()) {
            return redirect()->back()->withErrors('This auction has not started yet.');
        }

        // Check if the bid meets the reserve price
        if ($bidAmount < $auction->reserveprice) {
            return redirect()->back()->withErrors('Your bid must be higher than the reserve price.');
        }

        // Check if the auction has ended
        if ($auction->enddate < now()) {
            return redirect()->back()->withErrors('This auction has already ended.');
        }

        // Check if the bid is higher than the current highest bid
        $highestBid = Bid::where('id_auction', $request->id_auction)->orderBy('amount', 'desc')->first();
        if ($highestBid !== null && $bidAmount <= $highestBid->amount) {
            return redirect()->back()->withErrors('Your bid must be higher than the current highest bid.');
        }

        // If there is a previous highest bid, refund the previous highest bidder
        if ($highestBid !== null) {
            $previousHighestBidder = $highestBid->user;
        
            $previousHighestBidder->balance += $highestBid->amount;
            $previousHighestBidder->save();
        
            // Notify the previous highest bidder
            $notification = new Notification();
            $notification->id_user = $previousHighestBidder->id;
            $notification->id_auction = $auction->id;
            $notification->id_bid = $highestBid->id;
            $notification->content = "Your bid on auction '{$auction->title}' is no longer the highest.";
            $notification->save();
        }

        // Extend the auction end date if the bid is placed within the last 15 minutes
        $timeRemaining = $auction->enddate->diffInMinutes(now());
        if ($timeRemaining <= 15) {
            $auction->enddate = $auction->enddate->addMinutes(30);
            $auction->save();
        }

        // Create the new bid
        $bid = new Bid();
        $bid->amount = $bidAmount;
        $bid->id_user = auth()->id();
        $bid->id_auction = $request->id_auction;
        $bid->date_ = now();
        $bid->save();

        // Deduct the bid amount from the user's balance
        $user->balance -= $bidAmount;
        $user->save();

        // Notify the auction owner
        $notification = new Notification();
        $notification->id_user = $auction->id_user;
        $notification->id_auction = $auction->id;
        $notification->id_bid = $bid->id;
        $notification->content = "A new bid of $" . number_format($bidAmount, 2) . " was placed on your auction: {$auction->title}.";
        $notification->save();

        return redirect()->back()->with('success', 'Bid placed successfully.');
    }

    // Function to delete a bid
    public function destroy($id)
    {
        $bid = Bid::findOrFail($id);
        $bid->delete();
        return redirect()->back();
    }
}