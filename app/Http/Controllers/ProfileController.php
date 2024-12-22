<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\FileController;
use App\Models\Auction;
use App\Models\Bid;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    // Function to show the user's profile
    public function show($id)
    {
        $user = User::with('appeals', 'auctions')->findOrFail($id);
        return view('pages.profile.show', compact('user'));
    }
    
    // Function to edit the user's profile
    public function edit($id)
    {
        $user = User::findOrFail($id);

        // Check if the authenticated user is the owner of the profile
        if (Auth::id() !== $user->id) {
            return redirect()->route('pages.profile.show', $user->id)->withErrors('You can only edit your own profile.');
        }

        return view('pages.profile.edit', compact('user'));
    }

    // Function to update the user profile
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Check if the authenticated user is the owner of the profile
        if (Auth::id() !== $user->id) {
            return redirect()->route('profile.show', $user->id)->withErrors('You can only edit your own profile.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
            'current_password' => 'nullable|string',
        ]);

        // Check if the current password is correct before updating the password
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors('The current password is incorrect.');
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;

        // Handle file upload for profile image
        if ($request->hasFile('file')) {
            $filePath = FileController::upload($request);
            $user->profile_image = $filePath;
        }

        // Update the password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile.show', $user->id)->with('success', 'Profile updated successfully.');
    }

    // Function to delete the user profile
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Check if the authenticated user is the owner of the profile
        if (Auth::id() !== $user->id) {
            return redirect()->route('profile.show', $user->id)->withErrors('You are not authorized to delete this profile.');
        }

        if ($user) {
            DB::transaction(function () use ($user) {
                // Block the user
                $user->is_blocked = true;
                $user->save();

                // Handle user's auctions
                $auctions = Auction::where('id_user', $user->id)->get();

                foreach ($auctions as $auction) {
                    // Refund the highest bidder if there is one
                    $highestBid = Bid::where('id_auction', $auction->id)->orderBy('amount', 'desc')->first();

                    if ($highestBid) {
                        $highestBidder = User::find($highestBid->id_user);
                        if ($highestBidder) {
                            $highestBidder->balance += $highestBid->amount;
                            $highestBidder->save();
                        }
                    }

                    // Delete all bids and the auction
                    Bid::where('id_auction', $auction->id)->delete();
                    $auction->delete();
                }
            });
        }

        // Delete the user
        $user->delete();

        return redirect()->route('auctions.index')->with('success', 'Your profile has been deleted.');
    }
}