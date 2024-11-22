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


    public function create()
    {
        return view('pages.auctions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'reserveprice' => 'required|numeric|min:0',
            'description_' => 'required|string',
            'startdate' => 'required|date',
            'enddate' => 'required|date|after:startdate',
            'auction_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $auction = new Auction();
        $auction->title = $request->title;
        $auction->reserveprice = $request->reserveprice;
        $auction->description_ = $request->description_;
        $auction->status_ = 'active'; // Default status for a new auction
        $auction->suspend_ = false;   // Default suspended status
        $auction->startdate = $request->startdate;
        $auction->enddate = $request->enddate;
        $auction->id_user = auth()->id();

        if ($request->hasFile('auction_image')) {
            $path = $request->file('auction_image')->store('auction_images', 'public');
            $auction->auction_image = $path;
        }

        $auction->save();

        return redirect()->route('auctions.index')->with('success', 'Auction created successfully.');
    }
}
