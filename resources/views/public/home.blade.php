<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MyFoodshare connects restaurants with local NGOs to share surplus food and coordinate verified pickups.">
    <title>MyFoodshare | Share surplus food</title>
    @include('partials.foodshare-style')
</head>
<body class="mf-site">
    <a class="mf-skip" href="#main">Skip to content</a>
    @php($customLogoUrl = \App\Helpers\LogoHelper::getLogoUrl())
    <header class="mf-header">
        <div class="mf-wrap mf-nav">
            <a class="mf-wordmark" href="{{ route('home') }}">
                @if($customLogoUrl)
                    <img src="{{ $customLogoUrl }}" alt="" width="36" height="36">
                @else
                    <span class="mf-wordmark-mark" aria-hidden="true"></span>
                @endif
                MyFoodshare
            </a>
            <nav class="mf-nav-links" aria-label="Main navigation">
                <a href="#how-it-works">How it works</a>
                <a href="#partners">Partners</a>
                <a href="#impact">Impact</a>
            </nav>
            <div class="mf-nav-actions">
                <a class="mf-nav-register" href="{{ route('register') }}">Register</a>
                <a class="mf-button mf-button-outline" href="{{ route('login') }}">Log in</a>
                <details class="mf-mobile-nav">
                    <summary aria-label="Main menu">
                        <span></span><span></span><span></span>
                    </summary>
                    <nav aria-label="Mobile navigation">
                        <a href="#how-it-works">How it works</a>
                        <a href="#partners">Partners</a>
                        <a href="#impact">Impact</a>
                        <a href="{{ route('register') }}">Register</a>
                    </nav>
                </details>
            </div>
        </div>
    </header>

    <main id="main">
        <section class="mf-hero" aria-labelledby="hero-title">
            <div class="mf-wrap mf-hero-grid">
                <div class="mf-hero-copy">
                    <h1 id="hero-title"><span>Share the</span> <span>surplus.</span></h1>
                    <p>A food rescue platform connecting restaurants with local NGOs and community organisations.</p>
                    <details class="mf-join">
                        <summary class="mf-button mf-button-dark">Join MyFoodshare <span class="mf-chevron" aria-hidden="true"></span></summary>
                        <div class="mf-join-options">
                            <a href="{{ route('register.restaurant') }}">Restaurant partner <span aria-hidden="true">↗</span></a>
                            <a href="{{ route('register.recipient') }}">NGO or recipient <span aria-hidden="true">↗</span></a>
                        </div>
                    </details>
                </div>
                <figure class="mf-hero-image">
                    <img src="{{ asset('images/foodshare/handoff.webp') }}" alt="Hands passing a boxed meal across a restaurant counter" width="1440" height="960" fetchpriority="high">
                </figure>
            </div>
        </section>

        <section id="how-it-works" class="mf-work" aria-labelledby="work-title">
            <div class="mf-wrap mf-work-grid">
                <div class="mf-work-intro">
                    <h2 id="work-title" data-mf-reveal>How it works</h2>
                    <img src="{{ asset('images/foodshare/packing.webp') }}" alt="Portioned meals ready to be collected" width="960" height="640" loading="lazy" data-mf-reveal>
                </div>
                <ol class="mf-steps">
                    <li data-mf-reveal>
                        <h3>List surplus food</h3>
                        <p>Restaurants post what’s available, with quantities, expiry dates and pickup details.</p>
                    </li>
                    <li data-mf-reveal>
                        <h3>Find a match</h3>
                        <p>Verified recipients browse donations and request food that meets their community’s needs.</p>
                    </li>
                    <li data-mf-reveal>
                        <h3>Collect and verify</h3>
                        <p>Partners arrange pickup and confirm the handoff with a QR code.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section id="partners" class="mf-partners" aria-labelledby="partners-title">
            <img class="mf-partners-photo" src="{{ asset('images/foodshare/collection.webp') }}" alt="Volunteers carrying boxed food into a community centre" width="1200" height="800" loading="lazy">
            <div class="mf-wrap mf-partners-inner">
                <h2 id="partners-title" data-mf-reveal>Partner portals</h2>
                <div class="mf-portal-choices">
                    <article data-mf-reveal>
                        <h3>Restaurant partner</h3>
                        <p>List surplus food, manage requests and coordinate pickups from your restaurant dashboard.</p>
                        <a class="mf-inline-link" href="{{ route('register.restaurant') }}">Register a restaurant <span aria-hidden="true">↗</span></a>
                    </article>
                    <article data-mf-reveal>
                        <h3>NGO or recipient</h3>
                        <p>Find available donations, schedule collections and track the food your organisation receives.</p>
                        <a class="mf-inline-link" href="{{ route('register.recipient') }}">Register as a recipient <span aria-hidden="true">↗</span></a>
                    </article>
                </div>
            </div>
        </section>

        <section id="impact" class="mf-impact" aria-labelledby="impact-title">
            <div class="mf-wrap">
                <h2 id="impact-title" data-mf-reveal>Our collective impact</h2>
                <dl class="mf-figures">
                    <div data-mf-reveal><dt>Food rescued</dt><dd>2.5 t</dd></div>
                    <div data-mf-reveal><dt>Partner restaurants</dt><dd>150+</dd></div>
                    <div data-mf-reveal><dt>Active recipients</dt><dd>85</dd></div>
                    <div data-mf-reveal><dt>Costs saved</dt><dd>RM40k</dd></div>
                </dl>
            </div>
        </section>
    </main>

    <footer class="mf-footer">
        <div class="mf-wrap mf-footer-grid">
            <img src="{{ asset('images/foodshare/ready.webp') }}" alt="Kraft meal boxes being packed for collection" width="960" height="640" loading="lazy" data-mf-reveal>
            <div class="mf-footer-copy">
                <a class="mf-wordmark" href="{{ route('home') }}">MyFoodshare</a>
                <p>Already part of MyFoodshare?</p>
                <a class="mf-inline-link" href="{{ route('login') }}">Log in to your portal <span aria-hidden="true">↗</span></a>
                <nav aria-label="Footer">
                    <a href="#how-it-works">How it works</a>
                    <a href="#partners">Partners</a>
                    <a href="#impact">Impact</a>
                </nav>
                <small>&copy; {{ now()->year }} MyFoodshare</small>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/foodshare-home.js') }}" defer></script>
</body>
</html>
