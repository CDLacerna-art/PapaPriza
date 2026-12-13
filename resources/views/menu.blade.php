<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore PapaPriza's pizza and beverage menu, available prices, and ordering options.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Menu - PapaPriza</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite('resources/js/app.js')

    <style>
        /* ORDER MODAL */
        .order-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.58);
            justify-content: center;
            align-items: center;
            padding: 16px;
        }

        .order-modal-content {
            position: relative;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            background-color: #ffffff;
            padding: 36px;
            border-radius: 22px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
        }

        .order-modal-content h2 {
            margin-top: 0;
            margin-bottom: 10px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 34px;
            color: #a83f68;
            text-align: center;
        }

        .selected-pizza {
            text-align: center;
            margin-bottom: 20px;
            color: #4a3038;
            font-size: 16px;
        }

        .selected-pizza strong {
            color: #a83f68;
        }

        .close-modal {
            position: absolute;
            top: 12px;
            right: 14px;
            min-width: 44px;
            min-height: 44px;
            border: 1px solid transparent;
            border-radius: 50%;
            background: transparent;
            font-size: 28px;
            line-height: 1;
            color: #4a3038;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .close-modal:hover {
            background-color: #fff5f8;
            color: #a83f68;
        }

        .order-form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #4a3038;
            font-size: 16px;
        }

        .order-form input,
        .order-form textarea {
            width: 100%;
            padding: 12px 15px;
            min-height: 46px;
            margin-bottom: 16px;
            border: 1px solid #b57b91;
            border-radius: 10px;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
            color: #4a3038;
            background-color: #ffffff;
        }

        .order-form input[aria-invalid="true"],
        .order-form textarea[aria-invalid="true"] {
            border: 2px solid #b42318;
        }

        .order-form textarea {
            min-height: 110px;
            resize: vertical;
        }

        .order-form button[type="submit"] {
            width: 100%;
            border: none;
            cursor: pointer;
            padding: 14px 30px;
            min-height: 48px;
            background-color: #a83f68;
            color: #ffffff;
            border-radius: 30px;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.2s ease;
        }

        .order-form button[type="submit"]:hover:not(:disabled) {
            background-color: #8f3257;
        }

        .order-form button[type="submit"]:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .map-button {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            margin-top: -4px;
            margin-bottom: 16px;
            padding: 10px 18px;
            background-color: #f3d5df;
            color: #4a3038;
            text-decoration: none;
            border-radius: 22px;
            font-size: 15px;
            font-weight: 600;
            transition: background-color 0.2s ease;
        }

        .map-button:hover {
            background-color: #eab9c9;
        }

        .menu-status-container {
            width: 100%;
            max-width: 1040px;
            margin: 24px auto 0;
            padding: 0 20px;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 600px) {
            .order-modal-content {
                padding: 28px 18px;
            }

            .order-modal-content h2 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <x-customer-nav />

    <main id="main-content" tabindex="-1">
        <!-- MENU HEADER -->
        <section class="title">
            <h1>Our Menu</h1>
            <p>Explore PapaPriza pizzas and beverages.</p>
        </section>

        @php
            $menuCategories = collect(config('menu.items', []))->groupBy('category');
        @endphp

        <nav class="menu-category-nav" aria-label="Menu categories">
            @foreach ($menuCategories as $category => $products)
                <a href="#menu-category-{{ \Illuminate\Support\Str::slug($category) }}">{{ $category }}</a>
            @endforeach
        </nav>

        <!-- INLINE ORDER FEEDBACK BANNER (replaces alert() on success) -->
        <div class="menu-status-container">
            <div
                id="menuOrderStatus"
                class="status-banner status-banner--success hidden"
                role="status"
                aria-live="polite"
            >
                <span aria-hidden="true">✓</span>
                <span id="menuOrderStatusText"></span>
            </div>
        </div>

        <!-- MENU -->
        @foreach ($menuCategories as $category => $products)
            <section class="menu-category-section" aria-labelledby="menu-category-{{ \Illuminate\Support\Str::slug($category) }}">
                <h2 class="menu-category-heading" id="menu-category-{{ \Illuminate\Support\Str::slug($category) }}">{{ $category }}</h2>
                <div class="menu" aria-label="{{ $category }} menu">
                    @foreach ($products as $product)
                        <article class="food">
                            <div>
                                @if (isset($product['image']))
                                    <div class="food-image {{ $product['category'] === 'Beverages' ? 'food-image--contain' : '' }}">
                                        <picture>
                                            @if (! empty($product['image']['webp']))
                                                <source type="image/webp" srcset="{{ collect($product['image']['webp'])->map(fn ($source) => asset(explode(' ', $source)[0]).' '.explode(' ', $source)[1])->implode(', ') }}" sizes="{{ $product['image']['sizes'] }}">
                                            @endif
                                            <img
                                                src="{{ asset($product['image']['src']) }}"
                                                @if (! empty($product['image']['jpeg']))
                                                    srcset="{{ collect($product['image']['jpeg'])->map(fn ($source) => asset(explode(' ', $source)[0]).' '.explode(' ', $source)[1])->implode(', ') }}"
                                                @endif
                                                sizes="{{ $product['image']['sizes'] }}"
                                                width="{{ $product['image']['width'] }}"
                                                height="{{ $product['image']['height'] }}"
                                                loading="{{ $loop->parent->first && $loop->index < 3 ? 'eager' : 'lazy' }}"
                                                decoding="async"
                                                data-product-image
                                                alt="{{ $product['image']['alt'] }}"
                                            >
                                        </picture>
                                        @if (! empty($product['image']['fallbackIcon']))
                                            <span class="food-image-fallback" aria-hidden="true">{{ $product['image']['fallbackIcon'] }}</span>
                                        @endif
                                    </div>
                                @else
                                    <div class="food-image beverage-illustration" aria-hidden="true">{{ $product['icon'] }}</div>
                                @endif

                                <h2>{{ $product['name'] }}</h2>
                                <p>{{ $product['description'] }}</p>
                            </div>

                            <div>
                                @if (is_numeric($product['price'] ?? null))
                                    @php($price = (float) $product['price'])
                                    <p class="price">{{ config('menu.currency') }}{{ number_format($price, floor($price) === $price ? 0 : 2) }}</p>
                                @endif

                                @if (($product['orderable'] ?? false) === true && is_numeric($product['price'] ?? null) && (float) $product['price'] > 0)
                                    <button
                                        class="button"
                                        type="button"
                                        data-order-product="{{ $product['name'] }}"
                                        data-order-price="{{ config('menu.currency').number_format((float) $product['price'], floor((float) $product['price']) === (float) $product['price'] ? 0 : 2) }}"
                                    >
                                        Order Now
                                    </button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </main>

    <!-- ORDER MODAL -->
    <div
        class="order-modal"
        id="orderModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="orderModalTitle"
        aria-hidden="true"
    >
        <div class="order-modal-content">
            <button
                id="closeOrderModalBtn"
                class="close-modal"
                type="button"
                aria-label="Close order dialog"
                onclick="closeOrderModal()"
            >
                &times;
            </button>

            <h2 id="orderModalTitle">Place an Order</h2>

            <p class="selected-pizza">
                Selected Item:
                <strong id="selectedPizza">Pizza</strong>
                -
                <strong id="selectedPrice">₱0</strong>
            </p>

            <div
                id="orderModalStatus"
                class="status-banner status-banner--error hidden"
                role="alert"
                aria-live="assertive"
            >
                <span aria-hidden="true">⚠</span>
                <span id="orderModalStatusText"></span>
            </div>

            <p class="form-required-note">
                <span class="required-mark" aria-hidden="true">*</span> indicates a required field.
            </p>

            <form
                id="orderModalForm"
                class="order-form"
                method="POST"
                action="{{ route('orders.store') }}"
                onsubmit="submitOrder(event)"
            >
                @csrf
                <input type="hidden" name="pizza_name" id="pizzaNameInput">
                <input type="hidden" name="pizza_price" id="pizzaPriceInput">

                <label for="orderName">
                    Your Name <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    id="orderName"
                    name="name"
                    placeholder="Enter your name"
                    autocomplete="name"
                    required
                >

                <label for="orderEmail">
                    Email Address <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="email"
                    id="orderEmail"
                    name="email"
                    placeholder="Enter your email"
                    autocomplete="email"
                    required
                >

                <label for="orderAddress">
                    Delivery Address <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    id="orderAddress"
                    name="address"
                    placeholder="Enter your delivery address"
                    autocomplete="street-address"
                    required
                >

                <a
                    href="#"
                    id="mapLink"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="map-button"
                >
                    Open Address in Google Maps
                </a>

                <label for="orderMessage">
                    Your Message (Optional)
                </label>
                <textarea
                    id="orderMessage"
                    name="message"
                    placeholder="Special instructions or notes..."
                ></textarea>

                <button type="submit" id="orderSubmitBtn">
                    Send Order
                </button>
            </form>
        </div>
    </div>

    <x-customer-footer />

    <!-- JAVASCRIPT -->
    <script>
        let lastOrderTrigger = null;
        let orderSubmitting = false;

        document.querySelectorAll('[data-order-product]').forEach(function (button) {
            button.addEventListener('click', function () {
                openOrderModal(button.dataset.orderProduct, button.dataset.orderPrice, button);
            });
        });

        document.querySelectorAll('[data-product-image]').forEach(function (image) {
            image.addEventListener('error', function () {
                image.closest('.food-image')?.classList.add('image-failed');
            }, { once: true });
        });

        function setBackgroundInert(isInert) {
            const selectors = ['.site-header', '#main-content', '.site-footer', '#menu-assistant'];
            selectors.forEach(function (selector) {
                const el = document.querySelector(selector);
                if (el) {
                    el.inert = isInert;
                }
            });
        }

        function getModalFocusableElements() {
            const modal = document.getElementById('orderModal');
            return Array.from(
                modal.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )
            ).filter(function (el) {
                return el.offsetParent !== null;
            });
        }

        function handleModalKeydown(event) {
            const modal = document.getElementById('orderModal');
            if (modal.style.display !== 'flex') {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeOrderModal();
                return;
            }

            if (event.key === 'Tab') {
                const focusable = getModalFocusableElements();
                if (focusable.length === 0) return;

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey) {
                    if (document.activeElement === first || !modal.contains(document.activeElement)) {
                        event.preventDefault();
                        last.focus();
                    }
                } else {
                    if (document.activeElement === last || !modal.contains(document.activeElement)) {
                        event.preventDefault();
                        first.focus();
                    }
                }
            }
        }

        function showModalError(message) {
            const box = document.getElementById('orderModalStatus');
            const text = document.getElementById('orderModalStatusText');
            text.textContent = message;
            box.classList.remove('hidden');
        }

        function clearModalError() {
            const box = document.getElementById('orderModalStatus');
            const text = document.getElementById('orderModalStatusText');
            text.textContent = '';
            box.classList.add('hidden');
        }

        function showPageSuccess(message) {
            const box = document.getElementById('menuOrderStatus');
            const text = document.getElementById('menuOrderStatusText');
            text.textContent = message;
            box.classList.remove('hidden');
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // OPEN ORDER MODAL
        function openOrderModal(pizza, price, triggerEl) {
            lastOrderTrigger = triggerEl || document.activeElement;

            document.getElementById('selectedPizza').textContent = pizza;
            document.getElementById('selectedPrice').textContent = price;
            document.getElementById('pizzaNameInput').value = pizza;
            document.getElementById('pizzaPriceInput').value = price;
            document.getElementById('orderMessage').value = 'I would like to order ' + pizza + '.';

            clearModalError();

            const modal = document.getElementById('orderModal');
            modal.style.display = 'flex';
            modal.setAttribute('aria-hidden', 'false');
            setBackgroundInert(true);

            window.addEventListener('keydown', handleModalKeydown);

            requestAnimationFrame(function () {
                document.getElementById('orderName').focus();
            });
        }

        // CLOSE ORDER MODAL
        function closeOrderModal() {
            const modal = document.getElementById('orderModal');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            setBackgroundInert(false);
            window.removeEventListener('keydown', handleModalKeydown);
            clearModalError();

            if (lastOrderTrigger && typeof lastOrderTrigger.focus === 'function') {
                lastOrderTrigger.focus();
            }
        }

        // CLOSE MODAL WHEN CLICKING OUTSIDE
        window.addEventListener('click', function (event) {
            const modal = document.getElementById('orderModal');
            if (event.target === modal) {
                closeOrderModal();
            }
        });

        // GOOGLE MAPS ADDRESS
        const addressInput = document.getElementById('orderAddress');
        const mapLink = document.getElementById('mapLink');

        addressInput.addEventListener('input', function () {
            const address = encodeURIComponent(addressInput.value);
            if (addressInput.value.trim() !== '') {
                mapLink.href = 'https://www.google.com/maps/search/?api=1&query=' + address;
            } else {
                mapLink.href = '#';
            }
        });

        async function submitOrder(event) {
            event.preventDefault();

            if (orderSubmitting) {
                return;
            }

            clearModalError();

            const form = event.target;
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;

            orderSubmitting = true;
            submitButton.disabled = true;
            submitButton.textContent = 'Placing Order...';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                    || document.querySelector('input[name="_token"]')?.value
                    || '';

                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                // If guest is not logged in, announce inline and redirect to customer login
                if (response.status === 401 || response.status === 403 || response.redirected) {
                    showModalError('Please log in to place an order. Redirecting to login...');
                    setTimeout(function () {
                        window.location.href = '{{ route("customer.login") }}';
                    }, 900);
                    return;
                }

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Please check your order details.');
                }

                form.reset();
                closeOrderModal();
                showPageSuccess(data.message || 'Your order has been saved successfully!');
            } catch (error) {
                showModalError(error.message || 'Something went wrong. Please try again.');
            } finally {
                orderSubmitting = false;
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }
        }
    </script>

    <div id="menu-assistant"></div>
</body>
</html>
