<!DOCTYPE html>
<html lang="EN-US">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <title>{{ config('app.name', 'QuickHammer') }}</title>
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <!-- Styles -->
    <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
    <link href="{{ url('css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script type="text/javascript" src="{{ url('js/app.js') }}" defer></script>
</head>
<body>
    <main>
        <header>
            <h1 class="site-name"><a href="{{ url('/auctions') }}">QuickHammer</a></h1>
            @if (Auth::check())
                <div class="user-info">
                    @if (Auth::user()->isAdmin()) 
                        <a class="button" href="{{ route('admin.users.index') }}">Admin Panel</a>
                    @else 
                        <p class="balance">Balance: ${{ number_format(Auth::user()->balance, 2) }}</p>
                    @endif
                    <button class="bell-button notification-toggle">
                        <i class="material-icons">notifications</i>
                        @if($notifications->count() > 0)
                            <span class="badge" id="notification-count">{{ $notifications->count() }}</span>
                        @endif
                    </button>
                    <div id="notification-menu" class="dropdown-menu hidden">
                        @if($notifications->count() > 0)
                        <ul id="notification-list">
                            @foreach($notifications as $notification)
                                <li id="notification-{{ $notification->id }}">
                                    @if($notification->id_auction)
                                        <a href="{{ route('auction.show', ['id' => $notification->id_auction]) }}">
                                            {{ $notification->content }}
                                        </a>
                                    @elseif($notification->id_user)
                                        <a href="{{ route('profile.show', ['id' => $notification->id_user]) }}">
                                            {{ $notification->content }}
                                        </a>
                                    @else
                                        <a>{{ $notification->content }}</a>
                                    @endif

                                    <form action="{{ route('notifications.markRead', $notification->id) }}" method="POST" class="inline-form">
                                        @csrf
                                        <a href="#" onclick="this.closest('form').submit();" class="mark-read-link">Mark as Read</a>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                            
                            <form action="{{ route('notifications.markAllRead') }}" method="POST" class="inline-form">
                                @csrf
                                <a href="#" onclick="this.closest('form').submit();" class="mark-all-read-link">Mark All as Read</a>
                            </form>
                        @else
                            <p id="no-notifications">No new notifications</p>
                        @endif
                    </div>
                    

                    <a class="button logout-button" href="{{ url('/logout') }}">Logout</a>
                    <a class="button" href="{{ route('profile.show', ['id' => Auth::user()->id]) }}">{{ Auth::user()->name }}</a>
                </div>
            @endif
        </header>

        <section id="content">
            @yield('content')
        </section>
        @include('layouts.footer')
    </main>
</body>
</html>
