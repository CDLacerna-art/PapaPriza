<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse PapaPriza's pizza menu and place an order for a meal to share.">
    <title>PapaPriza - Home</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <x-customer-nav />

    <main id="main-content" tabindex="-1">
        <section class="hero">
            <picture class="hero-media" aria-hidden="true">
                <source
                    media="(max-width: 600px)"
                    type="image/webp"
                    srcset="{{ asset('Images/home-bg-768.webp') }} 768w, {{ asset('Images/home-bg-1200.webp') }} 1200w"
                    sizes="100vw"
                >
                <source
                    type="image/webp"
                    srcset="{{ asset('Images/home-bg-768.webp') }} 768w, {{ asset('Images/home-bg-1920.webp') }} 1920w"
                    sizes="100vw"
                >
                <img
                    src="{{ asset('Images/home-bg-1920.jpg') }}"
                    srcset="{{ asset('Images/home-bg-768.jpg') }} 768w, {{ asset('Images/home-bg-1200.jpg') }} 1200w, {{ asset('Images/home-bg-1920.jpg') }} 1920w"
                    sizes="100vw"
                    width="1920"
                    height="1280"
                    fetchpriority="high"
                    loading="eager"
                    decoding="async"
                    alt=""
                >
            </picture>
            <h1>Pizza for the family dinner.</h1>
            <p>Welcome to PapaPriza! Enjoy delicious pizza made for sharing with family and friends.</p>
            <a class="button" href="{{ url('/menu') }}">View Our Menu</a>
        </section>

        <section class="story">
            <h2>Our Story</h2>
            <p>PapaPriza is a family-friendly pizza restaurant where good food is meant to be shared.
            We believe that every meal is better when enjoyed together.</p>
        </section>

        @php
            $featuredMenuItems = collect(config('menu.items', []))
                ->where('category', 'Pizzas')
                ->take(3);
        @endphp

        <section class="featured-menu-section" aria-labelledby="featured-menu-heading">
            <h2 id="featured-menu-heading">Explore Our Pizzas</h2>
            <p class="featured-menu-intro">Take a look at pizzas from our current menu, then explore all available choices.</p>

            <div class="featured-menu-grid">
                @foreach ($featuredMenuItems as $product)
                    <article class="featured-menu-card">
                        @if (isset($product['image']))
                            <picture>
                                @if (! empty($product['image']['webp']))
                                    <source
                                        type="image/webp"
                                        srcset="{{ collect($product['image']['webp'])->map(fn ($source) => asset(explode(' ', $source)[0]).' '.explode(' ', $source)[1])->implode(', ') }}"
                                        sizes="(max-width: 480px) calc(100vw - 64px), (max-width: 768px) 44vw, 32vw"
                                    >
                                @endif
                                <img
                                    src="{{ asset($product['image']['src']) }}"
                                    @if (! empty($product['image']['jpeg']))
                                        srcset="{{ collect($product['image']['jpeg'])->map(fn ($source) => asset(explode(' ', $source)[0]).' '.explode(' ', $source)[1])->implode(', ') }}"
                                    @endif
                                    sizes="(max-width: 480px) calc(100vw - 64px), (max-width: 768px) 44vw, 32vw"
                                    width="{{ $product['image']['width'] }}"
                                    height="{{ $product['image']['height'] }}"
                                    loading="lazy"
                                    decoding="async"
                                    alt="{{ $product['image']['alt'] }}"
                                >
                            </picture>
                        @endif
                        <div class="featured-menu-card-content">
                            <h3>{{ $product['name'] }}</h3>
                            <p>{{ $product['description'] }}</p>
                            @if (is_numeric($product['price'] ?? null))
                                @php($featuredPrice = (float) $product['price'])
                                <p class="price">{{ config('menu.currency') }}{{ number_format($featuredPrice, floor($featuredPrice) === $featuredPrice ? 0 : 2) }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <a class="button featured-menu-cta" href="{{ url('/menu') }}">Explore the Full Menu</a>
        </section>
    </main>

    <x-customer-footer />
</body>
</html>
