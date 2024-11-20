<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auction;

class AuctionController extends Controller
{
    public function index()
    {
        $auctions = Auction::with('user')->get();
        return view('pages.auctions.index', compact('auctions'));
    }

    public function show($id)
    {
        $auction = Auction::findOrFail($id);
        return view('pages/auctions.show', compact('auction'));
    }

    public function store(Request $request)
    {
        $auction = Auction::create($request->all());
        return redirect()->route('auctions');
    }

    public function update(Request $request, $id)
    {
        $auction = Auction::findOrFail($id);
        $auction->update($request->all());
        return redirect()->route('auctions');
    }

    public function destroy($id)
    {
        $auction = Auction::findOrFail($id);
        $auction->delete();
        return redirect()->route('auctions');
    }
}