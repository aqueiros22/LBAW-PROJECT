<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\Auction;
use App\Models\Notification;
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

        \Log::info("Attempting to place a bid - Auction ID: {$auction->id}");
        \Log::info("Auction End Date: {$auction->enddate}, Current Time: " . now());

        $user = Auth::user();
        $bidAmount = $request->amount;

        if ($user->balance < $bidAmount) {
            return redirect()->back()->withErrors('You do not have enough balance to place this bid.');
        }
        if($bidAmount < $auction->reserveprice) {
            return redirect()->back()->withErrors('Your bid must be higher than the reserve price.');
        }
        if ($auction->enddate < now()) {
            return redirect()->back()->withErrors('This auction has already ended.');
        }

        $highestBid = Bid::where('id_auction', $request->id_auction)->orderBy('amount', 'desc')->first();
        if ($highestBid !== null && $bidAmount <= $highestBid->amount) {
            return redirect()->back()->withErrors('Your bid must be higher than the current highest bid.');
        }

        if ($highestBid !== null) {
            $previousHighestBidder = $highestBid->user;
            $previousHighestBidder->balance += $highestBid->amount;
            $previousHighestBidder->save();
        }

        $timeRemaining = $auction->enddate->diffInMinutes(now());
        if ($timeRemaining <= 15) {
            $auction->enddate = $auction->enddate->addMinutes(30);
            $auction->save();
        }

        // Create bid
        $bid = new Bid();
        $bid->amount = $bidAmount;
        $bid->id_user = auth()->id();
        $bid->id_auction = $request->id_auction;
        $bid->date_ = now();
        $bid->save();

        $user->balance -= $bidAmount;
        $user->save();

        // Create notification
        $notification = new Notification();
        $notification->id_user = $auction->id_user; // Owner of the auction
        $notification->id_auction = $auction->id;
        $notification->id_bid = $bid->id;
        $notification->content = "A new bid of $" . number_format($bidAmount, 2) . " was placed on your auction: {$auction->title}.";
        $notification->save();

        return redirect()->back()->with('success', 'Bid placed successfully.');
    }

    public function destroy($id)
    {
        $bid = Bid::findOrFail($id);
        $bid->delete();
        return redirect()->back();
    }
}
