<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;

class BidController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'id_auction' => 'required|exists:auction,id',
        ]);

        $bid = new Bid();
        $bid->amount = $request->amount;
        $bid->id_user = auth()->id();
        $bid->id_auction = $request->id_auction;
        $bid->date_ = now();
        $bid->save();

        return redirect()->back()->with('success', 'Bid placed successfully.');
    }

    public function destroy($id)
    {
        $bid = Bid::findOrFail($id);
        $bid->delete();
        return redirect()->back();
    }
}