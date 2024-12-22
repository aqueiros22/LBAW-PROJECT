<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auction;
use App\Models\Category;
use App\Models\Item;
use App\Models\Notification;
use App\Models\Favourite;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\FileController; 
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AuctionController extends Controller
{
    // function to display all auctions and filter them by category and search
    public function index(Request $request)
    {
        $categoryId = $request->get('category_id');
        $search = $request->input('search');

        $query = Auction::query();

        if ($categoryId) {
            $query->whereHas('item', function ($q) use ($categoryId) {
                $q->where('id_category', $categoryId);
            });
        }

        if ($search) {
            $searchTerms = explode(' ', $search);
            foreach ($searchTerms as $term) {
                $query->where('title', 'ILIKE', '%' . $term . '%');
            }
        }
        // Sort by price or end date
        if ($request->filled('sort_by')) {
            switch ($request->sort_by) {
                case 'price_asc':
                    $query->leftJoin('bid', 'auction.id', '=', 'bid.id_auction')
                          ->select('auction.*', DB::raw('COALESCE(MAX(bid.amount), auction.reserveprice) as price'))
                          ->groupBy('auction.id')
                          ->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->leftJoin('bid', 'auction.id', '=', 'bid.id_auction')
                          ->select('auction.*', DB::raw('COALESCE(MAX(bid.amount), auction.reserveprice) as price'))
                          ->groupBy('auction.id')
                          ->orderBy('price', 'desc');
                    break;
                case 'enddate_asc':
                    $query->orderBy('enddate', 'asc');
                    break;
                case 'enddate_desc':
                    $query->orderBy('enddate', 'desc');
                    break;
            }
        }


        $auctions = $query->with('user')
        ->where('status_', 'active')
        ->where('startdate', '<=', now())
        ->get();
    
        $categories = Category::all();
        foreach ($auctions as $auction) {
            if ($auction->status_ === 'active' && Carbon::now()->greaterThanOrEqualTo($auction->enddate)) {
                $auction->update(['status_' => 'ended']);
            }
        }
        if ($request->ajax()) {
            return view('partials.auction_list', compact('auctions'))->render();
        }
        
        return view('pages.auctions.index', compact('auctions', 'categories', 'search', 'categoryId'));
    }


    // function to display a single auction
    public function show($id)
    {
        $auction = Auction::with('bids.user')->findOrFail($id);
        $now = Carbon::now();

        if ($auction->status_ === 'active' && $now->greaterThanOrEqualTo($auction->enddate)) {
            $auction->update(['status_' => 'ended']);
        }

        if ($now->lessThan($auction->startdate)) {
            $auction->status_ = 'not_started';
        }

        $highestBid = $auction->bids()->orderBy('amount', 'desc')->first();
        $userHighestBid = $auction->bids()->where('id_user', auth()->id())->orderBy('amount', 'desc')->first();
        $auctionEnded = Carbon::now()->greaterThan($auction->enddate);
        $wonAuction = $auctionEnded && $auction->bids()
            ->where('id_user', auth()->id())
            ->where('amount', $auction->bids->max('amount'))
            ->exists();
        $addressProvided = Auction::where('id', $id)->whereNotNull('address_')->exists();
        return view('pages.auctions.show', compact('auction', 'highestBid', 'userHighestBid', 'wonAuction', 'addressProvided'));
    }

    public function storeAddress(Request $request, $id)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => ['required', 'regex:/^\d{4}-\d{3}$/'],
        ]);

        $auction = Auction::findOrFail($id);
        $user = Auth::user();

        $auction->update([
            'address_' => $request->address,
            'city' => $request->city,
            'country' => $request->country,
            'postal_code' => $request->postal_code,
        ]);

        return redirect()->route('auction.show', $auction->id)->with('success', 'Address saved successfully.');
    }

    public function bidHistory($id)
    {
        $auction = Auction::with('bids.user')->findOrFail($id);
        return view('pages.auctions.bid_history', compact('auction'));
    }
    public function create()
    {
        $categories = Category::all();
        return view('pages.auctions.create', compact('categories'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'reserveprice' => 'required|numeric|min:0',
            'description_' => 'required|string',
            'category_id' => 'required|exists:category,id',
            'startdate' => 'required',
            'enddate' => 'required|after:now|after:startdate',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $auction = new Auction();
        $auction->title = $request->title;
        $auction->reserveprice = $request->reserveprice;
        $auction->description_ = $request->description_;
        $auction->status_ = 'active';
        $auction->suspend_ = false;
        $auction->startdate = $request->startdate;
        $auction->enddate = $request->enddate;
        $auction->id_user = auth()->id();

        if ($request->hasFile('file')) {
            $path = FileController::uploadauction($request);
            $auction->auction_image = $path;
        }

        $auction->save();

        \Log::info("Auction Created - ID: {$auction->id}, End Date: {$auction->enddate}");

        $item = new Item();
        $item->id_category = $request->category_id;
        $item->id_auction = $auction->id;
        $item->save();

        return redirect()->route('auctions.index')->with('success', 'Auction created successfully.');
    }


    public function destroy($id){
        $auction = Auction::with('bids.user')->findOrFail($id);

            if ($auction->bids()->count() > 0) {
                return redirect()->back()->withErrors('Auction cannot be canceled because it has bids.');
            }

            
            if ($auction->id_user !== auth()->id() && !auth()->user()->isAdmin()) {
                abort(403, 'Unauthorized action.');
            }            
        
        // Notify the owner
        Notification::create([
            'id_user' => $auction->id_user,
            'content' => "Auction '{$auction->title}' has been canceled!",
            'date_' => now(),
            'done' => false,
        ]);

        // Notify users who favorited the auction
        $favouritedUsers = Favourite::where('auction_id', $id)->pluck('user_id');
        foreach ($favouritedUsers as $userId) {
            Notification::create([
                'id_user' => $userId,
                'content' => "The auction '{$auction->title}' that you favorited has been canceled.",
                'date_' => now(),
                'done' => false,
            ]);
    }


    // Delete the auction
    $auction->delete();

    return redirect()->route('auctions.index')->with('success', 'Auction canceled successfully.');
}





    public function edit($id)
    {
        $auction = Auction::with('item')->findOrFail($id);

        if ($auction->id_user !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
    

        // Ensure dates are DateTime objects
        $auction->startdate = new \DateTime($auction->startdate);
        $auction->enddate = new \DateTime($auction->enddate);

        $categories = Category::all();
        
        return view('pages.auctions.edit', compact('auction', 'categories'));
    }
    // function to update an auction details and image
    public function update(Request $request, $id)
    {
        $auction = Auction::findOrFail($id);

        if ($auction->id_user !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        if (Carbon::parse($auction->enddate)->isPast()) {
            return redirect()->back()->withErrors('The auction has already ended and cannot be updated.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'reserveprice' => 'required|numeric|min:0',
            'description_' => 'required|string',
            'category_id' => 'required|exists:category,id',
            'startdate' => 'required|date',
            'enddate' => 'required|date|after:startdate',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if (Carbon::parse($auction->startdate)->isPast()) {
            if (Carbon::parse($request->startdate)->ne(Carbon::parse($auction->startdate))) {
                return redirect()->back()->withErrors('The start date cannot be changed once the auction has started.');
            }
        }


        if (Carbon::parse($request->enddate)->lt(Carbon::parse($auction->enddate))) {
            return redirect()->back()->withErrors('The end date cannot be moved earlier. It can only be delayed.');
        }

        $auction->title = $request->title;
        $auction->reserveprice = $request->reserveprice;
        $auction->description_ = $request->description_;
        $auction->startdate = $request->startdate;
        $auction->enddate = $request->enddate;

        if ($request->hasFile('file')) {
            $path = FileController::uploadauction($request);
            $auction->auction_image = $path;
        }

        $auction->save();

        $item = $auction->item;
        $item->id_category = $request->category_id;
        $item->save();

        return redirect()->route('auctions.index')->with('success', 'Auction updated successfully.');
    }

    // function to pause or resume an auction 
    public function togglePause(Request $request, $id)
    {
        $auction = Auction::findOrFail($id);

        if ($auction->id_user !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        if ($auction->suspend_) {
            $pausedDuration = Carbon::now()->diffInSeconds(Carbon::parse($auction->pause_start));

            if ($pausedDuration > 48 * 3600) {
                return response()->json(['error' => 'Cannot resume. Pause duration exceeded 48 hours.'], 400);
            }

            $auction->update([
                'suspend_' => false,
                'status_' => 'active',
                'pause_start' => null,
                'enddate' => $auction->enddate->addSeconds($pausedDuration),
            ]);

            return response()->json(['success' => true, 'action' => 'resumed']);
        } else {
            $auction->update([
                'suspend_' => true,
                'status_' => 'paused',
                'pause_start' => now(),
            ]);

            return response()->json(['success' => true, 'action' => 'paused']);
        }
    }
}
