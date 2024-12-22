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
    public function show($id)
    {
        $user = User::with('appeals', 'auctions')->findOrFail($id);
        return view('pages.profile.show', compact('user'));
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() !== $user->id) {
            return redirect()->route('pages.profile.show', $user->id)->withErrors('You can only edit your own profile.');
        }

        return view('pages.profile.edit', compact('user'));
    }
    // function to update the user profile
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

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
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors('The current password is incorrect.');
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('file')) {
            $filePath = FileController::upload($request);
            $user->profile_image = $filePath;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }


        $user->save();

        return redirect()->route('profile.show', $user->id)->with('success', 'Profile updated successfully.');
    }
    // function to delete the user profile
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() !== $user->id) {
            return redirect()->route('profile.show', $user->id)->withErrors('You are not authorized to delete this profile.');
        }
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
        $user->delete();

        return redirect()->route('auctions.index')->with('success', 'Your profile has been deleted.');
    }

}