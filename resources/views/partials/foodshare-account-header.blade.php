<header class="mf-header">
    <div class="mf-wrap mf-nav">
        <a class="mf-wordmark" href="{{ route('home') }}">
            @php($customLogoUrl = \App\Helpers\LogoHelper::getLogoUrl())
            @if($customLogoUrl)
                <img src="{{ $customLogoUrl }}" alt="" width="36" height="36">
            @else
                <span class="mf-wordmark-mark" aria-hidden="true"></span>
            @endif
            MyFoodshare
        </a>
        @if(request()->routeIs('login'))
            <a class="mf-button mf-button-outline" href="{{ route('register') }}">Register</a>
        @else
            <a class="mf-button mf-button-outline" href="{{ route('login') }}">Log in</a>
        @endif
    </div>
</header>
