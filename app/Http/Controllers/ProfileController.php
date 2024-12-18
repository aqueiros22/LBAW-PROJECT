<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\FileController;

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
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() !== $user->id) {
            return redirect()->route('profile.show', $user->id)->withErrors('You are not authorized to delete this profile.');
        }

        $user->delete();

        return redirect()->route('auctions.index')->with('success', 'Your profile has been deleted.');
    }

}