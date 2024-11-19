<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;

class BidController extends Controller
{
    public function store(Request $request)
    {
        $bid = Bid::create($request->all());
        return redirect()->back();
    }

    public function destroy($id)
    {
        $bid = Bid::findOrFail($id);
        $bid->delete();
        return redirect()->back();
    }
}