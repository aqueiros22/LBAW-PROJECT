<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Watchlist;

class WatchlistController extends Controller
{
    public function index()
    {
        $watchlists = Watchlist::all();
        return view('watchlists.index', compact('watchlists'));
    }

    public function store(Request $request)
    {
        $watchlist = Watchlist::create($request->all());
        return redirect()->back();
    }

    public function destroy($id)
    {
        $watchlist = Watchlist::findOrFail($id);
        $watchlist->delete();
        return redirect()->back();
    }
}