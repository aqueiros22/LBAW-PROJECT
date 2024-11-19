<?php
namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Auction;
use App\Models\Bid;
use App\Models\Review;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\Watchlist;
use App\Models\Category;
use App\Models\Item;
use App\Models\Report;
use App\Models\Image;
use App\Models\AuctionBidUser;
use App\Models\AuctionWatchlistUser;
use App\Policies\AuctionPolicy;
use App\Policies\BidPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\WatchlistPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\ItemPolicy;
use App\Policies\ReportPolicy;
use App\Policies\ImagePolicy;
use App\Policies\AuctionBidUserPolicy;
use App\Policies\AuctionWatchlistUserPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Auction::class => AuctionPolicy::class,
        Bid::class => BidPolicy::class,
        Review::class => ReviewPolicy::class,
        Notification::class => NotificationPolicy::class,
        Transaction::class => TransactionPolicy::class,
        Watchlist::class => WatchlistPolicy::class,
        Category::class => CategoryPolicy::class,
        Item::class => ItemPolicy::class,
        Report::class => ReportPolicy::class,
        Image::class => ImagePolicy::class,
        AuctionBidUser::class => AuctionBidUserPolicy::class,
        AuctionWatchlistUser::class => AuctionWatchlistUserPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}