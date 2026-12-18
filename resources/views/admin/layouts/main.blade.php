<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="theme-color" content="#0b0f19" />
    <title>@yield('title') · {{ setting('site_name', 'OLAINDEX') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('tabler/dist/css/tabler.min.css') }}">
    <link rel="stylesheet" href="{{ asset('tabler/dist/css/tabler-vendors.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.8.1/dist/sweetalert2.min.css">
    <style>
        :root {
            --kn-bg: #f5f7fa;
            --kn-surface: #ffffff;
            --kn-surface-2: #fbfcfe;
            --kn-border: #e7eaef;
            --kn-divider: #f0f2f5;
            --kn-text: #0f172a;
            --kn-text-sub: #667085;
            --kn-text-faint: #98a2b3;
            --kn-brand: #1d4ed8;
            --kn-brand-soft: #eff4ff;
            --kn-brand-border: #d6e2ff;
            --kn-field: #ffffff;
            --kn-field-border: #e4e7ec;
            --kn-radius: 16px;
            --kn-radius-sm: 10px;
            --kn-shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 16px 40px -28px rgba(16, 24, 40, .35);
            --kn-topbar: rgba(255, 255, 255, .86);
            --kn-hover: #f4f7fb;
            --tblr-primary: #1d4ed8;
            --tblr-body-bg: #f5f7fa;
            --tblr-body-color: #0f172a;
            --tblr-border-color: #e7eaef;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --kn-bg: #0b0f19;
                --kn-surface: #121826;
                --kn-surface-2: #141b2a;
                --kn-border: #1f2937;
                --kn-divider: #1b2333;
                --kn-text: #f2f4f7;
                --kn-text-sub: #98a2b3;
                --kn-text-faint: #667085;
                --kn-brand: #7aa7ff;
                --kn-brand-soft: rgba(59, 130, 246, .14);
                --kn-brand-border: rgba(96, 165, 250, .28);
                --kn-field: #0d1421;
                --kn-field-border: #243044;
                --kn-shadow: 0 1px 2px rgba(0, 0, 0, .4), 0 24px 60px -32px rgba(0, 0, 0, .9);
                --kn-topbar: rgba(11, 15, 25, .82);
                --kn-hover: #1a2333;
                --tblr-primary: #3b82f6;
                --tblr-body-bg: #0b0f19;
                --tblr-body-color: #f2f4f7;
                --tblr-border-color: #1f2937;
            }
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            background: var(--kn-bg);
        }

        body {
            color: var(--kn-text);
            font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Segoe UI", "PingFang SC", "Hiragino Sans GB", "Microsoft YaHei", sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100%;
        }

        a {
            color: var(--kn-brand);
        }

        /* ---------- 顶栏 ---------- */
        .kn-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: var(--kn-topbar);
            -webkit-backdrop-filter: saturate(180%) blur(14px);
            backdrop-filter: saturate(180%) blur(14px);
            border-bottom: 1px solid var(--kn-border);
        }

        .kn-topbar-row {
            max-width: 1180px;
            margin: 0 auto;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kn-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--kn-text);
            min-width: 0;
        }

        .kn-brand:hover {
            color: var(--kn-text);
        }

        .kn-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            flex: none;
            background: linear-gradient(140deg, #3b82f6, #1d4ed8 55%, #1e40af);
            box-shadow: 0 8px 18px -8px rgba(29, 78, 216, .7);
        }

        .kn-brand-mark svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .kn-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
            min-width: 0;
        }

        .kn-brand-text b {
            font-size: 14.5px;
            font-weight: 650;
            letter-spacing: .03em;
        }

        .kn-brand-text small {
            font-size: 11.5px;
            color: var(--kn-text-sub);
            margin-top: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 190px;
        }

        .kn-burger {
            display: none;
            width: 36px;
            height: 36px;
            padding: 0;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--kn-border);
            border-radius: 10px;
            background: var(--kn-surface);
            color: var(--kn-text-sub);
        }

        .kn-burger .navbar-toggler-icon {
            width: 18px;
            height: 18px;
            background-size: 18px;
        }

        /* 用户菜单 */
        .kn-user {
            margin-left: auto;
        }

        .kn-user-trigger {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px;
            border-radius: 12px;
            border: 1px solid transparent;
            text-decoration: none;
            color: var(--kn-text);
            transition: background .15s ease, border-color .15s ease;
        }

        .kn-user-trigger:hover,
        .kn-user-trigger:focus {
            background: var(--kn-hover);
            border-color: var(--kn-border);
            color: var(--kn-text);
            text-decoration: none;
        }

        .kn-avatar {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            flex: none;
            background-color: var(--kn-brand-soft);
            background-position: center;
            background-size: 22px;
            background-repeat: no-repeat;
            box-shadow: inset 0 0 0 1px rgba(16, 24, 40, .06);
        }

        .kn-user-meta {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .kn-user-name {
            font-size: 13.5px;
            font-weight: 600;
        }

        .kn-user-role {
            font-size: 11.5px;
            color: var(--kn-text-sub);
            margin-top: 2px;
        }

        .kn-chevron {
            width: 15px;
            height: 15px;
            color: var(--kn-text-faint);
        }

        /* ---------- 一级导航 ---------- */
        .kn-nav-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 20px 10px;
        }

        .kn-nav {
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            padding-bottom: 2px;
            scrollbar-width: none;
        }

        .kn-nav::-webkit-scrollbar {
            display: none;
        }

        .kn-nav-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 13.5px;
            font-weight: 550;
            color: var(--kn-text-sub);
            text-decoration: none;
            white-space: nowrap;
            transition: background .15s ease, color .15s ease, border-color .15s ease;
        }

        .kn-nav-item svg {
            width: 17px;
            height: 17px;
            flex: none;
        }

        .kn-nav-item:hover {
            background: var(--kn-hover);
            color: var(--kn-text);
            text-decoration: none;
        }

        .kn-nav-item.active {
            background: var(--kn-brand-soft);
            border-color: var(--kn-brand-border);
            color: var(--kn-brand);
        }

        /* ---------- 内容区 ---------- */
        .content {
            padding-top: 22px;
        }

        .container-xl {
            max-width: 1180px;
        }

        .page-header {
            margin-bottom: 20px;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .page-header .row {
            align-items: center;
        }

        .page-pretitle {
            font-size: 11px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--kn-text-faint);
            font-weight: 600;
            margin-bottom: 4px;
        }

        .page-title {
            position: relative;
            font-size: 21px;
            font-weight: 650;
            letter-spacing: -.01em;
            color: var(--kn-text);
            margin: 0;
            line-height: 1.45;
        }

        /* ---------- 卡片 ---------- */
        .card {
            background: var(--kn-surface);
            border: 1px solid var(--kn-border);
            border-radius: var(--kn-radius);
            box-shadow: var(--kn-shadow);
            color: var(--kn-text);
            overflow: hidden;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--kn-divider);
            padding: 14px 20px;
        }

        .card-title {
            font-size: 15px;
            font-weight: 650;
            color: var(--kn-text);
            margin: 0;
        }

        .card-body {
            padding: 20px;
        }

        .card-footer {
            background: transparent;
            border-top: 1px solid var(--kn-divider);
            padding: 12px 18px;
        }

        /* ---------- 表单 ---------- */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--kn-text);
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            background: var(--kn-field);
            border: 1px solid var(--kn-field-border);
            border-radius: var(--kn-radius-sm);
            color: var(--kn-text);
            font-size: 14px;
            padding: 9px 12px;
            box-shadow: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .form-control::placeholder {
            color: var(--kn-text-faint);
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--kn-field);
            color: var(--kn-text);
            border-color: #93b4ff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
        }

        textarea.form-control {
            line-height: 1.6;
        }

        .form-hint {
            font-size: 12px;
            line-height: 1.55;
            color: var(--kn-text-sub) !important;
            margin-top: 6px;
        }

        .form-check-label {
            font-size: 13.5px;
            color: var(--kn-text);
        }

        .form-check-input {
            border-color: var(--kn-field-border);
            background-color: var(--kn-field);
        }

        .form-check-input:checked {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .form-check-input:focus {
            border-color: #93b4ff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .12);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-footer {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--kn-divider);
            display: flex;
            gap: 10px;
        }

        /* ---------- 按钮 ---------- */
        .btn {
            border-radius: var(--kn-radius-sm);
            font-size: 13.5px;
            font-weight: 550;
            padding: 8px 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background .15s ease, border-color .15s ease, box-shadow .15s ease, transform .1s ease;
        }

        .btn .icon {
            width: 16px;
            height: 16px;
        }

        .btn-primary {
            background: linear-gradient(180deg, #2f6df6, #1d4ed8);
            border: 1px solid #1d4ed8;
            color: #fff;
            box-shadow: 0 8px 18px -12px rgba(29, 78, 216, .9);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(180deg, #255fe0, #1a45c2);
            border-color: #1a45c2;
            color: #fff;
        }

        .btn-white {
            background: var(--kn-surface);
            border: 1px solid var(--kn-field-border);
            color: var(--kn-text);
        }

        .btn-white:hover,
        .btn-white:focus {
            background: var(--kn-hover);
            border-color: var(--kn-field-border);
            color: var(--kn-text);
        }

        .btn-danger {
            background: transparent;
            border: 1px solid #fecdca;
            color: #b42318;
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background: #fef3f2;
            border-color: #fda29b;
            color: #912018;
        }

        /* ---------- 表格 ---------- */
        .table {
            color: var(--kn-text);
            margin-bottom: 0;
        }

        .table thead th {
            font-size: 12px;
            letter-spacing: .02em;
            text-transform: none;
            font-weight: 600;
            color: var(--kn-text-sub);
            background: var(--kn-surface-2);
            border-bottom: 1px solid var(--kn-border);
            padding: 12px 16px;
            vertical-align: middle;
        }

        .table tbody td,
        .table tbody th {
            border-bottom: 1px solid var(--kn-divider);
            border-top: 0;
            padding: 12px 16px;
            font-size: 13.5px;
            color: var(--kn-text);
            vertical-align: middle;
            font-weight: 400;
        }

        .table tbody tr:last-child td,
        .table tbody tr:last-child th {
            border-bottom: 0;
        }

        .table tbody tr:hover td,
        .table tbody tr:hover th {
            background: var(--kn-hover);
        }

        .table a {
            color: var(--kn-brand);
            text-decoration: none;
        }

        .table a:hover {
            text-decoration: underline;
        }

        .table-responsive {
            border-radius: 0;
        }

        /* 修复：卡片/表格容器的 overflow 会裁切下拉菜单，导致“操作”菜单无法展开 */
        .card:has(.dropdown-menu.show),
        .table-responsive:has(.dropdown-menu.show),
        .card:has(.dropdown-menu.show) .table-responsive {
            overflow: visible !important;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        /* ---------- 选项卡 ---------- */
        .nav-tabs {
            border-bottom: 1px solid var(--kn-divider);
            padding: 8px 14px 0;
            gap: 4px;
        }

        .nav-tabs .nav-link {
            border: 0;
            border-radius: 10px 10px 0 0;
            padding: 9px 14px;
            font-size: 13.5px;
            font-weight: 550;
            color: var(--kn-text-sub);
            background: transparent;
            transition: background .15s ease, color .15s ease;
        }

        .nav-tabs .nav-link:hover {
            background: var(--kn-hover);
            color: var(--kn-text);
        }

        .nav-tabs .nav-link.active {
            color: var(--kn-brand);
            background: var(--kn-brand-soft);
            box-shadow: inset 0 -2px 0 var(--kn-brand);
        }

        /* ---------- 下拉 / 弹窗 ---------- */
        .dropdown-menu {
            background: var(--kn-surface);
            border: 1px solid var(--kn-border);
            border-radius: 12px;
            box-shadow: 0 16px 40px -18px rgba(16, 24, 40, .3);
            padding: 6px;
            min-width: 168px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 13.5px;
            color: var(--kn-text);
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background: var(--kn-brand-soft);
            color: var(--kn-brand);
        }

        .dropdown-divider {
            border-top: 1px solid var(--kn-divider);
            margin: 6px 0;
        }

        .modal-content {
            background: var(--kn-surface);
            color: var(--kn-text);
            border: 1px solid var(--kn-border);
            border-radius: var(--kn-radius);
            box-shadow: 0 28px 70px -28px rgba(16, 24, 40, .55);
        }

        .modal-header,
        .modal-footer {
            border-color: var(--kn-divider);
        }

        .modal-title {
            font-size: 15px;
            font-weight: 650;
        }

        .close,
        .btn-close {
            color: var(--kn-text-sub);
        }

        /* ---------- 分页 ---------- */
        .pagination {
            gap: 4px;
        }

        .page-link {
            border: 1px solid var(--kn-field-border);
            border-radius: 9px;
            color: var(--kn-text-sub);
            font-size: 13px;
            padding: 6px 12px;
            background: var(--kn-surface);
            margin: 0;
        }

        .page-link:hover {
            background: var(--kn-hover);
            border-color: var(--kn-field-border);
            color: var(--kn-text);
        }

        .page-item.active .page-link {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #fff;
        }

        .page-item.disabled .page-link {
            background: var(--kn-surface-2);
            color: var(--kn-text-faint);
        }

        /* ---------- 页脚 ---------- */
        .footer {
            border-top: 1px solid var(--kn-border);
            margin-top: 28px;
            padding: 18px 0 22px;
            font-size: 12.5px;
            color: var(--kn-text-sub);
            background: transparent;
        }

        .footer a {
            color: var(--kn-text-sub);
            text-decoration: none;
        }

        .footer a:hover {
            color: var(--kn-brand);
        }

        /* ---------- 其它 ---------- */
        .text-muted {
            color: var(--kn-text-sub) !important;
        }

        .bg-white {
            background: var(--kn-surface) !important;
        }

        .alert {
            border-radius: 12px;
            font-size: 13.5px;
        }

        .empty-holder {
            color: var(--kn-text-faint) !important;
            font-size: 13.5px;
            padding: 8px 0;
        }

        ::selection {
            background: rgba(37, 99, 235, .16);
        }

        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(128, 140, 160, .35);
            border-radius: 999px;
            border: 2px solid transparent;
            background-clip: content-box;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(128, 140, 160, .55);
            background-clip: content-box;
        }

        /* ---------- 响应式 ---------- */
        @media (max-width: 767.98px) {
            .kn-burger {
                display: inline-flex;
            }

            .kn-topbar-row {
                padding: 8px 14px;
            }

            .kn-nav-wrap {
                padding: 0 14px 10px;
            }

            #navbar-menu {
                border-top: 1px solid var(--kn-border);
                margin-top: 6px;
                padding-top: 8px;
            }

            .kn-nav {
                flex-direction: column;
                align-items: stretch;
                overflow: visible;
                gap: 2px;
                padding-bottom: 0;
            }

            .kn-nav-item {
                width: 100%;
                padding: 10px 12px;
            }

            .kn-user-meta,
            .kn-chevron {
                display: none;
            }

            .kn-brand-text small {
                max-width: 120px;
            }

            .page-header {
                padding: 14px 16px;
                border-radius: 14px;
            }

            .page-title {
                font-size: 18px;
            }

            .card-body {
                padding: 16px;
            }

            .content {
                padding-top: 16px;
            }

            .table thead th,
            .table tbody td,
            .table tbody th {
                padding: 10px 12px;
            }
        
            /* kn-mobile-fix-20261218: 移动端标题与卡片左边缘对齐、触控目标与输入字号 */
            .page-header {
                padding: 14px 0;
                border-radius: 0;
            }

            .kn-nav-item {
                display: flex;
                align-items: center;
                min-height: 44px;
            }

            .form-control,
            .form-select,
            input:not([type="checkbox"]):not([type="radio"]),
            textarea,
            select {
                font-size: 16px;
            }

            .btn:not(.btn-link) {
                min-height: 40px;
            }

            .btn-sm,
            .btn-xs {
                min-height: 36px;
            }
}

        @media (prefers-color-scheme: dark) {
            .btn-danger {
                border-color: rgba(253, 162, 155, .28);
                color: #fda29b;
            }

            .btn-danger:hover,
            .btn-danger:focus {
                background: rgba(180, 35, 24, .12);
                border-color: rgba(253, 162, 155, .45);
                color: #fecdca;
            }

            .kn-avatar {
                box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .08);
            }

            .table thead th {
                background: #151d2c;
                color: #a4aec0;
            }

            .form-control,
            .form-select,
            input,
            textarea,
            select {
                background-color: var(--kn-field);
            }

            .form-control:focus,
            .form-select:focus,
            .form-check-input:focus {
                box-shadow: 0 0 0 4px rgba(96, 165, 250, .18);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
    @stack('stylesheet')
</head>

<body class="antialiased">
    <div class="page">
        <header class="kn-topbar d-print-none">
            <div class="kn-topbar-row">
                <button class="kn-burger navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false"
                    aria-label="切换导航">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a href="{{ route('home') }}" class="kn-brand">
                    <span class="kn-brand-mark">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M7 18a4.6 4.4 0 0 1 0 -9a5 4.5 0 0 1 11 2h1a3.5 3.5 0 0 1 0 7h-1" />
                            <polyline points="9 15 12 12 15 15" />
                            <line x1="12" y1="12" x2="12" y2="21" />
                        </svg>
                    </span>
                    <span class="kn-brand-text">
                        <b>OLAINDEX</b>
                        <small>{{ setting('site_name', 'OLAINDEX') }}</small>
                    </span>
                </a>
                <div class="kn-user dropdown">
                    <a href="#" class="kn-user-trigger" data-bs-toggle="dropdown" aria-label="Open user menu">
                        <span class="kn-avatar" style="background-image: url({{ asset('img/log.svg') }})"></span>
                        <span class="kn-user-meta">
                            <span class="kn-user-name">{{ Auth::user()->name }}</span>
                            <span class="kn-user-role">管理员</span>
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="kn-chevron" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a href="{{ route('admin.profile') }}" class="dropdown-item">我的信息</a>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            退出
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
            @include('admin.components.nav')
        </header>
        <div class="content">
            <div class="container-xl">
                @includeWhen(session()->has('alertMessage') || $errors->any(), 'admin.components.toast')
                @yield('content')
            </div>
            <footer class="footer footer-transparent d-print-none">
                <div class="container">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    <a href="//olaindex.js.org" target="_blank" class="link-secondary">文档</a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="//github.com/WangNingkai/OLAINDEX/issues/new/choose" target="_blank"
                                        class="link-secondary">反馈</a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="https://github.com/wangningkai/olaindex" target="_blank"
                                        class="link-secondary" rel="noopener">源码</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; {{ date('Y') }}
                                    <a href="https://github.com/wangningkai/olaindex" target="_blank"
                                        class="link-secondary">OLAINDEX</a>.
                                    All rights reserved.
                                </li>
                                <li class="list-inline-item">
                                    <a href="https://github.com/wangningkai/olaindex" target="_blank"
                                        class="link-secondary" rel="noopener">v6.0</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{ asset('tabler/dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('tabler/dist/libs/jquery/dist/jquery.slim.min.js') }}"></script>
    <script src="{{ asset('tabler/dist/js/tabler.min.js') }}"></script>
    <script src="https://cdn.staticfile.net/axios/0.3.1/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.8.1/dist/sweetalert2.all.min.js"></script>
    @stack('scripts')
</body>

</html>
