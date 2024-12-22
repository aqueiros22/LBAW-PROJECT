<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function create($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->route('profile.show', $user->id)
                             ->with('error', 'You cannot review your own profile.');
        }

        return view('pages.reviews.create', compact('user'));
    }
    // function to store the review
    public function store(Request $request, $id)
    {
        if(auth()->user()->isAdmin()){
            return redirect()->back()->withErrors('You cannot review an user as an admin.');
        }
        $request->validate([
            'content' => 'required|string|max:500',
            'rating' => 'required|integer|between:1,5',
        ]);

        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return redirect()->route('profile.show', $user->id)
                             ->with('error', 'You cannot review your own profile.');
        }

        Review::create([
            'id_user' => $user->id,
            'id_reviewer' => Auth::id(),
            'content' => $request->input('content'),
            'rating' => $request->input('rating'),
        ]);

        return redirect()->route('profile.show', $user->id)
                         ->with('success', 'Review submitted successfully.');
    }
}
