<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lost & Found Kampus</title>

    <style>
        :root {
            --bg1: #fff7fb;
            --bg2: #ffeaf4;
            --card: #ffffffcc;
            --stroke: #f6cfe1;
            --stroke2: #f0b7cf;
            --text: #3a2a33;
            --muted: #7c6470;
            --pink: #ff77a8;
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial;
            color: var(--text);
            background:
                radial-gradient(900px 600px at 10% 10%, var(--bg2), transparent 60%),
                radial-gradient(900px 600px at 90% 0%, #ffe1ee, transparent 55%),
                linear-gradient(180deg, var(--bg1), #fff);
        }

        a {
            color: inherit;
            text-decoration: none
        }

        .nav {
            max-width: 1040px;
            margin: 18px auto 0;
            padding: 10px;
            display: flex;
            gap: 10px;
            background: rgba(255, 255, 255, .7);
            backdrop-filter: blur(10px);
            border: 1px solid var(--stroke);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(255, 120, 170, .12);
        }

        .nav a {
            padding: 10px 14px;
            border-radius: 14px;
            font-weight: 700;
            color: #5a3b48;
            border: 1px solid transparent;
        }

        .nav a:hover {
            background: #fff;
            border-color: var(--stroke);
        }

        .wrap {
            max-width: 1040px;
            margin: 14px auto 30px;
            padding: 0 16px;
        }

        .card {
            background: rgba(255, 255, 255, .78);
            backdrop-filter: blur(12px);
            border: 1px solid var(--stroke);
            border-radius: 22px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(255, 120, 170, .14);
        }

        .title {
            margin: 0 0 14px;
            font-size: 26px;
            letter-spacing: -0.3px;
            color: #4a2f3a;
        }

        .btn {
            padding: 10px 14px;
            border-radius: 14px;
            font-weight: 800;
            border: 1px solid transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-pink {
            background: linear-gradient(180deg, #ff9dc1, #ff78ad);
            color: white;
            box-shadow: 0 10px 18px rgba(255, 120, 170, .22);
        }

        .btn-pink:hover {
            filter: brightness(.98)
        }

        .btn-soft {
            background: #fff;
            color: #5a3b48;
            border: 1px solid var(--stroke);
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 820px) {
            .grid {
                grid-template-columns: 1fr
            }
        }

        .field label {
            font-weight: 800;
            color: #5a3b48;
            display: block;
            margin: 10px 0 6px;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 11px 12px;
            border-radius: 16px;
            border: 1px solid var(--stroke);
            background: rgba(255, 255, 255, .9);
            outline: none;
            transition: .15s;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--stroke2);
            box-shadow: 0 0 0 4px rgba(255, 150, 195, .18);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        thead th {
            text-align: left;
            font-size: 13px;
            color: var(--muted);
            font-weight: 800;
            padding: 8px 10px;
        }

        tbody tr {
            background: rgba(255, 255, 255, .85);
            border: 1px solid var(--stroke);
        }

        tbody td {
            padding: 12px 10px;
            border-top: 1px solid rgba(0, 0, 0, 0);
        }

        .pill {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 800;
            font-size: 12px;
            border: 1px solid var(--stroke);
            background: #fff;
        }

        .lost {
            color: #b24b77;
            background: #fff4fa;
        }

        .found {
            color: #1f7a56;
            background: #f1fff8;
        }

        .flash {
            background: #fff4fa;
            border: 1px solid var(--stroke);
            color: #6a3b52;
            padding: 10px 12px;
            border-radius: 16px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        /* --- FORM RAPIIIN --- */
        .field {
            margin-top: 12px
        }

        .field:first-child {
            margin-top: 0
        }

        .field label {
            display: block;
            margin: 0 0 8px;
            font-weight: 800;
            font-size: 14px;
            color: #5a3b48;
        }

        .field input,
        .field select {
            height: 46px;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid var(--stroke);
            background: #fff;
            outline: none;
        }

        .field textarea {
            min-height: 120px;
            resize: vertical;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            align-items: end;
        }

        @media (max-width: 820px) {
            .grid {
                grid-template-columns: 1fr
            }
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 14px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
        }

        .logo {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: #fff;
            background: linear-gradient(180deg, #ffb7d2, #ff79ad);
            box-shadow: 0 10px 18px rgba(255, 120, 170, .22);
        }

        .brand-title {
            font-weight: 900;
            color: #4a2f3a;
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 12px;
            color: var(--muted);
            font-weight: 700;
            margin-top: 2px;
        }

        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .tab {
            padding: 10px 12px;
            border-radius: 14px;
            font-weight: 800;
            color: #5a3b48;
            border: 1px solid transparent;
            background: transparent;
            transition: .15s;
        }

        .tab:hover {
            background: rgba(255, 255, 255, .85);
            border-color: var(--stroke);
            box-shadow: 0 10px 18px rgba(255, 120, 170, .10);
        }

        .tab.active {
            background: #fff;
            border-color: var(--stroke2);
            box-shadow: 0 12px 22px rgba(255, 120, 170, .16);
        }

        .muted {
            color: var(--muted);
            font-weight: 600;
            font-size: 12px
        }

        .actions form {
            display: inline
        }

        .col-actions {
            width: 220px;
            text-align: right;
        }

        .actions-wrap {
            display: flex;
            justify-content: flex-end;

            gap: 10px;
        }

        .cat-name {
            font-weight: 800;
            color: #ff4fa3;
        }
    </style>

</head>

<body>
    <div class="nav">
        <div class="brand">
            <div class="logo">LF</div>
            <div>
                <div class="brand-title">Lost & Found</div>
                <div class="brand-sub">UBHINUS Coquette Lost and Found</div>
            </div>
        </div>

        <div class="tabs">
            <a class="tab {{ request()->is('items*') ? 'active' : '' }}" href="{{ route('items.index') }}">🎀 Items</a>
            <a class="tab {{ request()->is('categories*') ? 'active' : '' }}" href="{{ route('categories.index') }}">📦
                Categories</a>
            <a class="tab {{ request()->is('images*') ? 'active' : '' }}" href="{{ route('images.index') }}">ℹ️
                Detail</a>

        </div>
    </div>


    <div class="wrap">
        @if (session('ok'))
            <div class="flash">{{ session('ok') }}</div>
        @endif
        <div class="card">@yield('content')</div>
    </div>
</body>

</html>
