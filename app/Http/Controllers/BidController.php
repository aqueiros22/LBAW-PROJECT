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

        // Check if the user's balance is sufficient
        if ($user->balance < $bidAmount) {
            return redirect()->back()->withErrors('You do not have enough balance to place this bid.');
        }

        // Check if the bid meets the reserve price
        if ($bidAmount < $auction->reserveprice) {
            return redirect()->back()->withErrors('Your bid must be higher than the reserve price.');
        }

        // Check if the auction has ended
        if ($auction->enddate < now()) {
            if ($highestBid !== null){
                $winningBid = $auction->bids()->orderBy('amount', 'desc')->first();
                $notification = new Notification();
                $notification->id_user = $winningBid->id_user;
                $notification->id_auction = $auction->id;
                $notification->content = "Congratulations! You won auction '{$auction->title}'.";
                $notification->save();
            }
            // Inplement notifications here to tell all the bidders that the auction ended
            $targets = Bid::where('id_auction', $auction->id)->distinct('id_user')->pluck('id_user');
            $targets->push($auction->id_user);
            foreach ($targets as $targetId) {
                $notification = new Notification();
                $notification->id_user = $targetId;
                $notification->id_auction = $auction->id;
                $notification->content = "The auction '{$auction->title}' has ended.";
                $notification->save();
            }

            return redirect()->back()->withErrors('This auction has already ended.');
        }

        // Check if the bid is higher than the current highest bid
        $highestBid = Bid::where('id_auction', $request->id_auction)->orderBy('amount', 'desc')->first();
        if ($highestBid !== null && $bidAmount <= $highestBid->amount) {
            return redirect()->back()->withErrors('Your bid must be higher than the current highest bid.');
        }

        if ($highestBid !== null) {
            $previousHighestBidder = $highestBid->user;
        
            $previousHighestBidder->balance += $highestBid->amount;
            $previousHighestBidder->save();
        
            $notification = new Notification();
            $notification->id_user = $previousHighestBidder->id;
            $notification->id_auction = $auction->id;
            $notification->id_bid = $highestBid->id;
            $notification->content = "Your bid on auction '{$auction->title}' is no longer the highest.";
            $notification->save();
        }
        

        $timeRemaining = $auction->enddate->diffInMinutes(now());

        if ($timeRemaining <= 15) {
            $auction->enddate = $auction->enddate->addMinutes(30);
            $auction->save();
        } elseif ($timeRemaining <= 30) {
            $targets = Bid::where('id_auction', $auction->id)->distinct('id_user')->pluck('id_user');
            $targets->push($auction->id_user);
            foreach ($targets as $targetId) {
                $notification = new Notification();
                $notification->id_user = $targetId;
                $notification->id_auction = $auction->id;
                $notification->content = "The auction '{$auction->title}' is ending.";
                $notification->save();
            }
        }

        // Create the new bid
        $bid = new Bid();
        $bid->amount = $bidAmount;
        $bid->id_user = auth()->id();
        $bid->id_auction = $request->id_auction;
        $bid->date_ = now();
        $bid->save();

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


    public function destroy($id)
    {
        $bid = Bid::findOrFail($id);
        $bid->delete();
        return redirect()->back();
    }
}
