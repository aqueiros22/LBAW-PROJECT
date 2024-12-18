<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auction;
use App\Models\Report;


class ReportController extends Controller
{

    public function create($id)
    {

        $auction = Auction::findOrFail($id);

        $reports = Report::where('id_auction', $id)->get();

        return view('pages.reports.create', compact('auction', 'reports'));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relationship to Auction
    public function auction()
    {
        return $this->belongsTo(Auction::class, 'id_auction');
    }

    public function show($id)
    {
        $auction = Auction::findOrFail($id);
        $reports = Report::where('id_auction', $auction->id)->orderBy('created_at', 'desc')->get();

        return view('reports.show', compact('auction', 'reports'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'id_auction' => 'required|exists:auction,id',
            'type_' => 'required|string|max:50',
            'description_' => 'required|string',
        ]);

        \App\Models\Report::create([
            'id_auction' => $request->id_auction,
            'id_user' => auth()->id(),
            'type_' => $request->type_,
            'description_' => $request->description_,
            'state_' => 'Waiting',
            'date_' => now(),
        ]);

        return redirect()->route('auctions.index')->with('success', 'Your report has been successfully submitted. Thank you for your feedback!');
    }
}

