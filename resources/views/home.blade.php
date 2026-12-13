<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PapaPriza - Home</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <x-customer-nav />

    <main id="main-content" tabindex="-1">
        <section class="hero">
            <h1>Pizza for the family dinner.</h1>
            <p>Welcome to PapaPriza! Enjoy delicious pizza made for sharing with family and friends.</p>
            <a class="button" href="{{ url('/menu') }}">View Our Menu</a>
        </section>

        <section class="story">
            <h2>Our Story</h2>
            <p>PapaPriza is a family-friendly pizza restaurant where good food is meant to be shared.
            We believe that every meal is better when enjoyed together.</p>
        </section>
    </main>

    <x-customer-footer />
</body>
</html>
