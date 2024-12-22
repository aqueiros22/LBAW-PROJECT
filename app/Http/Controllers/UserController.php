<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Auction;
use Illuminate\Http\Request;
use App\Models\Bid;

class UserController extends Controller
{
    // Other methods...

    public function destroy($id)
    {
        // Find the user
        $user = User::findOrFail($id);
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

        DB::table('registered_user')->where('id_user', $id)->delete();
        // Delete the user
        $user->delete();

        // Redirect back with a success message
        return redirect()->route('auctions.index')->with('success', 'User deleted successfully.');
    }
}