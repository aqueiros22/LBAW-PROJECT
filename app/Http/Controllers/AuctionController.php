<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auction;
use App\Models\Category;

class AuctionController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->get('category_id');
        $search = $request->get('search');

        $query = Auction::query();

        if ($categoryId) {
            $query->whereHas('item', function ($q) use ($categoryId) {
                $q->where('id_category', $categoryId);
            });
        }

        if ($search) {
            $query->where('title', 'ILIKE', '%' . $search . '%');
        }

        $auctions = $query->with('user')->get();
        $categories = Category::all();

        return view('pages.auctions.index', compact('auctions', 'categories', 'categoryId'));
    }



    public function show($id)
    {
        $auction = Auction::with('user')->findOrFail($id);
        return view('pages.auctions.show', compact('auction'));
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