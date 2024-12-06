<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Auction;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Other methods...

    public function destroy($id)
    {
        // Find the user
        $user = User::findOrFail($id);

        DB::table('registered_user')->where('id_user', $id)->delete();
        // Delete the user
        $user->delete();

        // Redirect back with a success message
        return redirect()->route('auctions.index')->with('success', 'User deleted successfully.');
    }
}