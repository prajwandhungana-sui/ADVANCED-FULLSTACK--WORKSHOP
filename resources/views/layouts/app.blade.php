<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #17243b;
            --muted: #6d7a90;
            --line: #e3e9f2;
            --paper: #ffffff;
            --canvas: #f4f7fb;
            --brand: #315fe8;
            --brand-dark: #234ac3;
            --teal: #0e8c82;
            --danger: #c44747;
            --success: #147d63;
            --radius: 20px;
            --shadow: 0 18px 50px rgba(24, 42, 75, .08);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background:
                radial-gradient(circle at 4% 0%, rgba(214, 230, 255, .55), transparent 28rem),
                var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.55;
        }
        a { color: inherit; }
        button, input, textarea, select { font: inherit; }
        button, a, input, textarea, select { -webkit-tap-highlight-color: transparent; }
        :focus-visible { outline: 3px solid rgba(49, 95, 232, .34); outline-offset: 3px; }
        .skip-link {
            position: fixed;
            z-index: 50;
            top: 12px;
            left: 12px;
            padding: 10px 14px;
            transform: translateY(-160%);
            border-radius: 10px;
            color: #fff;
            background: var(--ink);
        }
        .skip-link:focus { transform: translateY(0); }
        .site-header {
            position: sticky;
            z-index: 20;
            top: 0;
            border-bottom: 1px solid rgba(222, 230, 241, .9);
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(16px);
        }
        .nav-inner {
            display: flex;
            width: min(1160px, calc(100% - 48px));
            min-height: 78px;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin: 0 auto;
        }
        .brand {
            display: inline-flex;
            min-width: 0;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .brand-mark {
            display: grid;
            width: 43px;
            height: 43px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(145deg, #3e6cf0, #1748c8);
            box-shadow: 0 8px 18px rgba(49, 95, 232, .22);
        }
        .brand-copy { display: grid; line-height: 1.2; }
        .brand-copy strong { font-size: .96rem; letter-spacing: -.02em; }
        .brand-copy small {
            margin-top: 4px;
            color: var(--muted);
            font-size: .67rem;
            font-weight: 750;
            letter-spacing: .13em;
            text-transform: uppercase;
        }
        .nav-actions, .primary-nav { display: flex; align-items: center; gap: 7px; }
        .nav-link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            padding: 0 13px;
            border-radius: 11px;
            color: #53617a;
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
            transition: color .18s ease, background .18s ease;
        }
        .nav-link:hover, .nav-link.is-active { color: var(--brand-dark); background: #edf2ff; }
        .nav-divider { width: 1px; height: 30px; margin: 0 8px; background: var(--line); }
        .user-chip {
            display: inline-flex;
            max-width: 190px;
            align-items: center;
            gap: 9px;
            margin: 0 5px;
            color: #48566e;
            font-size: .84rem;
            font-weight: 700;
        }
        .user-avatar {
            display: grid;
            width: 34px;
            height: 34px;
            flex: 0 0 auto;
            place-items: center;
            border: 1px solid #dfe7fb;
            border-radius: 50%;
            color: var(--brand-dark);
            background: #edf2ff;
            font-size: .78rem;
        }
        .user-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .logout-form { margin: 0; }
        .logout-button {
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid var(--line);
            border-radius: 11px;
            color: #55627a;
            background: #fff;
            font-size: .85rem;
            font-weight: 750;
            cursor: pointer;
            transition: border-color .18s ease, color .18s ease, background .18s ease;
        }
        .logout-button:hover { border-color: #cbd6e8; color: var(--ink); background: #f8faff; }
        .page-shell { width: min(1120px, calc(100% - 48px)); margin: 42px auto 72px; }
        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin: 0 0 26px;
        }
        .page-heading h1 {
            margin: 4px 0 7px;
            font-size: clamp(1.9rem, 3.4vw, 2.65rem);
            font-weight: 780;
            letter-spacing: -.055em;
            line-height: 1.08;
        }
        .page-description { max-width: 640px; margin: 0; color: var(--muted); font-size: .98rem; }
        .eyebrow {
            margin: 0;
            color: var(--brand-dark);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }
        .panel, .form-panel, .detail-panel {
            overflow: hidden;
            border: 1px solid rgba(222, 230, 241, .95);
            border-radius: var(--radius);
            background: var(--paper);
            box-shadow: var(--shadow);
        }
        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 23px 26px;
            border-bottom: 1px solid var(--line);
        }
        .panel-heading h2 { margin: 0; font-size: 1.02rem; letter-spacing: -.02em; }
        .panel-heading p { margin: 4px 0 0; color: var(--muted); font-size: .86rem; }
        .scope-chip, .status-chip, .table-id {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 750;
            white-space: nowrap;
        }
        .scope-chip { padding: 8px 12px; color: #43536e; background: #f2f5fa; }
        .status-chip { padding: 6px 10px; color: #117254; background: #e8f7f0; }
        .status-chip::before { width: 7px; height: 7px; border-radius: 50%; background: currentColor; content: ""; }
        .status-chip.is-inactive { color: #7b8494; background: #eff2f5; }
        .table-id { padding: 5px 8px; color: #65738c; background: #f3f6fa; font-size: .74rem; }
        .button, button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 12px;
            color: #fff;
            background: var(--brand);
            box-shadow: 0 7px 15px rgba(49, 95, 232, .16);
            font-size: .89rem;
            font-weight: 750;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: transform .16s ease, background .16s ease, box-shadow .16s ease;
        }
        .button:hover, button:hover { transform: translateY(-1px); background: var(--brand-dark); box-shadow: 0 9px 18px rgba(49, 95, 232, .2); }
        .button-secondary, .button.secondary {
            border-color: var(--line);
            color: #4f5d74;
            background: #fff;
            box-shadow: none;
        }
        .button-secondary:hover, .button.secondary:hover { border-color: #cad5e6; color: var(--ink); background: #f8faff; }
        .button-danger, .button.danger { color: var(--danger); background: #fff0ef; box-shadow: none; }
        .button-danger:hover, .button.danger:hover { color: #fff; background: #b83e3e; }
        .button-small { min-height: 35px; padding: 0 10px; border-radius: 9px; font-size: .78rem; box-shadow: none; }
        .table-wrap { width: 100%; overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; text-align: left; }
        .data-table th {
            padding: 13px 18px;
            color: #758199;
            background: #f8faff;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .data-table td { padding: 16px 18px; border-top: 1px solid #edf1f6; color: #40506a; font-size: .89rem; vertical-align: middle; }
        .data-table tbody tr { transition: background .16s ease; }
        .data-table tbody tr:hover { background: #fbfcff; }
        .cell-primary { display: block; color: var(--ink); font-weight: 740; }
        .cell-secondary { display: block; margin-top: 3px; color: var(--muted); font-size: .8rem; }
        .actions { display: flex; align-items: center; gap: 7px; }
        .actions form { margin: 0; }
        .search-toolbar { padding: 18px 26px; border-bottom: 1px solid var(--line); background: #fbfcff; }
        .search-field { max-width: 420px; }
        .search-field input {
            display: block;
            width: 100%;
            min-height: 47px;
            padding: 0 14px;
            border: 1px solid #dbe3ef;
            border-radius: 11px;
            color: var(--ink);
            background: #fff;
        }
        .search-field input:focus { border-color: #7897f5; box-shadow: 0 0 0 4px rgba(49, 95, 232, .1); outline: none; }
        .student-pagination { display: flex; align-items: center; justify-content: center; gap: 16px; padding: 18px 26px; border-top: 1px solid var(--line); }
        .student-pagination button:disabled { color: #9aa4b5; background: #eef2f7; box-shadow: none; cursor: not-allowed; }
        .empty-cell { padding: 44px 20px !important; color: var(--muted) !important; text-align: center; }
        .empty-state { display: grid; justify-items: center; padding: 54px 24px; text-align: center; }
        .empty-icon, .detail-icon {
            display: grid;
            width: 56px;
            height: 56px;
            place-items: center;
            border-radius: 18px;
            color: var(--brand);
            background: #edf2ff;
        }
        .empty-state h3 { margin: 16px 0 5px; font-size: 1.08rem; }
        .empty-state p { max-width: 360px; margin: 0; color: var(--muted); font-size: .9rem; }
        .flash-success {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin: 0 0 20px;
            padding: 14px 16px;
            border: 1px solid #ccebdd;
            border-radius: 13px;
            color: #12694f;
            background: #effaf5;
            font-size: .9rem;
            font-weight: 650;
        }
        .alert { margin: 0 0 20px; padding: 14px 16px; border-radius: 13px; font-size: .88rem; }
        .alert-danger { border: 1px solid #f3d2d0; color: #983d3a; background: #fff4f3; }
        .alert strong { display: block; margin-bottom: 4px; }
        .alert ul { margin: 5px 0 0; padding-left: 19px; }
        .form-panel { max-width: 880px; padding: clamp(20px, 4vw, 34px); }
        .form-panel-header { margin-bottom: 24px; }
        .form-panel-header h2 { margin: 0 0 5px; font-size: 1.12rem; letter-spacing: -.025em; }
        .form-panel-header p { margin: 0; color: var(--muted); font-size: .9rem; }
        .record-form { margin: 0; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
        .field { min-width: 0; margin: 0; }
        .field-span-2 { grid-column: 1 / -1; }
        .field label, .field-label { display: block; margin-bottom: 7px; color: #34425b; font-size: .85rem; font-weight: 750; }
        .field input:not([type="checkbox"]), .field textarea, .field select {
            display: block;
            width: 100%;
            min-height: 47px;
            padding: 11px 13px;
            border: 1px solid #dce4ef;
            border-radius: 11px;
            outline: none;
            color: var(--ink);
            background: #fff;
            font-size: .93rem;
            transition: border-color .16s ease, box-shadow .16s ease;
        }
        .field input::placeholder, .field textarea::placeholder { color: #a0aabb; }
        .field input:focus, .field textarea:focus, .field select:focus { border-color: #7897f5; box-shadow: 0 0 0 4px rgba(49, 95, 232, .1); }
        .field textarea { min-height: 112px; resize: vertical; }
        .field input[type="checkbox"] { width: 17px; height: 17px; margin: 0; accent-color: var(--brand); }
        .checkbox-field { display: flex !important; min-height: 47px; align-items: center; gap: 10px; margin: 0 !important; }
        .form-footer { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 27px; padding-top: 22px; border-top: 1px solid var(--line); }
        .detail-panel { padding: clamp(22px, 4vw, 38px); }
        .detail-heading { display: flex; align-items: center; gap: 16px; padding-bottom: 25px; border-bottom: 1px solid var(--line); }
        .detail-heading-copy { min-width: 0; flex: 1; }
        .detail-heading h1 { margin: 4px 0 5px; font-size: clamp(1.55rem, 3vw, 2.1rem); letter-spacing: -.045em; overflow-wrap: anywhere; }
        .detail-heading p:last-child { margin: 0; color: var(--muted); }
        .detail-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; margin: 0; padding: 26px 0; }
        .detail-item { min-width: 0; padding: 15px; border: 1px solid #edf1f6; border-radius: 13px; background: #fbfcfe; }
        .detail-item dt { margin-bottom: 6px; color: var(--muted); font-size: .75rem; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; }
        .detail-item dd { margin: 0; color: var(--ink); font-size: .97rem; font-weight: 700; overflow-wrap: anywhere; }
        .detail-item-wide { grid-column: 1 / -1; }
        .detail-item-wide dd { color: #53617a; font-weight: 500; line-height: 1.7; }
        .detail-actions { display: flex; flex-wrap: wrap; gap: 10px; padding-top: 21px; border-top: 1px solid var(--line); }
        .auth-layout {
            display: grid;
            width: min(980px, 100%);
            grid-template-columns: minmax(0, 1fr) minmax(360px, .92fr);
            overflow: hidden;
            margin: clamp(20px, 5vh, 52px) auto;
            border: 1px solid rgba(222, 230, 241, .95);
            border-radius: 25px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(24, 42, 75, .12);
        }
        .auth-aside {
            position: relative;
            display: flex;
            min-height: 560px;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: clamp(30px, 5vw, 55px);
            color: #fff;
            background:
                radial-gradient(circle at 86% 12%, rgba(111, 150, 255, .5), transparent 13rem),
                linear-gradient(150deg, #183d9b 0%, #17377e 52%, #102653 100%);
        }
        .auth-aside::after {
            position: absolute;
            right: -120px;
            bottom: -180px;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .035), 0 0 0 75px rgba(255, 255, 255, .025);
            content: "";
        }
        .auth-aside-brand { display: inline-flex; align-items: center; gap: 12px; }
        .auth-aside-brand .brand-mark { color: var(--brand-dark); background: #fff; }
        .auth-aside-brand strong { display: block; font-size: .98rem; }
        .auth-aside-brand small { display: block; margin-top: 3px; color: #c4d2f3; font-size: .68rem; letter-spacing: .13em; text-transform: uppercase; }
        .auth-aside-copy { position: relative; z-index: 1; max-width: 390px; margin: auto 0; padding: 56px 0; }
        .auth-aside-copy .eyebrow { color: #b9cbff; }
        .auth-aside-copy h2 { margin: 13px 0 14px; font-size: clamp(2rem, 4vw, 3rem); letter-spacing: -.055em; line-height: 1.06; }
        .auth-aside-copy p:last-child { max-width: 350px; margin: 0; color: #d3def6; font-size: .97rem; line-height: 1.75; }
        .auth-aside-note { position: relative; z-index: 1; margin: 0; color: #c4d2f3; font-size: .8rem; }
        .auth-card { display: flex; flex-direction: column; justify-content: center; padding: clamp(28px, 5vw, 54px); }
        .auth-heading { margin-bottom: 25px; }
        .auth-heading h1 { margin: 7px 0 6px; font-size: 1.9rem; letter-spacing: -.05em; }
        .auth-heading p:last-child { margin: 0; color: var(--muted); font-size: .92rem; }
        .auth-form { display: grid; gap: 17px; }
        .auth-form .field { margin: 0; }
        .auth-form .field input:not([type="checkbox"]) { min-height: 49px; }
        .auth-form .field label { margin-bottom: 7px; }
        .remember-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .auth-form .checkbox-field { min-height: 0; color: #58667d; font-size: .86rem; }
        .auth-submit { width: 100%; min-height: 49px; margin-top: 3px; }
        .auth-switch { margin: 22px 0 0; color: var(--muted); font-size: .87rem; text-align: center; }
        .auth-switch a { color: var(--brand-dark); font-weight: 750; text-decoration: none; }
        .auth-switch a:hover { text-decoration: underline; }
        @media (max-width: 860px) {
            .nav-inner { width: min(100% - 32px, 1160px); }
            .user-name, .nav-divider { display: none; }
            .page-shell { width: min(100% - 32px, 1120px); margin-top: 32px; }
            .auth-layout { grid-template-columns: minmax(0, .85fr) minmax(340px, 1fr); }
            .auth-aside { min-height: 510px; padding: 30px; }
            .auth-card { padding: 32px; }
        }
        @media (max-width: 680px) {
            .nav-inner { min-height: 72px; flex-wrap: wrap; gap: 8px 14px; padding: 12px 0; }
            .brand-mark { width: 39px; height: 39px; border-radius: 12px; }
            .brand-copy strong { font-size: .88rem; }
            .brand-copy small { font-size: .61rem; }
            .nav-actions { width: 100%; justify-content: space-between; gap: 4px; }
            .nav-link { min-height: 38px; padding: 0 10px; font-size: .82rem; }
            .logout-button { min-height: 37px; padding: 0 10px; font-size: .8rem; }
            .page-shell { width: calc(100% - 28px); margin: 25px auto 48px; }
            .page-heading { align-items: flex-start; flex-direction: column; gap: 16px; margin-bottom: 20px; }
            .page-heading > .button { width: 100%; }
            .panel-heading { align-items: flex-start; flex-direction: column; padding: 19px; }
            .table-wrap { overflow: visible; }
            .data-table, .data-table tbody { display: block; width: 100%; }
            .data-table thead { display: none; }
            .data-table tr {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px 16px;
                margin: 12px;
                padding: 15px;
                border: 1px solid #edf1f6;
                border-radius: 14px;
                background: #fff;
                box-shadow: 0 4px 12px rgba(24, 42, 75, .035);
            }
            .data-table td { min-width: 0; padding: 3px 0; border: 0; overflow-wrap: anywhere; }
            .data-table td::before {
                display: block;
                margin-bottom: 3px;
                color: #8792a5;
                content: attr(data-label);
                font-size: .64rem;
                font-weight: 800;
                letter-spacing: .08em;
                text-transform: uppercase;
            }
            .data-table td[data-label="Course"], .data-table td[data-label="Student"], .data-table td.actions-cell { grid-column: 1 / -1; }
            .data-table td.actions-cell { padding-top: 8px; }
            .data-table td.empty-cell { grid-column: 1 / -1; border: 0; }
            .data-table td.empty-cell::before { display: none; }
            .actions { flex-wrap: wrap; }
            .actions .button-small { flex: 1 1 auto; }
            .form-panel { padding: 21px; }
            .form-grid { grid-template-columns: 1fr; gap: 16px; }
            .field-span-2 { grid-column: auto; }
            .detail-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 11px; }
            .detail-item { padding: 13px; }
            .detail-heading { align-items: flex-start; flex-wrap: wrap; }
            .detail-heading .status-chip { margin-left: 72px; }
            .auth-layout { width: 100%; grid-template-columns: 1fr; margin: 0 auto; border-radius: 21px; }
            .auth-aside { min-height: 0; padding: 24px; }
            .auth-aside-copy { padding: 35px 0 17px; }
            .auth-aside-copy h2 { max-width: 420px; font-size: 2rem; }
            .auth-aside-copy p:last-child, .auth-aside-note { display: none; }
            .auth-card { padding: 26px 23px 29px; }
        }
        @media (max-width: 380px) {
            .brand-copy strong { font-size: .82rem; }
            .nav-link { padding: 0 8px; }
            .detail-grid { grid-template-columns: 1fr; }
            .detail-item-wide { grid-column: auto; }
            .auth-card { padding-right: 18px; padding-left: 18px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <x-navbar />
    <main id="main-content" class="page-shell">
        @if(session('success'))
            <div class="flash-success" role="status">
                <span aria-hidden="true">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
