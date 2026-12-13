<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to the PapaPriza administrator area.">
    <title>Admin Login - PapaPriza</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #fff5f8;
            color: #4a3038;
        }

        main.auth-page {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 32px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(107, 63, 76, 0.1);
        }

        .auth-back {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            color: #923153;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 8px;
        }

        .auth-back:hover {
            text-decoration: underline;
        }

        h1 {
            text-align: center;
            font-family: Georgia, "Times New Roman", serif;
            color: #a83f68;
            margin: 0 0 6px;
            font-size: 32px;
        }

        .auth-subtitle {
            text-align: center;
            color: #6b3f4c;
            margin: 0 0 20px;
            font-weight: 500;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: 600;
            color: #4a3038;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            min-height: 46px;
            border: 1px solid #b57b91;
            border-radius: 10px;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
            color: #4a3038;
            background: #ffffff;
        }

        input[aria-invalid="true"] {
            border: 2px solid #b42318;
        }

        .submit-btn {
            width: 100%;
            margin-top: 24px;
            padding: 13px 20px;
            min-height: 48px;
            border: none;
            border-radius: 25px;
            background: #a83f68;
            color: #ffffff;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .submit-btn:hover {
            background: #8f3257;
        }

        .auth-logo {
            display: block;
            margin: 0 auto 14px;
            width: 84px;
            height: 84px;
            object-fit: contain;
        }

        .login-box .field-error {
            margin: 6px 0 0;
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <main id="main-content" class="auth-page" tabindex="-1">
        <div class="login-box">
            <a class="auth-back" href="{{ url('/') }}">← Back to Home</a>

            <img class="auth-logo" src="{{ asset('Images/flamingo_pizza.svg') }}" alt="PapaPriza logo" width="75" height="75">
            <h1>PapaPriza</h1>
            <p class="auth-subtitle">Admin Login</p>

            @if ($errors->any())
                <div class="status-banner status-banner--error" role="alert" aria-live="assertive">
                    <span aria-hidden="true">⚠</span>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <p class="form-required-note">
                <span class="required-mark" aria-hidden="true">*</span> indicates a required field.
            </p>

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <label for="email">
                    Admin Email <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    @error('email') aria-invalid="true" aria-describedby="error-email" @enderror
                >
                @error('email')
                    <p id="error-email" class="field-error">
                        <span aria-hidden="true">⚠</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror

                <label for="password">
                    Password <span class="required-mark" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    @error('password') aria-invalid="true" aria-describedby="error-password" @enderror
                >
                @error('password')
                    <p id="error-password" class="field-error">
                        <span aria-hidden="true">⚠</span>
                        <span>{{ $message }}</span>
                    </p>
                @enderror

                <button class="submit-btn" type="submit">Log In</button>
            </form>
        </div>
    </main>

    <script>
        const firstInvalid = document.querySelector('[aria-invalid="true"]');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    </script>
</body>
</html>
