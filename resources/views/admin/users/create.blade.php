<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create a PapaPriza user account as an administrator.">
    <title>Create User - PapaPriza Admin</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('Images/flamingo_pizza.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            margin: 0;
            padding: 32px 20px;
            background: #fff5f8;
            color: #4a3038;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
            line-height: 1.6;
        }

        .admin-container {
            max-width: 820px;
            margin: 0 auto;
        }

        .admin-header,
        .form-card {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(107, 63, 76, 0.08);
            margin-bottom: 24px;
        }

        .admin-header {
            padding: 26px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }

        h1 {
            color: #a83f68;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(1.75rem, 3.2vw, 2.15rem);
            margin: 8px 0 0;
        }

        .back-link {
            color: #923153;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 4px 0;
        }

        .back-link:hover {
            color: #6b3f4c;
            text-decoration: underline;
        }

        .form-card {
            padding: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #4a3038;
            font-size: 16px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            min-height: 46px;
            border: 1px solid #b57b91;
            border-radius: 10px;
            background: #ffffff;
            color: #4a3038;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 16px;
        }

        input[aria-invalid="true"] {
            border: 2px solid #b42318;
        }

        .field-hint {
            font-size: 13px;
            color: #6b3f4c;
            margin: 6px 0 0;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        button,
        .btn-link {
            padding: 12px 24px;
            min-height: 48px;
            border: none;
            border-radius: 25px;
            background: #a83f68;
            color: #ffffff;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        button:hover,
        .btn-link:hover {
            background: #8f3257;
            color: #ffffff;
        }

        .btn-secondary {
            background: #fce7ef;
            color: #6b3f4c;
            border: 1px solid #e5bdcc;
        }

        .btn-secondary:hover {
            background: #f4d0de;
            color: #4a3038;
        }

        .form-card .field-error {
            margin: 6px 0 0;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 10px;
            }

            .admin-header,
            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <div class="admin-container">
        <header class="admin-header">
            <div>
                <a class="back-link" href="{{ route('admin.users.index') }}">← Back to Users</a>
                <h1>Create New User</h1>
            </div>

            <x-admin-nav />
        </header>

        <main id="main-content" tabindex="-1">
            <div class="form-card">
                @if ($errors->any())
                    <div class="status-banner status-banner--error" role="alert" aria-live="assertive">
                        <span aria-hidden="true">⚠</span>
                        <span>Please fix the errors highlighted below before creating the account.</span>
                    </div>
                @endif

                <p class="form-required-note">
                    <span class="required-mark" aria-hidden="true">*</span> indicates a required field.
                </p>

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">
                            Full Name <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="e.g. Maria Clara"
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
                    </div>

                    <div class="form-group">
                        <label for="email">
                            Email Address <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="e.g. maria@example.com"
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
                    </div>

                    <div class="form-group">
                        <label for="password">
                            Password <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimum 8 characters"
                            minlength="8"
                            autocomplete="new-password"
                            aria-describedby="password-hint @error('password') error-password @enderror"
                            @error('password') aria-invalid="true" @enderror
                            required
                        >
                        <p id="password-hint" class="field-hint">Minimum 8 characters.</p>
                        @error('password')
                            <p id="error-password" class="field-error">
                                <span aria-hidden="true">⚠</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            Confirm Password <span class="required-mark" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Repeat password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit">Create User Account</button>
                        <a href="{{ route('admin.users.index') }}" class="btn-link btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        const firstInvalid = document.querySelector('[aria-invalid="true"]');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    </script>
</body>

</html>
