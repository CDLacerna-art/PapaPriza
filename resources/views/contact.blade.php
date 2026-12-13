<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact - PapaPriza</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <x-customer-nav />

    <main id="main-content" tabindex="-1">
        <section class="contact">
            <h1>Contact Us</h1>

            <form method="POST" action="{{ route('contact.submit') }}">
                @csrf

                @if (session('success'))
                    <div class="status-banner status-banner--success" role="status" aria-live="polite">
                        <span aria-hidden="true">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="status-banner status-banner--error" role="alert" aria-live="assertive">
                        <span aria-hidden="true">⚠</span>
                        <span>Please fix the errors highlighted below before submitting.</span>
                    </div>
                @endif

                <p class="form-required-note">
                    <span class="required-mark" aria-hidden="true">*</span> indicates a required field.
                </p>

                <label for="name">
                    Your Name <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    @error('name') aria-invalid="true" aria-describedby="error-name" @enderror
                    required
                >
                @error('name')
                    <p id="error-name" class="field-error">
                        <span aria-hidden="true">⚠</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror

                <label for="email">
                    Email Address <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    @error('email') aria-invalid="true" aria-describedby="error-email" @enderror
                    required
                >
                @error('email')
                    <p id="error-email" class="field-error">
                        <span aria-hidden="true">⚠</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror

                <label for="address">Delivery Address (Optional)</label>
                <input
                    type="text"
                    id="address"
                    name="address"
                    placeholder="Enter your delivery address"
                    value="{{ old('address') }}"
                    autocomplete="street-address"
                >

                <a
                    href="#"
                    id="mapLink"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="button"
                    style="margin-top: 0; margin-bottom: 20px;"
                >
                    Open Address in Google Maps
                </a>

                <label for="message">
                    Your Message <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Your message..."
                    @error('message') aria-invalid="true" aria-describedby="error-message" @enderror
                    required
                >{{ old('message', request('pizza') ? 'I would like to order ' . request('pizza') . '.' : '') }}</textarea>
                @error('message')
                    <p id="error-message" class="field-error">
                        <span aria-hidden="true">⚠</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror

                <button type="submit">
                    Send Message
                </button>
            </form>
        </section>
    </main>

    <x-customer-footer />

    <script>
        const addressInput = document.getElementById('address');
        const mapLink = document.getElementById('mapLink');

        addressInput.addEventListener('input', function () {
            const address = encodeURIComponent(addressInput.value);

            if (addressInput.value.trim() !== '') {
                mapLink.href = 'https://www.google.com/maps/search/?api=1&query=' + address;
            } else {
                mapLink.href = '#';
            }
        });

        // Move focus to the first invalid field if validation errors exist on reload
        const firstInvalid = document.querySelector('[aria-invalid="true"]');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    </script>
</body>
</html>
