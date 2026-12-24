<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Access Restricted') · Flexi Desk</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logos/Flexi_FF-03.png') }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #1f2937;
            background: radial-gradient(circle at 50% 0%, #e8efff 0%, #f7f8fb 45%, #f1f3f8 100%);
        }

        .error-card {
            width: 100%;
            max-width: 520px;
            padding: 40px 34px 30px;
            text-align: center;
            background: #fff;
            border: 1px solid #e8ecf5;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .12);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 26px;
            font-size: 15px;
            font-weight: 700;
            color: #0a3aa9;
        }

        .brand img {
            height: 38px;
            width: auto;
        }

        .icon-wrap {
            width: 84px;
            height: 84px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0a3aa9;
            background: #eef3ff;
            border-radius: 50%;
        }

        .icon-wrap svg {
            width: 38px;
            height: 38px;
        }

        .status-code {
            display: inline-block;
            margin-bottom: 14px;
            padding: 5px 11px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #0a3aa9;
            background: #eef3ff;
            border-radius: 999px;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 24px;
            line-height: 1.25;
            color: #111827;
        }

        .message {
            margin: 0;
            font-size: 15px;
            line-height: 1.6;
            color: #4b5563;
        }

        .detail {
            margin-top: 18px;
            padding-top: 18px;
            font-size: 13px;
            line-height: 1.6;
            color: #6b7280;
            border-top: 1px solid #eef0f5;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: 0;
            border-radius: 999px;
            cursor: pointer;
            transition: background .15s ease, box-shadow .15s ease;
        }

        .btn-primary {
            color: #fff;
            background: #0a3aa9;
        }

        .btn-primary:hover {
            color: #fff;
            background: #082f8a;
            box-shadow: 0 8px 20px rgba(10, 58, 169, .24);
        }

        .btn-secondary {
            color: #374151;
            background: #fff;
            border: 1px solid #d1d5db;
        }

        .btn-secondary:hover {
            background: #f9fafb;
        }

        .hint {
            margin: 24px 0 0;
            font-size: 12px;
            color: #9ca3af;
        }

        @media (max-width: 480px) {
            .error-card {
                padding: 32px 22px 26px;
                border-radius: 16px;
            }

            h1 {
                font-size: 21px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main class="error-card" role="main">
        <div class="brand">
            <img src="{{ asset('website/img/logo.png') }}" alt="Flexi Desk logo">
        </div>

        <div class="icon-wrap" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="10" width="16" height="11" rx="2.5"></rect>
                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                <circle cx="12" cy="15.5" r="1.3"></circle>
                <path d="M12 16.8v2"></path>
            </svg>
        </div>

        <span class="status-code">@yield('code', 'Restricted')</span>
        <h1>@yield('heading', 'Access Restricted')</h1>
        <p class="message">@yield('message', "You don't have permission to open this page.")</p>

        @hasSection('detail')
            <div class="detail">@yield('detail')</div>
        @endif

        <div class="actions">
            @if (auth()->check())
                <a class="btn btn-primary" href="{{ route('dashboard') }}">Go to Dashboard</a>
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Sign in</a>
            @endif
            <button class="btn btn-secondary" type="button" onclick="window.history.back()">Go Back</button>
        </div>

        <p class="hint">If you believe this is a mistake, please contact your administrator.</p>
    </main>
</body>

</html>
