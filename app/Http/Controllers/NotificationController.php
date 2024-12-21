<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\Auction;
use Illuminate\Support\Carbon;

class NotificationController extends Controller
{
    public function notifyEndingAuctions()
    {
        $now = Carbon::now();
        $endingThreshold = $now->clone()->addMinutes(15);

        $auctions = Auction::where('enddate', '<=', $endingThreshold->toDateTimeString())
                        ->where('enddate', '>', $now->toDateTimeString())
                        ->where('notified_ending', false)
                        ->get();

        foreach ($auctions as $auction) {
            Notification::create([
                'id_user' => $auction->id_user,
                'id_auction' => $auction->id,
                'content' => "Auction '{$auction->title}' is ending soon! Go check it out!",
                'date_' => now(),
                'done' => false,
            ]);

            // Mark auction as notified
            $auction->notified_ending = true;
            $auction->save();
        }

        return redirect()->back()->with('success', 'Ending auction notifications have been sent.');
    }

    public function notifyEndedAuctions()
    {
        $now = Carbon::now();

        // Fetch auctions that have ended but not yet notified
        $endedAuctions = Auction::where('enddate', '<=', $now->toDateTimeString())
                            ->where('notified_ended', false)
                            ->get();

        foreach ($endedAuctions as $auction) {
            Notification::create([
                'id_user' => $auction->id_user,
                'id_auction' => $auction->id,
                'content' => "Auction '{$auction->title}' has ended. Go check it out!",
                'date_' => now(),
                'done' => false,
            ]);

            // Mark auction as notified for ending
            $auction->notified_ended = true;
            $auction->save();
        }

        return redirect()->back()->with('success', 'Ended auction notifications have been sent.');
    }

    public function index()
    {
        $notifications = Notification::where('id_user', Auth::id())
            ->where('done', false)
            ->orderBy('date_', 'desc')
            ->get();

        return response()->json($notifications);
    }

    public function markRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('id_user', Auth::id())
            ->first();

        if ($notification) {
            $notification->done = true;
            $notification->save();
        }

        return redirect()->back();
    }

    public function markAllRead()
    {
        Notification::where('id_user', Auth::id())
            ->update(['done' => true]);

            return redirect()->back();
    }


}
