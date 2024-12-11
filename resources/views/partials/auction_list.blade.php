@if ($auctions->isEmpty())
    <p>No auctions match your search criteria</p>
@else    
    <div id ="auction-results" class="columns is-multilin">
            @foreach ($auctions as $auction)
                <div class="column is-one-third">
                    <a href="{{ route('auction.show', $auction->id) }}">
                    <div class="auctions">
                        <a href="{{ route('auction.show', $auction->id) }}">
                        <div class="auctions-image">
                            <a href="{{ route('auction.show', $auction->id) }}">
                            @if ($auction->auction_image)
                            <img src="{{ asset($auction->auction_image) }}" alt="Auction Image" class="img-fluid">
                            @else
                                <img src="https://diario.e-leiloes.com.br/wp-content/uploads/2024/08/diferencas-entre-leilao-judicial-leilao-extrajudicial.jpg" alt="Placeholder Image" class="img-fluid">
                            @endif
                        </div>
                        <div class="auctions-content">
                            <div class="title-auctions">
                                <a href="{{ route('auction.show', $auction->id) }}">{{ $auction->title }}</a>
                            </div>
                            <p>{{ $auction->description_ }}</p>
                            @if ($auction->bids->isNotEmpty())
                                <p>Highest Bid: ${{ number_format($auction->bids->max('amount'), 2) }}</p>
                            @else
                                <p>Reserve Price: ${{ number_format($auction->reserveprice, 2) }}</p>
                            @endif
                            <p>End Date: {{ $auction->enddate }}</p>
                            <p>Created By: {{ $auction->user->name }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
    </div>
@endif
