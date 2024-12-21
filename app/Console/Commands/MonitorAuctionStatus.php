<?php
/*
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Auction;
use App\Models\Notification;
use App\Models\Bid;
use Illuminate\Support\Facades\Log;

class MonitorAuctionStatus extends Command
{
    protected $signature = 'auction:monitor';
    protected $description = 'Monitor auctions for specific events and notify users';

    public function handle()
    {
        $now = now();

        // Notify about auctions ending in the next 30 minutes
        $endingAuctions = Auction::where('enddate', '>', $now)
            ->where('enddate', '<=', $now->addMinutes(30))
            ->get();

        foreach ($endingAuctions as $auction) {
            Notification::create([
                'id_user' => $auction->id_user,
                'id_auction' => $auction->id,
                'content' => "Your auction '{$auction->title}' is ending in 30 minutes.",
                'done' => false,
            ]);

            foreach ($auction->bids as $bid) {
                Notification::create([
                    'id_user' => $bid->id_user,
                    'id_auction' => $auction->id,
                    'content' => "An auction you are participating in, '{$auction->title}', is ending in 30 minutes.",
                    'done' => false,
                ]);
            }
        }

        // Notify about ended auctions
        $endedAuctions = Auction::where('enddate', '<=', $now)
            ->where('status_', '!=', 'ended')
            ->get();

        foreach ($endedAuctions as $auction) {
            $auction->status_ = 'ended';
            $auction->save();

            // Notify owner
            Notification::create([
                'id_user' => $auction->id_user,
                'id_auction' => $auction->id,
                'content' => "Your auction '{$auction->title}' has ended.",
                'done' => false,
            ]);

            // Notify winner (if any)
            $winningBid = $auction->bids()->orderBy('amount', 'desc')->first();
            if ($winningBid) {
                Notification::create([
                    'id_user' => $winningBid->id_user,
                    'id_auction' => $auction->id,
                    'content' => "Congratulations! You won the auction '{$auction->title}'.",
                    'done' => false,
                ]);
            }
        }

        // Notify about canceled auctions
        $canceledAuctions = Auction::where('status_', 'canceled')->get();
        foreach ($canceledAuctions as $auction) {
            Notification::create([
                'id_user' => $auction->id_user,
                'id_auction' => $auction->id,
                'content' => "Your auction '{$auction->title}' has been canceled.",
                'done' => false,
            ]);

            foreach ($auction->bids as $bid) {
                Notification::create([
                    'id_user' => $bid->id_user,
                    'id_auction' => $auction->id,
                    'content' => "An auction you were participating in, '{$auction->title}', has been canceled.",
                    'done' => false,
                ]);
            }
        }

        Log::info('Auction monitoring completed.');
    }
}
*/