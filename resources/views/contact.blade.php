<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact PapaPriza with a question about the menu or ordering. The current form is informational and does not send messages.">

    <title>Contact - PapaPriza</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <x-customer-nav />

    <main id="main-content" tabindex="-1">
        <section class="contact">
            <h1 id="contact-heading">Contact Us</h1>

            <form id="contactForm" method="POST" action="{{ route('contact.submit') }}">
                @csrf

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

                <button id="contactFormSubmit" type="submit">
                    Submit Contact Form
                </button>
            </form>

            @if (session('contact_demo_disclosure'))
                <dialog
                    id="contactDemoDisclosure"
                    class="contact-disclosure"
                    aria-labelledby="contactDemoDisclosureTitle"
                    aria-describedby="contactDemoDisclosureMessage"
                    tabindex="-1"
                >
                    <div class="contact-disclosure-content">
                        <h2 id="contactDemoDisclosureTitle">Demonstration Form</h2>
                        <p id="contactDemoDisclosureMessage">
                            This is a demonstration form. Your message has not been sent or stored.
                        </p>
                        <button id="closeContactDisclosure" type="button" autofocus>Close</button>
                    </div>
                </dialog>
                <noscript>
                    <p class="contact-disclosure-noscript" role="alert">
                        This is a demonstration form. Your message has not been sent or stored.
                    </p>
                </noscript>
            @endif
        </section>
    </main>

    <x-customer-footer />

    <script>
        const addressInput = document.getElementById('address');
        const mapLink = document.getElementById('mapLink');
        const contactDisclosureDialog = document.getElementById('contactDemoDisclosure');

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

        if (contactDisclosureDialog) {
            const closeButton = document.getElementById('closeContactDisclosure');
            const submitButton = document.getElementById('contactFormSubmit');
            const supportsNativeModal = typeof contactDisclosureDialog.showModal === 'function';

            const closeDisclosure = function () {
                if (supportsNativeModal && contactDisclosureDialog.open) {
                    contactDisclosureDialog.close();
                } else {
                    contactDisclosureDialog.removeAttribute('open');
                    submitButton?.focus({ preventScroll: true });
                }
            };

            if (supportsNativeModal) {
                contactDisclosureDialog.showModal();
            } else {
                contactDisclosureDialog.setAttribute('open', '');
            }

            closeButton?.focus();
            closeButton?.addEventListener('click', closeDisclosure);

            if (!supportsNativeModal) {
                contactDisclosureDialog.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        closeDisclosure();
                    }
                });
            }

            contactDisclosureDialog.addEventListener('close', function () {
                submitButton?.focus({ preventScroll: true });
            });
        }
    </script>
</body>
</html>
