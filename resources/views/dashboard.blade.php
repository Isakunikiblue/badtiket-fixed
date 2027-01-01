<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <base target="_top">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Dashboard MATA (Monitoring Akurasi Tiket & Action)</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA0OCA0OCIgZmlsbD0ibm9uZSI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iOCIgeTE9IjQ0IiB4Mj0iNDAiIHkyPSI0IiBncmFkaWVudFVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iIzdEMTQzMyIvPjxzdG9wIG9mZnNldD0iNTUlIiBzdG9wLWNvbG9yPSIjQjQxRTRCIi8+PHN0b3Agb2Zmc2V0PSIxMDAlIiBzdG9wLWNvbG9yPSIjREYyMjYwIi8+PC9saW5lYXJHcmFkaWVudD48L2RlZnM+PHJlY3QgeD0iMSIgeT0iMSIgd2lkdGg9IjQ2IiBoZWlnaHQ9IjQ2IiByeD0iMTQiIGZpbGw9InVybCgjZykiLz48cGF0aCBkPSJNMTAuNSAyNEMxNSAxNi44IDE5LjYgMTQgMjQgMTRDMjguNCAxNCAzMyAxNi44IDM3LjUgMjRDMzMgMzEuMiAyOC40IDM0IDI0IDM0QzE5LjYgMzQgMTUgMzEuMiAxMC41IDI0WiIgc3Ryb2tlPSIjRkZGRkZGIiBzdHJva2Utd2lkdGg9IjMuNiIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIi8+PGNpcmNsZSBjeD0iMjQiIGN5PSIyNCIgcj0iNS40IiBmaWxsPSIjRkZGRkZGIi8+PC9zdmc+">
<link href="/css/app-core-styles.css" rel="stylesheet">
    <link href="/css/app-icons-bundle.css" rel="stylesheet">
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/app-visuals-engine.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/app-visuals-labels.js"></script>
    <style nonce="{{ $cspNonce ?? '' }}">
        /* Inlined Poppins Font-Face definitions to satisfy Subresource Integrity (SRI) compliance */
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 300;
            font-display: swap;
            src: url(/webfonts/poppins/poppins-v24-latin-300.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url(/webfonts/poppins/poppins-v24-latin-400.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url(/webfonts/poppins/poppins-v24-latin-500.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            font-display: swap;
            src: url(/webfonts/poppins/poppins-v24-latin-600.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url(/webfonts/poppins/poppins-v24-latin-700.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 800;
            font-display: swap;
            src: url(/webfonts/poppins/poppins-v24-latin-800.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
        * {
            font-family: 'Poppins', sans-serif;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #F8FAFC;
            color: #0F172A;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        canvas {
            max-width: 100%;
        }

        .chart-box {
            position: relative;
            width: 100%;
            height: 320px;
        }

        .chart-box-sm {
            position: relative;
            width: 100%;
            height: 260px;
        }

        .chart-box-md {
            position: relative;
            width: 100%;
            height: 300px;
        }

        @media (max-width: 991.98px) {
            .chart-box {
                height: 260px;
            }

            .chart-box-sm {
                height: 220px;
            }

            .chart-box-md {
                height: 260px;
            }
        }

        @media (max-width: 575.98px) {
            .chart-box {
                height: 230px;
            }

            .chart-box-sm {
                height: 200px;
            }

            .chart-box-md {
                height: 230px;
            }
        }

        /* MAIN DASHBOARD CONTENT */
        #dashboard-wrapper {
            display: none;
            opacity: 0;
            min-height: 100vh;
            transition: opacity 0.45s ease;
        }

        #dashboard-wrapper.visible {
            opacity: 1;
        }

        /* TOP HEADER BAR (desktop) -- Pita judul eksekutif modern full-width */
        .top-header-bar {
            display: none;
            position: fixed;
            width: 100%;
            box-sizing: border-box;
            top: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: radial-gradient(circle at 18% 40%, rgba(255, 255, 255, 0.08) 0%, transparent 60%),
                linear-gradient(135deg, #590018 0%, #7E0025 45%, #9E0D36 100%);
            color: #FFFFFF;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px 0 28px;
            z-index: 1030;
            box-shadow: 0 4px 24px rgba(89, 0, 24, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .top-header-bar .top-header-title {
            font-size: 1.42rem;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.01em;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
        }

        .top-header-bar .top-header-tagline {
            font-size: 0.8rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.86);
            letter-spacing: 0.01em;
        }

        .top-header-bar .top-header-sub {
            font-size: 0.74rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .top-header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-header-page-indicator {
            display: flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #FFFFFF;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 7px 18px;
            border-radius: 999px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.25s ease;
        }

        .top-header-user-badge {
            display: flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 5px 14px 5px 6px;
            border-radius: 999px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .top-header-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .top-header-user-meta {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .top-header-user-name {
            font-size: 0.78rem;
            font-weight: 700;
            color: #FFFFFF;
            max-width: 140px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .top-header-user-role {
            font-size: 0.65rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            text-transform: capitalize;
        }

        @media (max-width: 1199.98px) {
            .top-header-page-indicator {
                display: none;
            }

            .top-header-bar .top-header-tagline {
                display: none;
            }
        }

        
        .admin-fullscreen-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04);
            padding: 24px 28px;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 190px);
        }

        .admin-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .search-modern-box {
            border: 1px solid #E2E8F0;
            border-radius: 999px;
            overflow: hidden;
            background: #FFFFFF;
            transition: all 0.2s ease;
        }

        .search-modern-box:focus-within {
            border-color: #A30030;
            box-shadow: 0 0 0 3px rgba(163, 0, 48, 0.1);
        }

        .table-fullscreen-container {
            flex: 1 1 auto;
            overflow-y: auto;
            max-height: calc(100vh - 280px);
            min-height: 460px;
            border: 1px solid #E9ECEF;
            border-radius: 14px;
            position: relative;
            background: #FFFFFF;
        }

        .table-admin-modern {
            width: 100%;
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-admin-modern thead th {
            position: sticky;
            top: 0;
            z-index: 5;
            background: #F8FAFC !important;
            color: #475569 !important;
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 14px 18px;
            border-bottom: 2px solid #E2E8F0 !important;
            border-top: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .table-admin-modern tbody td {
            padding: 13px 18px;
            border-bottom: 1px solid #F1F5F9;
            color: #334155;
            font-size: 0.85rem;
            vertical-align: middle;
        }

        .table-admin-modern tbody tr {
            transition: background-color 0.18s ease;
        }

        .table-admin-modern tbody tr:hover td {
            background-color: #F8FAFC;
        }

        .role-badge-select {
            font-size: 0.78rem;
            font-weight: 700;
            border-radius: 20px;
            padding: 5px 28px 5px 12px;
            cursor: pointer;
            border-width: 1px;
            transition: all 0.2s ease;
            background-position: right 10px center;
            background-size: 10px 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .role-badge-select.role-superadmin-select {
            background-color: #FFF1F2;
            color: #A30030;
            border-color: #FECDD3;
        }

        .role-badge-select.role-superadmin-select:hover {
            background-color: #FFE4E6;
        }

        .role-badge-select.role-user-select {
            background-color: #F1F5F9;
            color: #475569;
            border-color: #CBD5E1;
        }

        .role-badge-select.role-user-select:hover {
            background-color: #E2E8F0;
        }

        .badge-role-superadmin {
            background: #FFF1F2;
            color: #A30030;
            border: 1px solid #FECDD3;
            font-weight: 700;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.76rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-role-view {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #CBD5E1;
            font-weight: 700;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.76rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-log-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.76rem;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .badge-log-chip.chip-login {
            background: #DCFCE7;
            color: #15803D;
            border: 1px solid #BBF7D0;
        }

        .badge-log-chip.chip-logout {
            background: #FEE2E2;
            color: #B91C1C;
            border: 1px solid #FECACA;
        }

        .badge-log-chip.chip-page {
            background: #EEF2FF;
            color: #4338CA;
            border: 1px solid #C7D2FE;
        }

        .badge-log-chip.chip-other {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .timestamp-badge {
            font-family: 'Poppins', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .admin-toast-notification {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #0F172A;
            color: #FFFFFF;
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            z-index: 1060;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .admin-toast-notification.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        @media (min-width: 992px) {
            .top-header-bar {
                display: flex;
            }
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 250px;
            background: #FFFFFF;
            border-right: 1px solid #E2E8F0;
            box-shadow: 2px 0 16px rgba(15, 23, 42, 0.04);
            padding-top: 18px;
            display: flex;
            flex-direction: column;
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1035;
            overflow-x: hidden;
        }

        @media (min-width: 992px) {
            .sidebar {
                top: 80px;
            }
        }

        .sidebar .nav-link {
            color: #475569;
            padding: 11px 16px;
            margin: 4px 14px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.22s ease;
            white-space: nowrap;
        }

        .sidebar .nav-link i {
            font-size: 1.05rem;
            width: 22px;
            text-align: center;
            color: #94A3B8;
            transition: color 0.22s ease, transform 0.22s ease;
            flex-shrink: 0;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #A30030 0%, #C2184B 100%);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(163, 0, 48, 0.28);
        }

        .sidebar .nav-link.active i {
            color: #ffffff;
        }

        .sidebar .nav-link:not(.active):hover {
            background: #FFF1F2;
            color: #A30030;
            transform: translateX(4px);
        }

        .sidebar .nav-link:not(.active):hover i {
            color: #A30030;
        }

        .sidebar .nav-logout {
            color: #A30030 !important;
        }

        .sidebar .nav-logout i {
            color: #A30030 !important;
        }

        .sidebar-collapse-wrapper {
            margin-top: auto;
            padding: 12px 14px 20px 14px;
        }

        .sidebar-minimize-btn {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            color: #64748B;
            border-radius: 10px;
            padding: 9px 12px;
            width: 100%;
            font-size: 0.82rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.22s ease;
            cursor: pointer;
            white-space: nowrap;
        }

        .sidebar-minimize-btn:hover {
            background: #FFF1F2;
            color: #A30030;
            border-color: #FECDD3;
        }

        .btn-sidebar-toggle {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            backdrop-filter: blur(8px);
        }

        .btn-sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            color: #FFFFFF;
            transform: scale(1.05);
        }

        .main-content {
            margin-left: 250px;
            padding: 28px 32px;
            min-height: 100vh;
            box-sizing: border-box;
            background: #F8FAFC;
            transition: margin-left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @media (min-width: 992px) {
            .main-content {
                margin-top: 80px;
                min-height: calc(100vh - 80px);
            }
        }

        /* MINIMIZED SIDEBAR STATE */
        #dashboard-wrapper.sidebar-minimized .sidebar {
            width: 76px;
        }

        #dashboard-wrapper.sidebar-minimized .main-content {
            margin-left: 76px;
        }

        #dashboard-wrapper.sidebar-minimized .sidebar .nav-link {
            padding: 12px 0;
            margin: 6px 10px;
            justify-content: center;
            text-align: center;
        }

        #dashboard-wrapper.sidebar-minimized .sidebar .nav-link .nav-text {
            display: none !important;
        }

        #dashboard-wrapper.sidebar-minimized .sidebar .nav-link i {
            font-size: 1.25rem;
            margin: 0 !important;
        }

        #dashboard-wrapper.sidebar-minimized .sidebar .sidebar-minimize-btn {
            padding: 9px 0;
        }

        #dashboard-wrapper.sidebar-minimized .sidebar .sidebar-minimize-btn .nav-text {
            display: none !important;
        }

        #dashboard-wrapper.sidebar-minimized .sidebar .sidebar-minimize-btn i {
            transform: rotate(180deg);
        }

        #dashboard-wrapper.sidebar-minimized .sidebar hr {
            margin: 8px 10px;
        }

        .card-custom {
            background: #FFFFFF;
            color: #0F172A;
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 24px;
            transition: box-shadow 0.25s ease, transform 0.25s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 6px 20px rgba(15, 23, 42, 0.04);
        }

        .card-custom:hover {
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
            transform: translateY(-2px);
        }

        .card-custom-vs {
            background: #FFFFFF;
            color: #0F172A;
            border: 1px solid rgba(163, 0, 48, 0.18);
            border-top: 4px solid #A30030;
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 24px;
            transition: box-shadow 0.25s ease, transform 0.25s ease;
            box-shadow: 0 4px 20px rgba(163, 0, 48, 0.06);
        }

        .card-custom-vs:hover {
            box-shadow: 0 12px 30px rgba(163, 0, 48, 0.14);
            transform: translateY(-2px);
        }

        .card-kpi {
            background: #0F172A;
            color: #FFFFFF;
            border-top: 4px solid #A30030;
        }

        .card-kpi h4 {
            color: #FFFFFF;
            font-weight: 800;
            font-size: 1.8rem;
        }

        .kpi-sub-title {
            color: #A30030 !important;
            font-weight: 700;
            font-size: 1rem;
        }

        .kpi-sub-value {
            color: #0F172A !important;
            font-weight: 700;
            font-size: 1.4rem;
        }

        /* KPI CARD MODERN (Light Theme with Category Accents) */
        .kpi-card {
            background: #FFFFFF;
            border-radius: 18px;
            padding: 20px 18px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            background: var(--kpi-accent, #A30030);
            opacity: 0.95;
        }

        .kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
            border-color: rgba(203, 213, 225, 0.9);
        }

        .kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-bottom: 14px;
            transition: transform 0.22s ease;
        }

        .kpi-card:hover .kpi-icon {
            transform: scale(1.08);
        }

        .kpi-label {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
            min-height: 32px;
            line-height: 1.3;
            white-space: normal;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .kpi-value {
            color: #0F172A;
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        /* Distinct Harmonious Color Themes for the 6 KPIs */
        .kpi-card.kpi-theme-mandatory {
            --kpi-accent: #E11D48;
        }

        .kpi-card.kpi-theme-mandatory .kpi-icon {
            background: #FFE4E6;
            color: #E11D48;
        }

        .kpi-card.kpi-theme-kip {
            --kpi-accent: #059669;
        }

        .kpi-card.kpi-theme-kip .kpi-icon {
            background: #D1FAE5;
            color: #059669;
        }

        .kpi-card.kpi-theme-no-escalate {
            --kpi-accent: #2563EB;
        }

        .kpi-card.kpi-theme-no-escalate .kpi-icon {
            background: #DBEAFE;
            color: #2563EB;
        }

        .kpi-card.kpi-theme-dummy {
            --kpi-accent: #D97706;
        }

        .kpi-card.kpi-theme-dummy .kpi-icon {
            background: #FEF3C7;
            color: #D97706;
        }

        .kpi-card.kpi-theme-double {
            --kpi-accent: #7C3AED;
        }

        .kpi-card.kpi-theme-double .kpi-icon {
            background: #EDE9FE;
            color: #7C3AED;
        }

        .kpi-card.kpi-theme-salah-tujuan {
            --kpi-accent: #0891B2;
        }

        .kpi-card.kpi-theme-salah-tujuan .kpi-icon {
            background: #CFFAFE;
            color: #0891B2;
        }

        /* Additional Themes for Mobile / Dynamic Categories */
        .kpi-card.kpi-theme-case-id {
            --kpi-accent: #DC2626;
        }
        .kpi-card.kpi-theme-case-id .kpi-icon {
            background: #FEE2E2;
            color: #DC2626;
        }

        .kpi-card.kpi-theme-kip-symptomp {
            --kpi-accent: #D97706;
        }
        .kpi-card.kpi-theme-kip-symptomp .kpi-icon {
            background: #FEF3C7;
            color: #D97706;
        }

        .kpi-card.kpi-theme-salah-eskalasi {
            --kpi-accent: #0D9488;
        }
        .kpi-card.kpi-theme-salah-eskalasi .kpi-icon {
            background: #CCFBF1;
            color: #0D9488;
        }

        .kpi-card.kpi-theme-isl {
            --kpi-accent: #4F46E5;
        }
        .kpi-card.kpi-theme-isl .kpi-icon {
            background: #E0E7FF;
            color: #4F46E5;
        }

        .kpi-card.kpi-theme-osl {
            --kpi-accent: #9333EA;
        }
        .kpi-card.kpi-theme-osl .kpi-icon {
            background: #F3E8FF;
            color: #9333EA;
        }

        .kpi-card.kpi-theme-generic {
            --kpi-accent: #E11D48;
        }
        .kpi-card.kpi-theme-generic .kpi-icon {
            background: #FFE4E6;
            color: #E11D48;
        }

        /* Distinct Color Theme for Total Bad Tiket */
        .kpi-card.kpi-theme-total {
            --kpi-accent: #880026;
        }

        .kpi-card.kpi-theme-total .kpi-icon {
            background: #FCE7EC;
            color: #880026;
        }

        /* 7-KPI Cards Responsive Grid Layout */
        .kpi-grid-7 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 575.98px) {
            .kpi-grid-7 > .kpi-theme-total {
                grid-column: span 2;
            }
        }

        @media (min-width: 576px) and (max-width: 767.98px) {
            .kpi-grid-7 {
                grid-template-columns: repeat(3, 1fr);
            }
            .kpi-grid-7 > .kpi-theme-total {
                grid-column: span 3;
            }
        }

        @media (min-width: 768px) and (max-width: 1199.98px) {
            .kpi-grid-7 {
                grid-template-columns: repeat(4, 1fr);
                gap: 14px;
            }
        }

        @media (min-width: 1200px) {
            .kpi-grid-7 {
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                gap: 14px;
            }

            .kpi-grid-7 .kpi-card {
                padding: 18px 12px;
            }

            .kpi-grid-7 .kpi-label {
                font-size: 0.68rem;
                min-height: 28px;
            }

            .kpi-grid-7 .kpi-value {
                font-size: 1.85rem;
            }
        }

        @media (min-width: 1400px) {
            .kpi-grid-7 {
                gap: 16px;
            }

            .kpi-grid-7 .kpi-card {
                padding: 20px 16px;
            }

            .kpi-grid-7 .kpi-label {
                font-size: 0.72rem;
                min-height: 32px;
            }

            .kpi-grid-7 .kpi-value {
                font-size: 2.1rem;
            }
        }

        #topAgentTable .empty-state,
        #modalTableBody .empty-state {
            color: #64748B;
        }

        .btn-download-chart {
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-download-chart:hover {
            background: #A30030;
            border-color: #A30030;
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(163, 0, 48, 0.25);
        }

        .form-select,
        .form-control {
            background-color: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            color: #1E293B;
            font-size: 0.84rem;
            font-weight: 500;
            border-radius: 10px;
            padding: 8px 12px;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        .form-select:focus,
        .form-control:focus {
            background-color: #FFFFFF;
            border-color: #A30030;
            box-shadow: 0 0 0 3px rgba(163, 0, 48, 0.12);
            outline: none;
            color: #0F172A;
        }

        .btn-primary-gradient {
            background: linear-gradient(135deg, #A30030 0%, #C2184B 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 8px 22px;
            box-shadow: 0 4px 12px rgba(163, 0, 48, 0.25);
            transition: all 0.2s ease;
        }

        .btn-primary-gradient:hover {
            background: linear-gradient(135deg, #880026 0%, #A30030 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(163, 0, 48, 0.35);
            color: #FFFFFF;
        }

        .btn-outline-clean {
            background: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            color: #475569;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 8px 18px;
            transition: all 0.2s ease;
        }

        .btn-outline-clean:hover {
            background: #F1F5F9;
            border-color: #94A3B8;
            color: #1E293B;
        }

        .text-glow-red {
            color: #A30030 !important;
        }

        .text-navy {
            color: #0F172A !important;
        }

        .table-custom-clean {
            width: 100%;
            color: #0F172A !important;
        }

        .table-custom-clean th {
            background: linear-gradient(135deg, #7E0025 0%, #A30030 100%) !important;
            color: #FFFFFF !important;
            padding: 13px 16px;
            font-weight: 600;
            font-size: 0.82rem;
            letter-spacing: 0.02em;
        }

        .table-custom-clean td {
            padding: 12px 16px;
            border-bottom: 1px solid #F1F5F9;
            color: #334155 !important;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .table-custom-clean tr:hover td {
            background-color: #F8FAFC;
        }

        .agent-name-style {
            color: #0F172A !important;
            font-weight: 700;
        }

        .unit-name-style {
            color: #475569 !important;
            font-weight: 500;
        }

        .clickable-ticket {
            color: #A30030;
            text-decoration: underline;
            cursor: pointer;
        }

        .clickable-ticket:hover {
            color: #7E0025;
        }

        .modal-content {
            color: #0F172A !important;
            border-radius: 18px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
        }

        .modal-table th {
            background: linear-gradient(135deg, #7E0025 0%, #A30030 100%) !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        /* Toggle sembunyikan kolom Detil Bad Ticket (M) / Notes by Solver (N) -- khusus superadmin */
        #agentDetailTable.hide-col-detil .col-detil-m {
            display: none;
        }

        #agentDetailTable.hide-col-notes .col-notes-n {
            display: none;
        }

        /* ===================== BREAKDOWN AGENT MODERN STYLES ===================== */
        .card-highest-agent {
            background: #FFFFFF;
            border: 1px solid rgba(225, 29, 72, 0.22);
            border-top: 4px solid #E11D48;
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: 0 4px 18px rgba(225, 29, 72, 0.05);
            transition: box-shadow 0.25s ease, transform 0.25s ease;
        }

        .card-highest-agent:hover {
            box-shadow: 0 10px 28px rgba(225, 29, 72, 0.12);
            transform: translateY(-2px);
        }

        .card-lowest-agent {
            background: #FFFFFF;
            border: 1px solid rgba(16, 185, 129, 0.22);
            border-top: 4px solid #10B981;
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: 0 4px 18px rgba(16, 185, 129, 0.05);
            transition: box-shadow 0.25s ease, transform 0.25s ease;
        }

        .card-lowest-agent:hover {
            box-shadow: 0 10px 28px rgba(16, 185, 129, 0.12);
            transform: translateY(-2px);
        }

        .badge-header-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .badge-icon-rose {
            background: #FFE4E6;
            color: #E11D48;
        }

        .badge-icon-emerald {
            background: #D1FAE5;
            color: #059669;
        }

        .badge-icon-navy {
            background: #FFF1F2;
            color: #A30030;
        }

        .badge-pill-danger {
            background: #FFF1F2;
            color: #E11D48;
            border: 1px solid #FECDD3;
            border-radius: 20px;
            font-size: 0.72rem;
            padding: 4px 10px;
            font-weight: 600;
        }

        .badge-pill-success {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #A7F3D0;
            border-radius: 20px;
            font-size: 0.72rem;
            padding: 4px 10px;
            font-weight: 600;
        }

        .badge-rank {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 26px;
            border-radius: 8px;
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0 6px;
        }

        .rank-gold {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(217, 119, 6, 0.35);
        }

        .rank-silver {
            background: linear-gradient(135deg, #94A3B8 0%, #64748B 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(100, 116, 139, 0.25);
        }

        .rank-bronze {
            background: linear-gradient(135deg, #D97706 0%, #B45309 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(180, 83, 9, 0.25);
        }

        .rank-normal {
            background: #F1F5F9;
            color: #475569;
        }

        .breakdown-legend-bar {
            background: #FFFFFF;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .legend-chip {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .legend-chip-up {
            background: #FFF1F2;
            color: #E11D48;
            border: 1px solid #FECDD3;
        }

        .legend-chip-down {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #A7F3D0;
        }

        .legend-chip-stable {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .breakdown-filter-toolbar {
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 12px;
        }

        .avatar-initials {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: linear-gradient(135deg, #FFF1F2 0%, #FFE4E6 100%);
            color: #A30030;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            flex-shrink: 0;
            border: 1px solid rgba(163, 0, 48, 0.15);
        }

        .badge-growth-chip {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .growth-up {
            background: #FFF1F2;
            color: #E11D48;
            border: 1px solid #FECDD3;
        }

        .growth-down {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #A7F3D0;
        }

        .growth-stable {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .btn-detail-pill {
            background: #FFFFFF;
            border: 1.5px solid #E2E8F0;
            color: #A30030;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-detail-pill:hover {
            background: #A30030;
            color: #FFFFFF;
            border-color: #A30030;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(163, 0, 48, 0.25);
        }

        .table-clean-rose th {
            background: linear-gradient(135deg, #881337 0%, #E11D48 100%) !important;
            color: #FFFFFF !important;
        }

        .table-clean-emerald th {
            background: linear-gradient(135deg, #065F46 0%, #059669 100%) !important;
            color: #FFFFFF !important;
        }

        .breakdown-table-scroll {
            scrollbar-width: thin;
            scrollbar-color: #CBD5E1 #F8FAFC;
        }

        .breakdown-table-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .breakdown-table-scroll::-webkit-scrollbar-track {
            background: #F8FAFC;
            border-radius: 8px;
        }

        .breakdown-table-scroll::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 8px;
        }

        .breakdown-table-scroll::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* ===================== BANDINGKAN PERIODE & EXECUTIVE SUMMARY ===================== */
        .card-executive-summary {
            background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-top: 4px solid #A30030;
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(163, 0, 48, 0.05), 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .badge-exec-tag {
            background: linear-gradient(135deg, #7E0025 0%, #A30030 100%);
            color: #FFFFFF;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .executive-metric-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .executive-metric-card:hover {
            border-color: #CBD5E1;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .executive-narrative-box {
            background: #FFFFFF;
            border-left: 4px solid #A30030;
            border-radius: 0 12px 12px 0;
            padding: 16px 20px;
            color: #334155;
            font-size: 0.88rem;
            line-height: 1.65;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .cmp-kpi-card-a {
            background: #FFFFFF;
            border: 1px solid rgba(163, 0, 48, 0.18);
            border-left: 4px solid #A30030;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(163, 0, 48, 0.04);
            transition: all 0.25s ease;
        }

        .cmp-kpi-card-a:hover {
            box-shadow: 0 8px 24px rgba(163, 0, 48, 0.1);
            transform: translateY(-2px);
        }

        .cmp-kpi-card-b {
            background: #FFFFFF;
            border: 1px solid rgba(37, 99, 235, 0.18);
            border-left: 4px solid #2563EB;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(37, 99, 235, 0.04);
            transition: all 0.25s ease;
        }

        .cmp-kpi-card-b:hover {
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.1);
            transform: translateY(-2px);
        }

        .cmp-kpi-card-growth {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-left: 4px solid #10B981;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
            transition: all 0.25s ease;
        }

        .cmp-kpi-card-growth:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
            transform: translateY(-2px);
        }

        .recommendation-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .recommendation-pill-danger {
            background: #FFF1F2;
            color: #9F1239;
            border: 1px solid #FECDD3;
        }

        .recommendation-pill-success {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .recommendation-pill-info {
            background: #EFF6FF;
            color: #1E40AF;
            border: 1px solid #BFDBFE;
        }

        /* ===================== RESPONSIVE / MOBILE ===================== */
        .mobile-topbar {
            display: none;
            align-items: center;
            justify-content: space-between;
            background: #FFFFFF;
            border-bottom: 3px solid #A30030;
            padding: 12px 16px;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .mobile-topbar .btn-hamburger {
            background: transparent;
            border: none;
            color: #1C2541;
            font-size: 1.3rem;
            padding: 4px 8px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1045;
        }

        .sidebar-overlay.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            .mobile-topbar {
                display: flex;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.28s ease;
                z-index: 1050;
                width: 240px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 16px;
            }

            .kpi-value {
                font-size: 1.5rem;
            }

            .kpi-label {
                font-size: 0.65rem;
            }

            .kpi-card {
                padding: 16px 14px;
            }

            .card-custom,
            .card-custom-vs {
                padding: 16px;
            }

            h2.fw-bold {
                font-size: 1.4rem;
            }

            .card-custom-vs .row.g-2.justify-content-end>div {
                margin-bottom: 6px;
            }
        }

        @media (max-width: 575.98px) {
            .search-sm-box {
                max-width: 100%;
            }

            .btn-download-chart {
                font-size: 0.68rem;
                padding: 4px 8px;
            }
        }

        /* Badge kustom pengganti Bootstrap bg-secondary/bg-dark.
       Bootstrap 5.3 menggunakan CSS variable (rgba(var(--bs-secondary-rgb)))
       yang sering GAGAL dibaca oleh html2canvas sehingga tampil HITAM PEKAT
       saat diunduh sebagai PNG. Warna solid inline di bawah ini aman untuk html2canvas. */
        .badge-solid-gray {
            background-color: #6c757d !important;
            color: #ffffff !important;
            display: inline-block;
        }

        
        #watermarkOverlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 100000;
            background-repeat: repeat;
        }
    
        /* ===================== BREAKDOWN KIP STYLES ===================== */
        .card-kip-summary {
            background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-top: 4px solid #A30030;
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(163, 0, 48, 0.05), 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .kip-metric-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .kip-metric-card:hover {
            border-color: #CBD5E1;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .kip-narrative-box {
            background: #FFFFFF;
            border-left: 4px solid #A30030;
            border-radius: 0 12px 12px 0;
            padding: 18px 22px;
            color: #334155;
            font-size: 0.88rem;
            line-height: 1.68;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .kip-action-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 14px 16px;
            height: 100%;
            transition: all 0.2s ease;
        }

        .kip-action-card:hover {
            border-color: rgba(163, 0, 48, 0.3);
            box-shadow: 0 4px 14px rgba(163, 0, 48, 0.06);
            transform: translateY(-2px);
        }

        .kip-tag-detail {
            display: inline-block;
            background: rgba(225, 29, 72, 0.07);
            color: #BE123C;
            border: 1px solid rgba(225, 29, 72, 0.18);
            border-radius: 8px;
            padding: 4px 9px;
            font-size: 0.77rem;
            font-weight: 500;
            line-height: 1.35;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .kip-tag-notes {
            display: inline-block;
            background: rgba(37, 99, 235, 0.07);
            color: #1D4ED8;
            border: 1px solid rgba(37, 99, 235, 0.18);
            border-radius: 8px;
            padding: 4px 9px;
            font-size: 0.77rem;
            font-weight: 500;
            line-height: 1.35;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .kip-badge-rank {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .kip-badge-rank-1 { background: #FEF3C7; color: #B45309; border: 1px solid #FCD34D; }
        .kip-badge-rank-2 { background: #E2E8F0; color: #475569; border: 1px solid #CBD5E1; }
        .kip-badge-rank-3 { background: #FFEDD5; color: #C2410C; border: 1px solid #FDBA74; }
        .kip-badge-rank-default { background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; }

        .table-kip-breakdown th {
            background-color: #0F172A !important;
            color: #FFFFFF !important;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 12px 14px;
            border: none;
            white-space: nowrap;
        }

        .table-kip-breakdown td {
            font-size: 0.82rem;
            padding: 12px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #E2E8F0;
        }

        .table-kip-breakdown tr:hover td {
            background-color: #F8FAFC;
        }



        /* ===================== BREAKDOWN AGENT REDESIGN 2.0 ===================== */
        .kpi-exec-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (min-width: 768px) {
            .kpi-exec-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (min-width: 1200px) {
            .kpi-exec-grid {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        .kpi-exec-card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 18px 16px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .kpi-exec-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
        }

        .kpi-exec-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            background: var(--exec-accent, #A30030);
        }

        .kpi-exec-card .kpi-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            margin-bottom: 12px;
        }

        .kpi-exec-card .kpi-label {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .kpi-exec-card .kpi-val {
            color: #0F172A;
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .smart-action-card {
            background: linear-gradient(135deg, rgba(255, 241, 242, 0.6) 0%, #FFFFFF 100%);
            border: 1px solid rgba(163, 0, 48, 0.22);
            border-left: 4.5px solid #A30030;
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 4px 18px rgba(163, 0, 48, 0.04);
            margin-bottom: 24px;
        }

        .pill-toggle-btn {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 0.76rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pill-toggle-btn.active {
            background: #A30030;
            color: #FFFFFF;
            border-color: #A30030;
            box-shadow: 0 2px 8px rgba(163, 0, 48, 0.25);
        }

        .progress-populasi-bar {
            height: 8px;
            border-radius: 10px;
            background: #FEE2E2;
            overflow: hidden;
            display: flex;
            width: 100%;
        }

        .progress-populasi-fill {
            background: #10B981;
            height: 100%;
            transition: width 0.4s ease;
        }

        .kip-stat-pill {
            display: inline-flex;
            align-items: center;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #334155;
            max-width: 100%;
        }

        /* ===================== MATA BRAND LOGO & THEME TOGGLE ===================== */
        .mata-header-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.2));
        }

        .mata-header-logo:hover {
            transform: scale(1.08) rotate(2deg);
        }

        .clickable-exec-card {
            transition: all 0.22s ease !important;
        }

        .clickable-exec-card:hover {
            transform: translateY(-4px) scale(1.015) !important;
            box-shadow: 0 10px 24px rgba(217, 119, 6, 0.18) !important;
            border-color: #D97706 !important;
        }

        /* 3-columns grid for Executive Summary KPI Cards (Total Bad Tiket, Uniq Bad Tiket Agent, Top Problematic KIP) */
        @media (min-width: 992px) {
            .kpi-exec-grid {
                grid-template-columns: repeat(3, 1fr) !important;
            }
        }

        /* ===================== DOMAIN SWITCHER (FIXED VS MOBILE) ===================== */
        .domain-switch-container {
            display: inline-flex;
            align-items: center;
        }

        .domain-switch-pill {
            display: inline-flex;
            align-items: center;
            background: #F1F5F9;
            padding: 3px;
            border-radius: 30px;
            border: 1px solid #E2E8F0;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.06);
            gap: 3px;
        }

        .domain-btn {
            border: none;
            background: transparent;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748B;
            cursor: pointer;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            line-height: 1.2;
            outline: none;
            user-select: none;
        }

        .domain-btn:hover:not(.active) {
            color: #1E293B;
            background: rgba(255,255,255,0.7);
        }

        .domain-btn.active.btn-domain-fixed {
            background: linear-gradient(135deg, #800020 0%, #A30030 100%);
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(128, 0, 32, 0.35);
        }

        .domain-btn.active.btn-domain-mobile {
            background: linear-gradient(135deg, #0284C7 0%, #2563EB 100%);
            color: #FFFFFF;
            box-shadow: 0 3px 10px rgba(2, 132, 199, 0.35);
        }

        /* Sidebar Domain Switcher */
        .sidebar-domain-wrapper {
            padding: 12px 14px 10px 14px;
            margin-bottom: 6px;
            border-bottom: 1px solid #F1F5F9;
            transition: all 0.2s ease;
        }

        .sidebar-domain-header {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94A3B8;
            margin-bottom: 8px;
            padding-left: 2px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-domain-pill {
            display: flex;
            background: #F8FAFC;
            padding: 3px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            gap: 3px;
        }

        .s-domain-btn {
            flex: 1;
            border: none;
            background: transparent;
            padding: 6px 8px;
            border-radius: 8px;
            font-size: 0.76rem;
            font-weight: 600;
            color: #64748B;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            outline: none;
            user-select: none;
        }

        .s-domain-btn:hover:not(.active) {
            color: #1E293B;
            background: rgba(255,255,255,0.9);
        }

        .s-domain-btn.active.btn-domain-fixed {
            background: linear-gradient(135deg, #800020 0%, #A30030 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(128, 0, 32, 0.3);
        }

        .s-domain-btn.active.btn-domain-mobile {
            background: linear-gradient(135deg, #0284C7 0%, #2563EB 100%);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.3);
        }

        /* Minimized sidebar behavior */
        #dashboard-wrapper.sidebar-minimized .sidebar-domain-wrapper {
            padding: 8px 6px;
        }
        #dashboard-wrapper.sidebar-minimized .sidebar-domain-header {
            display: none;
        }
        #dashboard-wrapper.sidebar-minimized .sidebar-domain-pill {
            flex-direction: column;
            padding: 2px;
        }
        #dashboard-wrapper.sidebar-minimized .s-domain-btn {
            padding: 8px 4px;
        }
        #dashboard-wrapper.sidebar-minimized .s-domain-btn span {
            display: none;
        }

        /* Badge Domain Indicator */
        .badge-domain-indicator {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            transition: all 0.25s ease;
        }
        .badge-domain-indicator.fixed {
            background: rgba(128, 0, 32, 0.08);
            color: #800020;
            border: 1px solid rgba(128, 0, 32, 0.22);
        }
        .badge-domain-indicator.mobile {
            background: rgba(2, 132, 199, 0.1);
            color: #0284C7;
            border: 1px solid rgba(2, 132, 199, 0.28);
        }

        .badge-domain-chip {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }
        .badge-domain-chip.fixed {
            background: #800020;
            color: #FFFFFF;
        }
        .badge-domain-chip.mobile {
            background: #0284C7;
            color: #FFFFFF;
        }

    
                /* ========================================================
           PRINT STYLESHEET (OPTIMAL UNTUK CETAK & SIMPAN PDF)
           - Menghilangkan URL / Timestamp Browser (margin: 0)
           - Mengoptimalkan Ruang Halaman 1 agar Executive Summary Masuk
           ======================================================== */
        @page {
            size: A4 portrait;
            margin: 0 !important; /* Menghilangkan URL script.google.com dan timestamp default browser */
        }

        @media print {
            /* 1. Sembunyikan elemen navigasi, shell aplikasi, modal, dan elemen web redundan */
            .top-header-bar,
            .sidebar,
            .sidebar-overlay,
            .mobile-topbar,
            .btn,
            button,
            .btn-close,
            #login-container,
            .modal,
            .modal-backdrop,
            #watermarkCanvas,
            #watermarkOverlay,
            .domain-switch-container,
            .domain-switch-pill,
            .no-print,
            body.printing-compare .compare-page-header-web {
                display: none !important;
            }

            /* Sembunyikan semua sub-halaman yang tidak sedang dicetak */
            body.printing-userguide #page-dashboard,
            body.printing-userguide #page-breakdown-agent,
            body.printing-userguide #page-breakdown-kip,
            body.printing-userguide #page-compare-range,
            body.printing-userguide #page-user-management,
            body.printing-userguide #page-activity-log {
                display: none !important;
            }

            body.printing-compare #page-dashboard,
            body.printing-compare #page-breakdown-agent,
            body.printing-compare #page-breakdown-kip,
            body.printing-compare #page-user-guide,
            body.printing-compare #page-user-management,
            body.printing-compare #page-activity-log {
                display: none !important;
            }

            .main-content > div[style*="display: none"],
            .main-content > div[style*="display:none"] {
                display: none !important;
            }

            /* 2. Reset Body & HTML dengan padding aman 10mm 12mm */
            html, body {
                background: #FFFFFF !important;
                color: #0F172A !important;
                margin: 0 !important;
                padding: 10mm 12mm !important;
                width: 100% !important;
                height: auto !important;
                min-height: auto !important;
                overflow: visible !important;
                font-size: 8.8pt !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                box-sizing: border-box !important;
            }

            #dashboard-wrapper {
                display: block !important;
                opacity: 1 !important;
                min-height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* 3. Reset Main Content Wrapper */
            .main-content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                min-height: auto !important;
                background: #FFFFFF !important;
                box-sizing: border-box !important;
            }

            /* 4. Pastikan Halaman Target Cetak Tampil Penuh */
            body.printing-userguide #page-user-guide,
            body.printing-compare #page-compare-range {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            /* Header banner resmi khusus cetak */
            .print-header-banner {
                display: block !important;
                margin-bottom: 8px !important;
                padding-bottom: 6px !important;
                border-bottom: 1.5px solid #CBD5E1 !important;
            }

            /* 5. Nonaktifkan Sticky Positioning agar tidak overflow */
            .sticky-top {
                position: static !important;
                top: auto !important;
            }

            /* 6. Kompaksi Card Parameter Pengaturan Perbandingan (Hemat Ruang Halaman 1) */
            body.printing-compare #page-compare-range .compare-filter-card {
                padding: 6px 10px !important;
                margin-bottom: 8px !important;
                border-radius: 8px !important;
                background: #F8FAFC !important;
                border: 1px solid #E2E8F0 !important;
                box-shadow: none !important;
            }
            body.printing-compare #page-compare-range .compare-filter-card .compare-filter-header {
                display: none !important; /* Sembunyikan header card filter di print agar hemat ruang */
            }
            body.printing-compare #page-compare-range .compare-filter-card .row.g-3 {
                --bs-gutter-y: 3px !important;
                --bs-gutter-x: 6px !important;
                margin: 0 !important;
            }
            body.printing-compare #page-compare-range .compare-filter-card .col-lg-2,
            body.printing-compare #page-compare-range .compare-filter-card .col-md-4,
            body.printing-compare #page-compare-range .compare-filter-card .col-6 {
                width: 25% !important; /* 4 kolom parameter per baris */
                flex: 0 0 25% !important;
                max-width: 25% !important;
                padding: 1px 4px !important;
            }
            body.printing-compare #page-compare-range .compare-filter-card .form-label {
                font-size: 6.8pt !important;
                margin-bottom: 1px !important;
                color: #64748B !important;
                font-weight: 700 !important;
                text-transform: uppercase;
                letter-spacing: 0.02em;
            }
            body.printing-compare #page-compare-range .compare-filter-card .form-select {
                border: 1px solid #CBD5E1 !important;
                background-image: none !important;
                padding: 2px 6px !important;
                font-size: 7.5pt !important;
                height: 22px !important;
                line-height: 1.2 !important;
                color: #0F172A !important;
                appearance: none !important;
                -webkit-appearance: none !important;
                background-color: #FFFFFF !important;
                border-radius: 4px !important;
            }

            /* 7. Executive Summary Styling saat Print (Muat Sempurna di Halaman 1) */
            body.printing-compare #page-compare-range #compareExecutiveSummaryRow {
                display: block !important;
                margin-top: 0 !important;
                margin-bottom: 8px !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
            body.printing-compare .card-executive-summary {
                padding: 10px 14px !important;
                border-radius: 10px !important;
                margin-bottom: 8px !important;
                box-shadow: none !important;
                border: 1px solid #E2E8F0 !important;
            }
            body.printing-compare #page-compare-range #compareExecutiveSummaryRow .executive-metric-card {
                padding: 8px 10px !important;
                border-radius: 8px !important;
                background: #F8FAFC !important;
                border: 1px solid #E2E8F0 !important;
            }
            body.printing-compare #page-compare-range #compareExecutiveSummaryRow .executive-metric-card h3 {
                font-size: 1.25rem !important;
                margin-bottom: 2px !important;
            }
            body.printing-compare #page-compare-range #compareExecutiveSummaryRow .executive-metric-card h4 {
                font-size: 0.95rem !important;
                margin-bottom: 2px !important;
            }
            body.printing-compare #page-compare-range .executive-narrative-box {
                padding: 8px 12px !important;
                margin-top: 6px !important;
                margin-bottom: 6px !important;
                font-size: 8pt !important;
                line-height: 1.45 !important;
                border-radius: 6px !important;
            }

            /* 8. Trio Result Cards (Bulan A, Bulan B, Delta Variance) */
            #page-compare-range #compareResultRow {
                margin-top: 4px !important;
                margin-bottom: 8px !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
            #page-compare-range #compareResultRow .col-lg-4,
            #page-compare-range #compareResultRow .col-md-12 {
                width: 33.333% !important;
                flex: 0 0 33.333% !important;
                max-width: 33.333% !important;
                padding: 0 4px !important;
            }

            /* Sub-grid 4 kartu Executive Summary */
            #page-compare-range #compareExecutiveSummaryRow .col-xl-3,
            #page-compare-range #compareExecutiveSummaryRow .col-md-6 {
                width: 25% !important;
                flex: 0 0 25% !important;
                max-width: 25% !important;
                padding: 0 4px !important;
            }

            /* 9. Card Styling Umum */
            .card-custom {
                box-shadow: none !important;
                border: 1px solid #CBD5E1 !important;
                border-radius: 10px !important;
                margin-bottom: 10px !important;
                padding: 10px 12px !important;
                background: #FFFFFF !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            /* 10. Table Styling */
            .table {
                border-color: #CBD5E1 !important;
                width: 100% !important;
                font-size: 8pt !important;
            }
            .table th, .table td {
                background-color: transparent !important;
                color: #0F172A !important;
                border-color: #E2E8F0 !important;
                padding: 4px 6px !important;
            }
            .table thead th, .table-light {
                background-color: #F1F5F9 !important;
                font-weight: 700 !important;
            }

            /* Badges & Canvas */
            .badge {
                border: 1px solid #CBD5E1 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            canvas {
                max-width: 100% !important;
                height: auto !important;
            }

            /* Pisahkan grafik ke halaman berikutnya dengan rapi */
            body.printing-compare #compareChartRow {
                page-break-before: always !important;
                break-before: page !important;
            }

            /* Hindari potongan blok utama */
            #compareSanggahanBoxRow,
            #compareChartRow,
            #compareCategoryRow {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
                margin-top: 6px !important;
                margin-bottom: 8px !important;
            }

            
            #page-user-guide .col-lg-8,
            #page-user-guide .col-lg-4 {
                width: 100% !important;
                flex: 0 0 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
            #page-user-guide .col-xl-3, #page-user-guide .col-lg-3 {
                width: 25% !important;
                flex: 0 0 25% !important;
                max-width: 25% !important;
                padding: 4px !important;
            }
            #page-user-guide .col-md-6, #page-user-guide .col-6 {
                width: 50% !important;
                flex: 0 0 50% !important;
                max-width: 50% !important;
                padding: 4px !important;
            }
        }
    </style>
    <script nonce="{{ $cspNonce ?? '' }}">
        // Data inisial (diset null agar respon awal HTML ringan ~1.4MB dan cepat <50ms)
        window.__INITIAL_DASHBOARD_DATA__ = null;

        // Bridge kompatibilitas google.script.run untuk lingkungan PHP/Laravel & Vercel
        if (typeof google === 'undefined' || !google.script) {
            window.google = window.google || {};
            (function () {
                const gasExecUrl = 'https://script.google.com/macros/s/AKfycbzsATpz5NB3a6LXaeilqp0cBiIBigCwp5hPzvo88kJqLtEZN8fmp_bZW8Xy-G7KEJJ5/exec';

                function executeApiCall(action, params, onSuccess, onFail) {
                    if (action === 'getDashboardData') {
                        // Tarik data dashboard dari Laravel backend terlindungi
                        fetch('/mata-api/dashboard-data')
                            .then(r => {
                                if (r.status === 401) {
                                    throw new Error('Sesi login telah berakhir atau belum valid.');
                                }
                                if (!r.ok) throw new Error('Laravel HTTP ' + r.status);
                                return r.json();
                            })
                            .then(data => {
                                if (onSuccess) onSuccess(data);
                            })
                            .catch(err => {
                                console.warn('Fetch dataset gagal:', err);
                                if (onFail) onFail(err);
                                else console.error('Gagal memuat dataset dashboard:', err);
                            });
                        return;
                    }

                    // Panggilan RPC (validateLogin, requestAccess, getUsers, logActivity, dll.)
                    // Diproses langsung oleh backend Laravel (100% Bebas CORS & Instan)
                    const payload = Object.assign({ action: action }, params || {});
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                    fetch('/mata-api/rpc', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(r => {
                        if (action === 'sendTelegramReport' || action === 'previewTelegramReport' || action === 'setUserTelegramAccess') {
                            return r.json().catch(() => ({ success: false, error: 'HTTP ' + r.status }));
                        }
                        if (!r.ok) throw new Error('HTTP ' + r.status);
                        return r.json();
                    })
                    .then(res => {
                        if (onSuccess) onSuccess(res);
                    })
                    .catch(err => {
                        if (action === 'sendTelegramReport' || action === 'previewTelegramReport' || action === 'setUserTelegramAccess') {
                            if (onFail) onFail(err);
                            else console.error('RPC error [' + action + ']:', err);
                            return;
                        }
                        console.warn('POST RPC error [' + action + '], mencoba fallback GET...', err);
                        let qUrl = '/mata-api/rpc?action=' + encodeURIComponent(action);
                        for (const k in payload) {
                            if (k !== 'action' && payload[k] !== undefined && payload[k] !== null) {
                                qUrl += '&' + encodeURIComponent(k) + '=' + encodeURIComponent(payload[k]);
                            }
                        }
                        fetch(qUrl)
                            .then(r => r.json())
                            .then(res => {
                                if (onSuccess) onSuccess(res);
                            })
                            .catch(fallbackErr => {
                                if (onFail) onFail(fallbackErr);
                                else console.error('RPC error [' + action + ']:', fallbackErr);
                            });
                    });
                }

                function createRunner(successCb, failCb) {
                    const runner = {
                        withSuccessHandler: function (cb) {
                            return createRunner(cb, failCb);
                        },
                        withFailureHandler: function (cb) {
                            return createRunner(successCb, cb);
                        },
                        getDashboardData: function () {
                            executeApiCall('getDashboardData', {}, successCb, failCb);
                        },
                        validateLogin: function (username, password) {
                            executeApiCall('validateLogin', { username: username, password: password }, successCb, failCb);
                        },
                        loginUser: function (username, password) {
                            executeApiCall('loginUser', { username: username, password: password }, successCb, failCb);
                        },
                        logActivity: function (username, role, activity) {
                            try {
                                executeApiCall('logActivity', { username: username, role: role, activity: activity });
                            } catch (e) {}
                        },
                        getUsers: function (requester) {
                            executeApiCall('getUsers', { requesterUsername: requester }, successCb, failCb);
                        },
                        getAllUsers: function (requester) {
                            executeApiCall('getAllUsers', { requesterUsername: requester }, successCb, failCb);
                        },
                        addUser: function (currentUser, username, password, role, nama, canSendTelegram) {
                            executeApiCall('addUser', { currentUser: currentUser, username: username, password: password, role: role, nama: nama, canSendTelegram: !!canSendTelegram }, successCb, failCb);
                        },
                        updateUser: function (currentUser, username, password, role, nama, canSendTelegram) {
                            const p = { currentUser: currentUser, username: username, password: password, role: role, nama: nama };
                            if (canSendTelegram !== undefined) p.canSendTelegram = !!canSendTelegram;
                            executeApiCall('updateUser', p, successCb, failCb);
                        },
                        setUserTelegramAccess: function (currentUser, username, canSendTelegram) {
                            executeApiCall('setUserTelegramAccess', { currentUser: currentUser, username: username, canSendTelegram: !!canSendTelegram }, successCb, failCb);
                        },
                        deleteUser: function (currentUser, username) {
                            executeApiCall('deleteUser', { currentUser: currentUser, username: username }, successCb, failCb);
                        },
                        requestAccess: function (namaLengkap, username, password, unit, role) {
                            executeApiCall('requestAccess', { namaLengkap: namaLengkap, username: username, password: password, unit: unit, role: role }, successCb, failCb);
                        },
                        getColumnVisibilitySettings: function (username) {
                            executeApiCall('getColumnVisibilitySettings', { username: username }, successCb, failCb);
                        },
                        setColumnVisibilitySettings: function (username, hideDetil, hideNotes) {
                            executeApiCall('setColumnVisibilitySettings', { username: username, hideDetil: hideDetil, hideNotes: hideNotes }, successCb, failCb);
                        },
                        getPendingRequests: function () {
                            executeApiCall('getPendingRequests', {}, successCb, failCb);
                        },
                        approveUser: function (currentUser, username) {
                            executeApiCall('approveUser', { currentUser: currentUser, username: username, id: username }, successCb, failCb);
                        },
                        approveAllPendingUsers: function (currentUser) {
                            executeApiCall('approveAllPendingUsers', { currentUser: currentUser }, successCb, failCb);
                        },
                        rejectUser: function (currentUser, username) {
                            executeApiCall('rejectUser', { currentUser: currentUser, username: username, id: username }, successCb, failCb);
                        },
                        approveRequest: function (currentUser, id) {
                            executeApiCall('approveRequest', { currentUser: currentUser, id: id, username: id }, successCb, failCb);
                        },
                        rejectRequest: function (currentUser, id) {
                            executeApiCall('rejectRequest', { currentUser: currentUser, id: id, username: id }, successCb, failCb);
                        },
                        getActivityLogs: function (requester) {
                            executeApiCall('getActivityLogs', { requesterUsername: requester }, successCb, failCb);
                        },
                        exportActivityLogs: function (requester) {
                            executeApiCall('exportActivityLogs', { requesterUsername: requester }, successCb, failCb);
                        },
                        sendTelegramReport: function (unit, product, forceRefresh) {
                            executeApiCall('sendTelegramReport', {
                                unit: unit || 'ALL',
                                product: product || 'BOTH',
                                forceRefresh: forceRefresh !== false
                            }, successCb, failCb);
                        },
                        previewTelegramReport: function (unit, product, forceRefresh) {
                            executeApiCall('previewTelegramReport', {
                                unit: unit || 'ALL',
                                product: product || 'BOTH',
                                forceRefresh: forceRefresh !== false
                            }, successCb, failCb);
                        }
                    };

                    if (typeof Proxy !== 'undefined') {
                        return new Proxy(runner, {
                            get: function (target, prop) {
                                if (prop in target) return target[prop];
                                return function (...args) {
                                    executeApiCall(prop, { args: JSON.stringify(args) }, successCb, failCb);
                                };
                            }
                        });
                    }

                    return runner;
                }

                window.google.script = {
                    run: createRunner(null, null)
                };
            })();
        }
    </script>
    <link href="/css/mata-tokens.css" rel="stylesheet">
    <link href="/css/mata-design.css" rel="stylesheet">
    <link href="/css/components/header-sidebar.css" rel="stylesheet">
    <link href="/css/components/filter-bar.css" rel="stylesheet">
    <link href="/css/components/cards-charts.css" rel="stylesheet">
    <link href="/css/components/tables-modals-pages.css" rel="stylesheet">
    <link href="/css/components/login.css" rel="stylesheet">
</head>

<body>

    
    <div id="watermarkOverlay"></div>

    <style nonce="{{ $cspNonce ?? '' }}">
  /* Login styles loaded via /css/components/login.css */

  .filter-panel-card {
    position: relative;
    z-index: 35;
  }
  .filter-panel-card:focus-within,
  .filter-panel-card.dropdown-active {
    z-index: 100 !important;
  }
  .unit-ms-dropdown {
    position: relative;
    width: 100%;
  }
  .unit-ms-dropdown.show {
    z-index: 105 !important;
  }
  .unit-ms-dropdown .form-select {
    cursor: pointer;
    background-color: #fff;
    text-align: left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .unit-ms-menu {
    min-width: 260px;
    max-width: 330px;
    border-radius: 12px;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18), 0 4px 12px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--line, rgba(226, 232, 240, 0.95));
    background-color: var(--surface, #ffffff);
    z-index: 1080 !important;
  }
  .unit-opt-item {
    transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out;
    border-radius: 8px;
    margin-bottom: 3px;
    border: 1px solid transparent;
  }
  .unit-opt-item:hover {
    background-color: #F8FAFC;
  }
  .unit-opt-item.selected {
    background-color: #FFF1F2;
    border-color: rgba(163, 0, 48, 0.18);
  }
  .unit-opt-item .form-check-input {
    cursor: pointer;
    flex-shrink: 0;
    accent-color: #A30030;
  }
  .unit-opt-item .form-check-input:checked {
    background-color: #A30030;
    border-color: #A30030;
  }
  .unit-opt-item .form-check-label {
    cursor: pointer;
    user-select: none;
    font-weight: 500;
    color: #334155;
  }
  .unit-opt-item.selected .form-check-label {
    color: #A30030;
    font-weight: 600;
  }
  .unit-opt-item .check-indicator {
    color: #A30030 !important;
    font-size: 0.82rem;
  }
  .unit-ms-options::-webkit-scrollbar {
    width: 6px;
  }
  .unit-ms-options::-webkit-scrollbar-track {
    background: #F1F5F9;
    border-radius: 4px;
  }
  .unit-ms-options::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 4px;
  }
  .unit-ms-options::-webkit-scrollbar-thumb:hover {
    background: #94A3B8;
  }
</style>


<div id="login-container">
  <div class="login-topbar">
    <button type="button" id="btnLoginThemeToggle" class="login-theme-btn" aria-pressed="false" title="Beralih ke Mode gelap">
      <i class="fa-solid fa-moon" aria-hidden="true"></i>
      <span>Mode gelap</span>
    </button>
  </div>

  <div class="login-stage">
    <div class="login-card">
      <!-- PANEL KIRI (Maroon Gradient Showcase) -->
      <div class="login-left-col">
        <div class="login-deco-circle login-deco-top" aria-hidden="true"></div>
        <div class="login-deco-circle login-deco-bottom" aria-hidden="true"></div>

        <div class="login-brand-content">
          <div class="login-panel-kicker">MONITORING AKURASI TIKET &amp; ACTION</div>
          <h2 class="login-panel-heading">ZERO<br>Bad Ticket</h2>
          <p class="login-panel-desc">Satu Dashboard untuk mendeteksi, memperbaiki, dan mencegah bad tiket berulang.</p>

          <div class="login-illustration-wrapper">
            <svg id="loginIllustration"
                 class="login-illustration-img"
                 viewBox="0 0 220 156"
                 fill="none"
                 xmlns="http://www.w3.org/2000/svg"
                 role="img"
                 aria-label="Monitoring Akurasi Tiket &amp; Action">
              <defs>
                <filter id="loginMockCardShadow" x="-15%" y="-15%" width="130%" height="145%">
                  <feDropShadow dx="0" dy="8" stdDeviation="6" flood-color="#2D0612" flood-opacity="0.28"/>
                </filter>
              </defs>

              <!-- Top Ticket Card (Charcoal) -->
              <g transform="rotate(-8 92 38)" filter="url(#loginMockCardShadow)">
                <rect x="28" y="20" width="124" height="36" rx="8" fill="#2D232A"/>
                <rect x="42" y="31" width="38" height="4.5" rx="2.25" fill="#6F6068"/>
                <rect x="42" y="40" width="24" height="4.5" rx="2.25" fill="#584A52"/>
              </g>

              <!-- Middle Ticket Card (Teal) -->
              <g transform="rotate(-1.5 104 72)" filter="url(#loginMockCardShadow)">
                <rect x="42" y="53" width="124" height="38" rx="8" fill="#0E9B8C"/>
                <rect x="56" y="65" width="34" height="4.5" rx="2.25" fill="rgba(255,255,255,0.48)"/>
                <rect x="56" y="74" width="22" height="4.5" rx="2.25" fill="rgba(255,255,255,0.34)"/>
              </g>

              <!-- Bottom Ticket Card (Coral Rose) -->
              <g filter="url(#loginMockCardShadow)">
                <rect x="56" y="95" width="116" height="38" rx="8" fill="#FF4262"/>
                <rect x="70" y="108" width="10" height="10" rx="5" fill="rgba(255,255,255,0.28)"/>
                <rect x="86" y="110.5" width="36" height="4.5" rx="2.25" fill="rgba(255,255,255,0.36)"/>
              </g>

              <!-- Magnifying Glass & Verification Check -->
              <g filter="url(#loginMockCardShadow)">
                <circle cx="136" cy="76" r="31" fill="rgba(94, 234, 212, 0.28)" stroke="#FFFFFF" stroke-width="6.5"/>
                <line x1="160" y1="100" x2="188" y2="128" stroke="#FFFFFF" stroke-width="7" stroke-linecap="round"/>
                <path d="M123 76 L132 85 L150 66" stroke="#FFFFFF" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
              </g>
            </svg>
          </div>

          <div class="login-feature-grid">
            <div class="login-feature-card">
              <div class="login-feature-icon" aria-hidden="true">
                <i class="fa-solid fa-magnifying-glass"></i>
              </div>
              <div class="login-feature-title">Identify</div>
              <div class="login-feature-desc">Deteksi kesalahan</div>
            </div>
            <div class="login-feature-card">
              <div class="login-feature-icon" aria-hidden="true">
                <i class="fa-regular fa-circle-check"></i>
              </div>
              <div class="login-feature-title">Correct</div>
              <div class="login-feature-desc">Perbaiki tiket</div>
            </div>
            <div class="login-feature-card">
              <div class="login-feature-icon" aria-hidden="true">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
              <div class="login-feature-title">Prevent</div>
              <div class="login-feature-desc">Cegah berulang</div>
            </div>
          </div>

          <div class="login-quote-footer">
            <p class="login-quote-text" id="loginQuote">&ldquo;Perubahan adalah satu-satunya hal yang pasti. Yang membedakan adalah seberapa cepat kita beradaptasi.&rdquo;</p>
          </div>
        </div>
      </div>

      <!-- PANEL KANAN (Form Login) -->
      <div class="login-right-col">
        <div class="login-form-inner">
          <div class="login-brand-header">
            <div class="login-logo-box" aria-hidden="true" title="Dashboard MATA">
              <svg viewBox="0 0 36 24" width="30" height="20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2 12C6.8 4.8 12.6 2 18 2C23.4 2 29.2 4.8 34 12C29.2 19.2 23.4 22 18 22C12.6 22 6.8 19.2 2 12Z" stroke="#FFFFFF" stroke-width="2.4" stroke-linejoin="round"/>
                <circle cx="18" cy="12" r="4.6" fill="#FFFFFF"/>
                <circle cx="19.3" cy="10.7" r="1.5" fill="#8B1A3A"/>
              </svg>
            </div>
            <h1 class="login-brand-title">Dashboard MATA</h1>
          </div>

          <div id="loginAlert" class="login-status-banner d-none" role="alert" aria-live="assertive"></div>

          <div class="login-field-group">
            <label for="loginUser" class="login-field-label">Username</label>
            <div class="login-input-wrap" id="loginUserWrap">
              <i class="fa-regular fa-user login-input-icon" aria-hidden="true"></i>
              <input type="text" id="loginUser" placeholder="Masukkan username" autocomplete="username">
            </div>
            <div id="loginUserError" class="login-field-error d-none" role="alert"></div>
          </div>

          <div class="login-field-group">
            <div class="login-field-head">
              <label for="loginPass" class="login-field-label">Password</label>
              <button type="button" id="btnForgotPassword" onclick="handleForgotPassword()" class="login-forgot-link">Lupa Password?</button>
            </div>
            <div class="login-input-wrap" id="loginPassWrap">
              <i class="fa-solid fa-lock login-input-icon" aria-hidden="true"></i>
              <input type="password" id="loginPass" placeholder="Masukkan password" autocomplete="current-password">
              <button type="button" class="toggle-password-btn" id="togglePasswordBtn" aria-label="Tampilkan password" aria-pressed="false">
                <i class="fa-regular fa-eye" id="togglePasswordIcon" aria-hidden="true"></i>
              </button>
            </div>
            <div id="loginCapsLockWarn" class="login-capslock-warn d-none" role="status" aria-live="polite">
              <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
              <span>Caps Lock aktif</span>
            </div>
            <div id="loginPassError" class="login-field-error d-none" role="alert"></div>
          </div>

          <button type="button" class="login-btn" id="btnLogin" onclick="handleLogin()">
            <span>Login</span> <span aria-hidden="true" style="font-size:1.05rem; line-height:1;">&rarr;</span>
          </button>

          <div class="login-divider"><span>belum punya akses?</span></div>

          <button type="button" class="login-request-btn" id="btnOpenRequestAccess" onclick="openRequestAccessModal()">Request Akses</button>

          <div class="login-footer-meta">
            <div>Sesi berakhir otomatis setelah 15 menit tanpa aktivitas.</div>
            <div>&copy; 2026 Dashboard MATA</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div id="forgot-modal-backdrop" onclick="if(event.target===this) closeForgotPasswordModal()">
  <div class="forgot-card" role="dialog" aria-modal="true" aria-labelledby="forgotModalTitle">
    <div style="text-align:center;">
      <div class="login-modal-badge" aria-hidden="true">
        <i class="fa-solid fa-key"></i>
      </div>
      <h4 id="forgotModalTitle" class="forgot-card-title">Bantuan Password</h4>
      <p class="forgot-card-desc">
        Untuk keamanan sistem MATA, reset atau pemulihan password dilakukan melalui <strong>Superadmin</strong>. Anda juga dapat mengajukan ulang melalui fitur <strong>Request Akses</strong>.
      </p>
    </div>
    <div class="forgot-card-actions">
      <button type="button" class="login-modal-btn-secondary" onclick="closeForgotPasswordModal()">Tutup</button>
      <button type="button" class="login-modal-btn-primary" onclick="closeForgotPasswordModal(); openRequestAccessModal();">Request Akses</button>
    </div>
  </div>
</div>


<div id="request-access-container">
  <div class="source-card" role="dialog" aria-modal="true" aria-labelledby="reqAccessTitle">
    <div style="text-align:center;">
      <div class="login-modal-badge" aria-hidden="true">
        <i class="fa-solid fa-user-plus"></i>
      </div>
      <h3 id="reqAccessTitle" class="source-select-title">Request Akses</h3>
      <p class="source-select-subtitle">Masukkan CSDM dan Password untuk mengajukan akses. Permintaan akan diverifikasi oleh Superadmin.</p>
    </div>

    <div id="requestAccessAlert" class="login-status-banner is-error d-none" role="alert"></div>
    <div id="requestAccessSuccess" class="login-status-banner is-info d-none" role="alert"></div>

    <div id="requestAccessForm">
      <div class="login-field-group">
        <label for="reqCsdm" class="login-field-label">CSDM</label>
        <div class="login-input-wrap">
          <i class="fa-solid fa-id-badge login-input-icon" aria-hidden="true"></i>
          <input type="text" id="reqCsdm" inputmode="numeric" pattern="[0-9]*" maxlength="20" placeholder="Masukkan CSDM (angka)" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>
      </div>
      <div class="login-field-group">
        <label for="reqNama" class="login-field-label">Nama</label>
        <div class="login-input-wrap">
          <i class="fa-regular fa-user login-input-icon" aria-hidden="true"></i>
          <input type="text" id="reqNama" placeholder="Masukkan nama lengkap">
        </div>
      </div>
      <div class="login-field-group">
        <label for="reqPassword" class="login-field-label">Password</label>
        <div class="login-input-wrap">
          <i class="fa-solid fa-lock login-input-icon" aria-hidden="true"></i>
          <input type="password" id="reqPassword" placeholder="Buat password" onkeydown="if(event.key==='Enter') submitRequestAccess()">
          <button type="button" class="toggle-password-btn" onclick="toggleReqPasswordVisibility()" aria-label="Tampilkan/sembunyikan password">
            <i class="fa-regular fa-eye" id="reqPasswordToggleIcon" aria-hidden="true"></i>
          </button>
        </div>
      </div>
      <button type="button" class="login-btn" id="btnRequestAccess" onclick="submitRequestAccess()">Kirim Permintaan</button>
    </div>

    <div style="text-align:center; margin-top:12px;">
      <a href="#" onclick="backToLoginFromRequest(); return false;" class="login-back-link">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        <span>Kembali ke Login</span>
      </a>
    </div>
  </div>
</div>


<div id="loader" style="display: none;">
  <div class="loader-card">
    <div class="loader-eye" aria-hidden="true">
      <svg viewBox="0 0 40 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M2 12 C 9 -1, 31 -1, 38 12 C 31 25, 9 25, 2 12 Z" fill="none" stroke="var(--maroon)" stroke-width="2.2" stroke-linejoin="round"/>
        <circle cx="20" cy="12" r="6" fill="var(--maroon)"/>
        <circle cx="22" cy="9.5" r="2" fill="#FFFFFF"/>
      </svg>
    </div>
    <div class="progress-radial" id="radialBg">
      <div class="progress-radial-inner">
        <div class="loader-label">I'm Perfect</div>
        <div class="progress-text" id="loadPercent">0%</div>
      </div>
    </div>
    <div class="loader-caption">Mohon tunggu, sistem sedang menyiapkan dashboard...</div>
  </div>
</div>

<script nonce="{{ $cspNonce ?? '' }}" src="/js/components/login/StatusBanner.js"></script>
<script nonce="{{ $cspNonce ?? '' }}" src="/js/components/login/InputField.js"></script>
<script nonce="{{ $cspNonce ?? '' }}" src="/js/components/login/PasswordField.js"></script>
<script nonce="{{ $cspNonce ?? '' }}" src="/js/components/login/PanelBrand.js"></script>
<script nonce="{{ $cspNonce ?? '' }}" src="/js/components/login/FormLogin.js"></script>
<script nonce="{{ $cspNonce ?? '' }}" src="/js/components/login/LoginCard.js"></script>

<script nonce="{{ $cspNonce ?? '' }}">
  // Data akun yang sedang login, diinisialisasi dari sesi server yang aman
  let currentUsername = @json($currentUser['username'] ?? '');
  let currentUserRole = @json($currentUser['role'] ?? '');
  let currentUserCanSendTelegram = @json(!empty($currentUser['canSendTelegram']) || (($currentUser['role'] ?? '') === 'superadmin'));

  function togglePasswordVisibility() {
    if (window.LoginComponents && window.LoginComponents.PasswordField) {
      return window.LoginComponents.PasswordField.toggleVisibility('loginPass', 'togglePasswordBtn', 'togglePasswordIcon');
    }
    const input = document.getElementById('loginPass');
    const icon = document.getElementById('togglePasswordIcon');
    const btn = document.getElementById('togglePasswordBtn');
    if (!input) return;
    const willShow = (input.type === 'password');
    input.type = willShow ? 'text' : 'password';
    if (icon) {
      icon.classList.toggle('fa-eye', !willShow);
      icon.classList.toggle('fa-eye-slash', willShow);
    }
    if (btn) {
      btn.setAttribute('aria-pressed', willShow ? 'true' : 'false');
      btn.setAttribute('aria-label', willShow ? 'Sembunyikan password' : 'Tampilkan password');
    }
  }

  function handleForgotPassword() {
    const modal = document.getElementById('forgot-modal-backdrop');
    if (modal) {
      modal.style.display = 'flex';
      void modal.offsetWidth;
      modal.classList.add('show');
    }
  }

  function closeForgotPasswordModal() {
    const modal = document.getElementById('forgot-modal-backdrop');
    if (modal) {
      modal.classList.remove('show');
      setTimeout(function() {
        modal.style.display = 'none';
      }, 280);
    }
  }

  // Handle Login Server
  function handleLogin() {
    const onSuccess = function (result, enteredUser) {
      currentUsername = result.username || enteredUser;
      currentUserRole = result.role || 'user';
      currentUserCanSendTelegram = (currentUserRole === 'superadmin') || Boolean(result.canSendTelegram);
      if (typeof google !== 'undefined' && google.script && google.script.run &&
          google.script.run.logActivity && String(currentUsername).trim().toLowerCase() !== 'superadmin') {
        google.script.run.logActivity(currentUsername, currentUserRole, 'Login');
      }
      transitionToDashboard();
    };

    if (window.LoginComponents && window.LoginComponents.FormLogin) {
      return window.LoginComponents.FormLogin.submit({ onSuccess: onSuccess });
    }
  }

  function transitionToDashboard() {
    const loginEl = document.getElementById('login-container');
    loginEl.classList.add('fade-out');

    setTimeout(function () {
      loginEl.style.display = 'none';

      const loaderEl = document.getElementById('loader');
      loaderEl.style.display = 'flex';
      void loaderEl.offsetWidth;
      loaderEl.classList.add('show');

      runFakeLoader(function () {
        const dash = document.getElementById('dashboard-wrapper');
        if (dash) {
          dash.style.display = 'block';
          void dash.offsetWidth;
          dash.classList.add('visible');
        }
        if (typeof applyUserRoleUI === 'function') applyUserRoleUI();
        if (typeof applyWatermark === 'function') applyWatermark(currentUsername);
        if (typeof loadDataFromBackend === 'function') loadDataFromBackend();
        if (typeof startIdleTimer === 'function') startIdleTimer();
      });
    }, 360);
  }

  // Request Access
  function openRequestAccessModal() {
    const loginEl = document.getElementById('login-container');
    const reqEl = document.getElementById('request-access-container');

    document.getElementById('reqCsdm').value = '';
    document.getElementById('reqNama').value = '';
    document.getElementById('reqPassword').value = '';
    document.getElementById('requestAccessAlert').classList.add('d-none');
    document.getElementById('requestAccessSuccess').classList.add('d-none');
    document.getElementById('requestAccessForm').style.display = 'block';
    const btnReq = document.getElementById('btnRequestAccess');
    btnReq.disabled = false;
    btnReq.innerHTML = 'Kirim Permintaan';

    loginEl.classList.add('fade-out');
    setTimeout(function () {
      loginEl.style.display = 'none';
      reqEl.style.display = 'flex';
      void reqEl.offsetWidth;
      reqEl.classList.add('show');
    }, 320);
  }

  function backToLoginFromRequest() {
    const reqEl = document.getElementById('request-access-container');
    const loginEl = document.getElementById('login-container');

    reqEl.classList.remove('show');
    setTimeout(function () {
      reqEl.style.display = 'none';
      loginEl.style.display = 'flex';
      loginEl.classList.remove('fade-out');
      void loginEl.offsetWidth;
    }, 320);
  }

  function toggleReqPasswordVisibility() {
    const input = document.getElementById('reqPassword');
    const icon = document.getElementById('reqPasswordToggleIcon');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    icon.classList.toggle('fa-eye', !isHidden);
    icon.classList.toggle('fa-eye-slash', isHidden);
  }

  function submitRequestAccess() {
    const csdm = document.getElementById('reqCsdm').value.trim();
    const nama = document.getElementById('reqNama').value.trim();
    const pass = document.getElementById('reqPassword').value.trim();
    const alertBox = document.getElementById('requestAccessAlert');
    alertBox.classList.add('d-none');

    if (!csdm || !nama || !pass) {
      alertBox.innerText = 'CSDM, Nama, dan Password wajib diisi.';
      alertBox.classList.remove('d-none');
      return;
    }
    if (!/^[0-9]+$/.test(csdm)) {
      alertBox.innerText = 'CSDM harus berupa angka saja.';
      alertBox.classList.remove('d-none');
      return;
    }

    const btn = document.getElementById('btnRequestAccess');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span>Mengirim...</span>';

    if (typeof google !== 'undefined' && google.script && google.script.run) {
      google.script.run
        .withSuccessHandler(function (res) {
          if (res && res.success) {
            document.getElementById('requestAccessForm').style.display = 'none';
            const successBox = document.getElementById('requestAccessSuccess');
            successBox.innerText = 'Permintaan akses berhasil dikirim. Silakan tunggu persetujuan dari Superadmin.';
            successBox.classList.remove('d-none');
          } else {
            btn.disabled = false;
            btn.innerHTML = 'Kirim Permintaan';
            alertBox.innerText = (res && res.error) ? res.error : 'Gagal mengirim permintaan.';
            alertBox.classList.remove('d-none');
          }
        })
        .withFailureHandler(function () {
          btn.disabled = false;
          btn.innerHTML = 'Kirim Permintaan';
          alertBox.innerText = 'Terjadi kesalahan sistem, coba lagi.';
          alertBox.classList.remove('d-none');
        })
        .requestAccess(csdm, nama, pass);
    } else {
      setTimeout(function() {
        document.getElementById('requestAccessForm').style.display = 'none';
        const successBox = document.getElementById('requestAccessSuccess');
        successBox.innerText = 'Permintaan akses berhasil dikirim (mode preview).';
        successBox.classList.remove('d-none');
      }, 700);
    }
  }

  // Loading radial progress
  function runFakeLoader(callback) {
    let percent = 0;
    const interval = setInterval(function () {
      percent += 5;
      const pctEl = document.getElementById('loadPercent');
      if (pctEl) pctEl.innerText = percent + "%";
      const radBg = document.getElementById('radialBg');
      if (radBg) {
        radBg.style.background = 'conic-gradient(var(--maroon) ' + percent + '%, var(--line) ' + percent + '%)';
      }
      if (percent >= 100) {
        clearInterval(interval);
        const loaderEl = document.getElementById('loader');
        if (loaderEl) loaderEl.classList.remove('show');
        setTimeout(function () {
          if (loaderEl) loaderEl.style.display = 'none';
          if (callback) callback();
        }, 360);
      }
    }, 20);
  }

  if (window.LoginComponents && window.LoginComponents.LoginCard) {
    window.LoginComponents.LoginCard.init({ onLogin: handleLogin });
  }
</script>

    <div id="dashboard-wrapper">
        <div class="top-header-bar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn-sidebar-toggle" id="btnToggleSidebarMinimize" onclick="toggleSidebarMinimize()"
                    title="Perkecil atau perbesar menu samping" aria-label="Perkecil atau perbesar menu samping">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="mata-brand-mark" aria-hidden="true" title="Dashboard MATA">
                    <svg viewBox="0 0 36 24" width="22" height="15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2.5 12C7.2 5 12.8 2.2 18 2.2C23.2 2.2 28.8 5 33.5 12C28.8 19 23.2 21.8 18 21.8C12.8 21.8 7.2 19 2.5 12Z" stroke="#FFFFFF" stroke-width="3" stroke-linejoin="round"/>
                        <circle cx="18" cy="12" r="4.6" fill="#FFFFFF"/>
                    </svg>
                </div>
                <div>
                    <div class="d-flex align-items-baseline gap-2 flex-wrap">
                        <h1 class="top-header-title">Dashboard MATA</h1>
                    </div>
                    <div class="top-header-sub" id="topHeaderDateTime">-</div>
                </div>
            </div>
            <div class="top-header-right">
                <button type="button" class="mata-telegram-trigger-btn" id="btnTopSendTelegram" onclick="openTelegramReportModal()" title="Kirim laporan Fixed atau Mobile ke Telegram" style="display:none;">
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                    <span>Kirim Telegram</span>
                </button>
                <button type="button" class="mata-theme-toggle-btn" id="btnMataThemeToggle" onclick="toggleMataTheme()" title="Ganti tampilan terang atau gelap">
                    <i class="fa-solid fa-moon" aria-hidden="true"></i>
                    <span>Mode gelap</span>
                </button>
                <div class="domain-switch-container d-none d-md-flex align-items-center me-2">
                    <div class="domain-switch-pill" role="tablist" aria-label="Pilih produk">
                        <button type="button" class="domain-btn active btn-domain-fixed" id="topBtnDomainFixed" onclick="switchDomain('fixed')">
                            <span>Fixed</span>
                        </button>
                        <button type="button" class="domain-btn btn-domain-mobile" id="topBtnDomainMobile" onclick="switchDomain('mobile')">
                            <span>Mobile</span>
                        </button>
                    </div>
                </div>

                <span id="topHeaderPageIndicator" style="display:none;">Dashboard</span>
                <div class="top-header-user-badge" id="topHeaderUserBadge" style="display:none;">
                    <div class="top-header-user-avatar" aria-hidden="true">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="top-header-user-meta">
                        <span class="top-header-user-name" id="topHeaderUserName">-</span>
                        <span class="top-header-user-role" id="topHeaderUserRole">View</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar">
            <div class="sidebar-domain-wrapper">
                <div class="sidebar-domain-header">
                    <span>Produk</span>
                </div>
                <div class="sidebar-domain-pill">
                    <button type="button" class="s-domain-btn active btn-domain-fixed" id="sideBtnDomainFixed" onclick="switchDomain('fixed')">
                        <span>Fixed</span>
                    </button>
                    <button type="button" class="s-domain-btn btn-domain-mobile" id="sideBtnDomainMobile" onclick="switchDomain('mobile')">
                        <span>Mobile</span>
                    </button>
                </div>
            </div>
            <nav class="nav flex-column" aria-label="Navigasi utama">
                <div class="sidebar-group-label">Pemantauan</div>
                <a class="nav-link active" id="navDashboard" href="#" onclick="showPage('dashboard'); return false;">
                    <i class="fa-solid fa-chart-simple me-2" aria-hidden="true"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a class="nav-link" id="navBreakdown" href="#" onclick="showPage('breakdown'); return false;">
                    <i class="fa-solid fa-users me-2" aria-hidden="true"></i>
                    <span class="nav-text">Team Insights</span>
                </a>
                <a class="nav-link" id="navBreakdownKip" href="#" onclick="showPage('breakdownKip'); return false;">
                    <i class="fa-solid fa-list-check me-2" aria-hidden="true"></i>
                    <span class="nav-text">KIP Insights</span>
                </a>
                <a class="nav-link" id="navCompareRange" href="#" onclick="showPage('compare'); return false;">
                    <i class="fa-solid fa-calendar-week me-2" aria-hidden="true"></i>
                    <span class="nav-text">Perbandingan Periode</span>
                </a>

                <div class="sidebar-group-label" id="sidebarAdminGroup" style="display:none;">Administrasi</div>
                <a class="nav-link" id="navUserMgmt" href="#" onclick="showPage('usermgmt'); return false;"
                    style="display:none;">
                    <i class="fa-solid fa-users-gear me-2" aria-hidden="true"></i>
                    <span class="nav-text">Kelola Akun</span>
                    <span id="pendingBadge" class="badge bg-warning text-dark ms-1" style="display:none;">0</span>
                </a>
                <a class="nav-link" id="navActivityLog" href="#" onclick="showPage('activitylog'); return false;"
                    style="display:none;">
                    <i class="fa-solid fa-clock-rotate-left me-2" aria-hidden="true"></i>
                    <span class="nav-text">Log Aktivitas</span>
                </a>
                <a class="nav-link" id="navSendTelegram" href="#" onclick="openTelegramReportModal(); return false;"
                    style="display:none;">
                    <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>
                    <span class="nav-text">Kirim Telegram</span>
                </a>

                <hr class="mx-2 my-2">
                <div class="sidebar-group-label">Bantuan</div>
                <a class="nav-link" id="navUserGuide" href="#" onclick="showPage('userguide'); return false;">
                    <i class="fa-solid fa-book-open me-2" aria-hidden="true"></i>
                    <span class="nav-text">Panduan</span>
                </a>
                <a class="nav-link nav-logout" href="#" onclick="handleLogout(); return false;">
                    <i class="fa-solid fa-right-from-bracket me-2" aria-hidden="true"></i>
                    <span class="nav-text">Keluar</span>
                </a>
            </nav>
            <div class="sidebar-collapse-wrapper">
                <div class="sidebar-freshness-box" id="sidebarFreshnessBox" title="Tanggal pembaruan terakhir data dari Google Sheet">
                    <div class="sidebar-freshness-kicker">
                        <span class="sidebar-freshness-dot" aria-hidden="true"></span>
                        <span>Update database</span>
                    </div>
                    <div class="sidebar-freshness-date" id="sidebarFreshnessDate">-</div>
                    <div class="sidebar-freshness-sub" id="sidebarFreshnessSub">Memuat database...</div>
                </div>
                <button type="button" class="sidebar-minimize-btn" onclick="toggleSidebarMinimize()"
                    title="Perkecil atau perbesar menu samping">
                    <i class="fa-solid fa-angles-left" aria-hidden="true"></i>
                    <span class="nav-text">Kecilkan menu</span>
                </button>
            </div>
        </div>

        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <div class="mobile-topbar">
            <button type="button" class="btn-hamburger" onclick="toggleSidebar()" aria-label="Buka menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="d-flex align-items-center gap-2">
                <span class="fw-semibold" style="color:var(--ink);">Dashboard MATA</span>
                <div class="domain-switch-pill d-inline-flex">
                    <button type="button" class="domain-btn active btn-domain-fixed" id="mobBtnDomainFixed" onclick="switchDomain('fixed')">
                        <span>Fixed</span>
                    </button>
                    <button type="button" class="domain-btn btn-domain-mobile" id="mobBtnDomainMobile" onclick="switchDomain('mobile')">
                        <span>Mobile</span>
                    </button>
                </div>
            </div>
            <span style="width:28px;"></span>
        </div>

        <div class="main-content">
            <div id="page-dashboard" data-loading="true">
                <header class="dash-header">
                    <div>
                        <h2 class="dash-title">Overview Bad Tiket</h2>
                    </div>
                    <span class="dash-scope-note" id="dashDomainScopeLabel">Layanan Fixed</span>
                    <span id="dashDomainBadge" style="display:none;">Fixed</span>
                </header>

                <!-- 1. Filter Satu Baris Ringkas + Chip Aktif + Drawer Filter Lanjutan -->
                <section class="dash-filter-bar mata-stage" aria-label="Filter data dashboard">
                    <div class="dash-filter-compact-row">
                        <div class="dash-filter-compact-fields">
                            <div>
                                <label class="form-label" for="filBulan" data-admin-col="Kolom B (Bulan)">Bulan</label>
                                <select id="filBulan" class="form-select">
                                    <option value="">Semua bulan</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="btn_filUnit" data-admin-col="Kolom J (Unit Name)">Unit</label>
                                <div class="dropdown unit-ms-dropdown" id="dropdown_filUnit">
                                    <button class="form-select text-start d-flex justify-content-between align-items-center" type="button" id="btn_filUnit" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                        <span class="unit-ms-text text-truncate me-2" id="label_filUnit">Semua unit</span>
                                        <span id="badge_filUnit" style="display:none;">0</span>
                                    </button>
                                    <div class="dropdown-menu p-2 unit-ms-menu" aria-labelledby="btn_filUnit">
                                        <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                            <div class="form-check mb-0 d-flex align-items-center gap-2" style="padding-left:0;">
                                                <input class="form-check-input m-0" type="checkbox" id="checkAll_filUnit" checked onchange="toggleSelectAllUnits('filUnit', this.checked)">
                                                <label class="form-check-label small fw-medium mb-0" for="checkAll_filUnit">Pilih semua</label>
                                            </div>
                                            <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" onclick="clearUnitMultiSelect('filUnit')">Kosongkan</button>
                                        </div>
                                        <div class="mb-2">
                                            <input type="text" class="form-control form-control-sm" placeholder="Cari unit..." oninput="filterUnitOptions('filUnit', this.value)">
                                        </div>
                                        <div class="unit-ms-options" id="options_filUnit" style="max-height: 220px; overflow-y: auto;"></div>
                                    </div>
                                    <select id="filUnit" class="d-none" multiple></select>
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="filStatusSanggahan" data-admin-col="Kolom O (Status sanggahan)">Status sanggahan</label>
                                <select id="filStatusSanggahan" class="form-select">
                                    <option value="all" selected>Semua temuan awal (sebelum sanggahan)</option>
                                    <option value="net">Bad tiket bersih (setelah sanggahan diterima)</option>
                                    <option value="only_sanggahan">Hanya sanggahan diterima</option>
                                </select>
                            </div>
                        </div>
                        <div class="dash-filter-compact-actions">
                            <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnQuickResetFilter" onclick="resetFilters()" style="display:none;">Atur ulang</button>
                            <button type="button" class="mata-btn mata-btn-sm" id="btnToggleDashFilter" aria-expanded="false" aria-controls="dashFilterDrawer" onclick="toggleDashFilterDrawer()">
                                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                                <span>Filter lanjutan</span>
                                <span class="btn-adv-filter-count" id="btnAdvFilterCount" style="display:none;">0</span>
                            </button>
                            <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" id="btnApplyDashQuickFilter" onclick="applyAndCloseDashFilter()">
                                <i class="fa-solid fa-check" aria-hidden="true"></i>
                                <span>Terapkan</span>
                            </button>
                        </div>
                    </div>

                    <div class="dash-filter-meta-strip">
                        <div class="mata-filter-chips" id="dashActiveFilterChips" aria-label="Filter aktif"></div>
                        <p class="dash-filter-summary" id="dashFilterSummary">Menampilkan seluruh periode dan seluruh unit.</p>
                    </div>

                    <div class="dash-filter-drawer" id="dashFilterDrawer" hidden>
                        <div class="dash-filter-grid">
                            <div>
                                <label class="form-label" for="filTanggal" data-admin-col="Kolom A (Tanggal)">Tanggal (s.d.)</label>
                                <select id="filTanggal" class="form-select">
                                    <option value="">Semua tanggal</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filTahun" data-admin-col="Kolom C (Tahun)">Tahun</label>
                                <select id="filTahun" class="form-select">
                                    <option value="">Semua tahun</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filKategoriL" data-admin-col="Kolom L (Kategori)">Kategori temuan</label>
                                <select id="filKategoriL" class="form-select">
                                    <option value="">Semua kategori</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filSourceBy" data-admin-col="Kolom P (Source by)">Sumber temuan</label>
                                <select id="filSourceBy" class="form-select">
                                    <option value="">Semua sumber</option>
                                </select>
                            </div>
                        </div>
                        <div class="dash-filter-footer">
                            <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" onclick="resetFilters()">Atur ulang</button>
                            <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" onclick="applyAndCloseDashFilter()">Terapkan</button>
                        </div>
                    </div>
                </section>

                <!-- Skeleton Loading Saat Data Awal Diambil -->
                <div id="dashSkeletonOverlay" aria-hidden="true">
                    <span class="mata-skeleton" style="height:260px; border-radius:16px;"></span>
                    <div class="kpi-cards-grid">
                        <span class="mata-skeleton" style="height:122px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:122px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:122px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:122px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:122px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:122px; border-radius:16px;"></span>
                    </div>
                </div>

                <!-- 2. Hero Gradient Card + 6 Category KPI Cards -->
                <div class="dash-hero-grid">
                    <section class="mata-hero-card" id="dashHeroSection" aria-live="polite">
                        <div class="mata-hero-top">
                            <p class="hero-kicker" id="dashHeroKicker">Total temuan awal</p>
                            <div class="hero-number-row">
                                <span class="hero-number tabular" id="kpiTotalBadTiket">-</span>
                                <span class="hero-unit-label">tiket</span>
                            </div>
                            <div class="hero-badge-row" id="heroBadgeRow"></div>
                            <p class="hero-equation tabular" id="kpiTotalBadTiketPills"></p>
                        </div>
                        <p class="hero-finding" id="dashHeroFinding"></p>
                    </section>

                    <div class="kpi-cards-grid" id="dashboardCategoryKpiCards" aria-label="Ringkasan KPI per kategori"></div>
                </div>

                <!-- 3. Asal Bad Tiket Menurut Kategori (Donut Interaktif + Batang Progress Warna Aksen) -->
                <section class="mata-stage" id="dashboardKpiGrid">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Bad Tiket per kategori</h3>
                            <p class="mata-stage-sub">Menampilkan kategori ketidaksesuaian beserta jumlah Total Bad Ticket, Bad Ticket Bersih, dan Sanggahan Diterima.</p>
                        </div>
                    </div>
                    <div class="cat-split-layout">
                        <div class="cat-donut-wrap">
                            <canvas id="chartCategoryDonut" aria-label="Donut distribusi kategori bad tiket"></canvas>
                            <div class="cat-donut-center">
                                <span class="cat-donut-total" id="categoryDonutCenterTotal">-</span>
                                <span class="cat-donut-sub" id="categoryDonutCenterSub">Total tiket</span>
                            </div>
                        </div>
                        <div class="cat-rank-list" id="dashboardCategoryCardsContainer"></div>
                    </div>
                </section>

                <!-- 4. Kelompok Analisis Tren Bad tiket -->
                <div class="mata-stage" id="dashChartsStage">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Analisis Tren Bad tiket</h3>
                            <p class="mata-stage-sub">Menampilkan pergerakan Bad tiket secara bulanan dan harian, serta perbandingan bad tiket bulan berjalan dengan bulan sebelumnya.</p>
                        </div>
                        <nav class="trend-nav-chips" id="trendNavChips" aria-label="Navigasi bagian analisis tren">
                            <button type="button" class="trend-nav-chip is-active" data-trend-target="monthlySection" onclick="scrollToTrendSection('monthlySection', this)">1 Sebaran per unit</button>
                            <button type="button" class="trend-nav-chip" data-trend-target="dailySection" onclick="scrollToTrendSection('dailySection', this)">2 Pergerakan harian</button>
                            <button type="button" class="trend-nav-chip" data-trend-target="vsComparisonSection" onclick="scrollToTrendSection('vsComparisonSection', this)">3 Perbandingan bulan</button>
                        </nav>
                    </div>

                    <section class="dash-section" id="monthlySection">
                        <div class="trend-band-head">
                            <div class="trend-band-left">
                                <span class="trend-band-num" aria-hidden="true">1</span>
                                <div>
                                    <div class="trend-band-kicker">TAMPILAN 1 DARI 3</div>
                                    <h3 class="dash-section-title" id="monthlyChartTitle">Sebaran bad tiket per bulan</h3>
                                    <p class="dash-section-sub" id="monthlyChartSub">Menampilkan bulan yang memiliki temuan</p>
                                </div>
                            </div>
                            <div class="dash-section-actions">
                                <div class="bd-seg-group d-none" id="monthlyUnitModeToggle" role="group" aria-label="Mode tampilan grafik bulanan">
                                    <button type="button" class="bd-seg-btn is-active" id="btnMonthlyModeCards" onclick="setDashMonthlyChartMode('unit_cards')">Per unit</button>
                                    <button type="button" class="bd-seg-btn" id="btnMonthlyModeMulti" onclick="setDashMonthlyChartMode('multi_line')">Gabungan</button>
                                </div>
                                <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('monthly', 'Sebaran_Bad_Tiket_Bulanan')">Unduh PNG</button>
                            </div>
                        </div>
                        <div class="dash-inline-key mb-2 d-none" id="monthlyInlineKey"></div>
                        <div class="dash-chart-box" id="monthlyChartCanvasWrap"><canvas id="chartMonthly"></canvas></div>
                        <div class="monthly-unit-grid d-none" id="monthlyUnitGrid"></div>
                    </section>

                    <div id="dashboardDetailSection" style="display: none;">
                        <!-- Tren Harian -->
                        <section class="dash-section" id="dailySection">
                            <div class="trend-band-head">
                                <div class="trend-band-left">
                                    <span class="trend-band-num" aria-hidden="true">2</span>
                                    <div>
                                        <div class="trend-band-kicker">TAMPILAN 2 DARI 3</div>
                                        <h3 class="dash-section-title">Pergerakan bad tiket harian</h3>
                                        <p class="dash-section-sub">Menampilkan total temuan, bad tiket bersih, dan sanggahan diterima setiap hari</p>
                                    </div>
                                </div>
                                <div class="dash-section-actions">
                                    <div class="bd-seg-group" role="group" aria-label="Mode tampilan grafik harian">
                                        <button type="button" class="bd-seg-btn is-active" id="btnDailyModeNet" onclick="setDashDailyChartMode('area_net')">Komposisi harian</button>
                                        <button type="button" class="bd-seg-btn" id="btnDailyModeUnit" onclick="setDashDailyChartMode('area_unit')">Per unit</button>
                                    </div>
                                    <select id="filGraphKolomL" class="form-select form-select-sm" style="width:auto; min-width:170px;"
                                        onchange="if(hasSearched) filterAndRender();" aria-label="Saring kategori grafik harian">
                                        <option value="">Semua kategori</option>
                                    </select>
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('unitCategory', 'Tren_Bad_Tiket_Harian')">Unduh PNG</button>
                                </div>
                            </div>
                            <div class="dash-inline-key mb-2" id="dailyInlineKey">
                                <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> Bad tiket bersih</span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-ok"></span> Sanggahan diterima</span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata harian</span>
                            </div>
                            <div class="dash-chart-box"><canvas id="chartUnitCategory"></canvas></div>
                        </section>

                        <!-- Perbandingan Bulan Ini dengan Bulan Sebelumnya -->
                        <section class="dash-section" id="vsComparisonSection">
                            <div class="trend-band-head">
                                <div class="trend-band-left">
                                    <span class="trend-band-num" aria-hidden="true">3</span>
                                    <div>
                                        <div class="trend-band-kicker">TAMPILAN 3 DARI 3</div>
                                        <h3 class="dash-section-title">Perbandingan bulan ini dengan bulan sebelumnya</h3>
                                        <p class="dash-section-sub">Membandingkan tanggal yang sama antar dua bulan terpilih</p>
                                    </div>
                                </div>
                                <div class="dash-section-actions">
                                    <select id="vsBulanBefore" class="form-select form-select-sm" style="width:auto;" onchange="renderVsChart()" aria-label="Bulan sebelumnya"></select>
                                    <span class="text-muted small">vs</span>
                                    <select id="vsBulanAfter" class="form-select form-select-sm" style="width:auto;" onchange="renderVsChart()" aria-label="Bulan ini"></select>
                                    <select id="vsFilterKolomL" class="form-select form-select-sm" style="width:auto;" onchange="renderVsChart()" aria-label="Kategori perbandingan">
                                        <option value="">Semua kategori</option>
                                    </select>
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('comparisonVs', 'Perbandingan_Bad_Tiket_Bulan')">Unduh PNG</button>
                                </div>
                            </div>
                            <div class="dash-inline-key mb-2" id="vsInlineKey">
                                <span class="dash-key-item"><span class="dash-key-swatch is-compare"></span> <span id="vsKeyBeforeLabel">Bulan sebelumnya</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> <span id="vsKeyAfterLabel">Bulan ini</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata</span>
                            </div>
                            <div class="dash-chart-box"><canvas id="chartComparisonVs"></canvas></div>
                        </section>
                    </div>
                </div>

                <!-- 4. Daftar Agen yang Perlu Di-coach -->
                <div class="mata-stage" id="dashAgentStage">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Daftar agent dengan bad tiket</h3>
                            <p class="mata-stage-sub">Urutan dari temuan terbanyak untuk prioritas coaching; klik angka tiket untuk melihat rincian kasus</p>
                        </div>
                        <div class="dash-section-actions">
                            <button type="button" class="mata-btn mata-btn-sm" onclick="downloadTableAsPng()">Unduh PNG</button>
                            <button type="button" class="mata-btn mata-btn-sm" onclick="downloadDetailExcel()">Unduh Excel</button>
                        </div>
                    </div>

                    <div class="dash-table-toolbar">
                        <div class="dash-table-filters">
                            <input type="text" id="searchAgentName" class="form-control form-control-sm"
                                placeholder="Cari nama agent..." oninput="filterAndRender()" aria-label="Cari nama agent">
                            <input type="text" id="searchSIAD" class="form-control form-control-sm"
                                placeholder="Cari nomor SIAD..."
                                onkeydown="if(event.key==='Enter') filterAndRender()" aria-label="Cari nomor SIAD">
                            <select id="filAgentKategoriL" class="form-select form-select-sm"
                                onchange="if(hasSearched) filterAndRender();" aria-label="Saring kategori daftar agent">
                                <option value="">Semua kategori</option>
                            </select>
                            <select id="filAgentUnit" class="form-select form-select-sm"
                                onchange="if(hasSearched) filterAndRender();" aria-label="Saring unit daftar agent">
                                <option value="">Semua unit</option>
                            </select>
                        </div>
                    </div>

                    <div class="agent-progress-meta" id="agentProgressMeta"></div>
                    <div class="agent-status-cards" id="agentStatusSummaryCards"></div>

                    <div class="mata-table-wrap">
                        <table class="mata-table">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Nama agent</th>
                                    <th>Unit</th>
                                    <th>Kategori bad tiket</th>
                                    <th style="min-width:120px;">Komposisi</th>
                                    <th class="text-center">Sanggahan diterima</th>
                                    <th class="text-center">Bad tiket bersih</th>
                                    <th class="text-center">
                                        <button type="button" class="agent-th-sort" onclick="toggleTopAgentSort()" title="Urutkan berdasarkan total temuan">
                                            <span>Total temuan</span>
                                            <span id="topAgentSortArrow">&#9662;</span>
                                        </button>
                                    </th>
                                    <th class="text-center">Total temuan bulan lalu</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="topAgentTable"></tbody>
                        </table>
                    </div>
                    <div class="mata-pagination-bar" id="topAgentPagination"></div>
                    <div class="agent-comp-legend">
                        <span class="agent-comp-legend-item"><span class="agent-comp-swatch is-net"></span> Bad tiket bersih</span>
                        <span class="agent-comp-legend-item"><span class="agent-comp-swatch is-sgh"></span> Sanggahan diterima (legenda komposisi)</span>
                    </div>
                    <div id="agentCompTooltip" role="tooltip" aria-hidden="true"></div>
                </div>

                <!-- 5. Grafik Lanjutan Kategori & Pimpinan (dilipat agar halaman ringkas) -->
                <div class="mata-stage" id="dashAdvancedStage">
                    <div class="dash-filter-top">
                        <div>
                            <h3 class="mata-stage-title">Grafik lanjutan Analisis Bad tiket per kategori, Supervisor dan Team Leader</h3>
                            <p class="mata-stage-sub">Menampilkan rincian Bad tiket berdasarkan kategori, temuan terbanyak pada level Supervisor, serta perbandingan Bad tiket antarbulan untuk Supervisor dan Team Leader.</p>
                        </div>
                        <button type="button" class="mata-btn mata-btn-sm" id="btnToggleDashAdvanced" aria-expanded="false" aria-controls="dashAdvancedChartsBody" onclick="toggleDashAdvancedCharts()">Tampilkan grafik lanjutan</button>
                    </div>

                    <div id="dashAdvancedChartsBody" hidden>
                        <div class="adv-nav-bar">
                            <nav class="trend-nav-chips" id="advNavChips" aria-label="Navigasi bagian grafik lanjutan">
                                <button type="button" class="trend-nav-chip is-active" data-trend-target="categoryTrendSection" onclick="scrollToTrendSection('categoryTrendSection', this, 'advNavChips')">1 Tren harian kategori</button>
                                <button type="button" class="trend-nav-chip" data-trend-target="spvTlSummarySection" onclick="scrollToTrendSection('spvTlSummarySection', this, 'advNavChips')">2 Supervisor &amp; Team Leader</button>
                                <button type="button" class="trend-nav-chip" data-trend-target="spvVsSection" onclick="scrollToTrendSection('spvVsSection', this, 'advNavChips')">3 Perbandingan Supervisor</button>
                                <button type="button" class="trend-nav-chip" data-trend-target="tlVsSection" onclick="scrollToTrendSection('tlVsSection', this, 'advNavChips')">4 Perbandingan Team Leader</button>
                            </nav>
                        </div>

                        <!-- 1. Tren Kategori Harian -->
                        <section class="dash-section" id="categoryTrendSection">
                            <div class="trend-band-head">
                                <div class="trend-band-left">
                                    <span class="trend-band-num" aria-hidden="true">1</span>
                                    <div>
                                        <div class="trend-band-kicker">TAMPILAN 1 DARI 4</div>
                                        <h3 class="dash-section-title">Tren harian Bad tiket per kategori</h3>
                                        <p class="dash-section-sub">Menampilkan pergerakan jumlah Bad tiket harian untuk setiap kategori</p>
                                    </div>
                                </div>
                                <div class="dash-section-actions">
                                    <span class="dash-scope-note">Kategori aktif</span>
                                </div>
                            </div>
                            <div class="dash-chart-grid-2">
                                <div id="boxChartCat1">
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;" id="titleChartCat1">Mandatory ticket</h4>
                                        <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnDownloadCat1" onclick="downloadChartPng('catMandatory', 'Trend_Mandatory_Ticket')">Unduh PNG</button>
                                    </div>
                                    <div class="dash-chart-box-sm"><canvas id="chartMandatory"></canvas></div>
                                </div>
                                <div id="boxChartCat2">
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;" id="titleChartCat2">KIP tidak sesuai</h4>
                                        <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnDownloadCat2" onclick="downloadChartPng('catKip', 'Trend_KIP_Tidak_Sesuai')">Unduh PNG</button>
                                    </div>
                                    <div class="dash-chart-box-sm"><canvas id="chartKip"></canvas></div>
                                </div>
                                <div id="boxChartCat3">
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;" id="titleChartCat3">Case tidak perlu dieskalasi</h4>
                                        <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnDownloadCat3" onclick="downloadChartPng('catNoEscalate', 'Trend_Tidak_Perlu_Dieskalasi')">Unduh PNG</button>
                                    </div>
                                    <div class="dash-chart-box-sm"><canvas id="chartNoEscalate"></canvas></div>
                                </div>
                                <div id="boxChartCat4">
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;" id="titleChartCat4">Penggunaan nomer dummy</h4>
                                        <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnDownloadCat4" onclick="downloadChartPng('catDummy', 'Trend_Nomer_Dummy')">Unduh PNG</button>
                                    </div>
                                    <div class="dash-chart-box-sm"><canvas id="chartDummy"></canvas></div>
                                </div>
                                <div id="boxChartCat5">
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;" id="titleChartCat5">Double ticket</h4>
                                        <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnDownloadCat5" onclick="downloadChartPng('catDouble', 'Trend_Double_Ticket')">Unduh PNG</button>
                                    </div>
                                    <div class="dash-chart-box-sm"><canvas id="chartDouble"></canvas></div>
                                </div>
                                <div id="boxChartCat6">
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;" id="titleChartCat6">Salah tujuan</h4>
                                        <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnDownloadCat6" onclick="downloadChartPng('catSalahTujuan', 'Trend_Salah_Tujuan')">Unduh PNG</button>
                                    </div>
                                    <div class="dash-chart-box-sm"><canvas id="chartSalahTujuan"></canvas></div>
                                </div>
                            </div>
                        </section>

                        <!-- 2. Temuan per Supervisor dan Team Leader -->
                        <section class="dash-section" id="spvTlSummarySection">
                            <div class="trend-band-head">
                                <div class="trend-band-left">
                                    <span class="trend-band-num" aria-hidden="true">2</span>
                                    <div>
                                        <div class="trend-band-kicker">TAMPILAN 2 DARI 4</div>
                                        <h3 class="dash-section-title">Temuan terbanyak per Supervisor dan Team Leader</h3>
                                        <p class="dash-section-sub">Sepuluh pimpinan dengan akumulasi Bad tiket terbanyak pada filter aktif</p>
                                    </div>
                                </div>
                                <div class="dash-section-actions">
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('spv', 'Temuan_Supervisor')">Unduh PNG Supervisor</button>
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('tl', 'Temuan_Team_Leader')">Unduh PNG Team Leader</button>
                                </div>
                            </div>
                            <div class="dash-chart-grid-2">
                                <div>
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;">Level Supervisor</h4>
                                    </div>
                                    <div class="dash-chart-box"><canvas id="chartSPV"></canvas></div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between align-items-baseline mb-2 gap-2">
                                        <h4 class="dash-section-title" style="font-size:0.9375rem;">Level Team Leader</h4>
                                    </div>
                                    <div class="dash-chart-box"><canvas id="chartTL"></canvas></div>
                                </div>
                            </div>
                        </section>

                        <!-- 3. Perbandingan Supervisor Antarbulan -->
                        <section class="dash-section" id="spvVsSection">
                            <div class="trend-band-head">
                                <div class="trend-band-left">
                                    <span class="trend-band-num" aria-hidden="true">3</span>
                                    <div>
                                        <div class="trend-band-kicker">TAMPILAN 3 DARI 4</div>
                                        <h3 class="dash-section-title">Perbandingan Supervisor antarbulan</h3>
                                        <p class="dash-section-sub">Membandingkan tanggal yang sama antar dua bulan terpilih untuk level Supervisor</p>
                                    </div>
                                </div>
                                <div class="dash-section-actions">
                                    <select id="vsSpvBulanBefore" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderSpvVsChart();" aria-label="Bulan pertama SPV"></select>
                                    <span class="text-muted small">vs</span>
                                    <select id="vsSpvBulanAfter" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderSpvVsChart();" aria-label="Bulan pembanding SPV"></select>
                                    <select id="vsSpvNama" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderSpvVsChart();" aria-label="Pilih supervisor">
                                        <option value="">Semua supervisor</option>
                                    </select>
                                    <select id="vsSpvKolomL" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderSpvVsChart();" aria-label="Pilih kategori SPV">
                                        <option value="">Semua kategori</option>
                                    </select>
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('spvVs', 'Perbandingan_Supervisor')">Unduh PNG</button>
                                </div>
                            </div>
                            <div class="dash-inline-key mb-2" id="spvVsInlineKey">
                                <span class="dash-key-item"><span class="dash-key-swatch is-compare"></span> <span id="spvVsKeyBeforeLabel">Bulan sebelumnya</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> <span id="spvVsKeyAfterLabel">Bulan ini</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata</span>
                            </div>
                            <div class="dash-chart-box"><canvas id="chartSpvVs"></canvas></div>
                        </section>

                        <!-- 4. Perbandingan Team Leader Antarbulan -->
                        <section class="dash-section" id="tlVsSection">
                            <div class="trend-band-head">
                                <div class="trend-band-left">
                                    <span class="trend-band-num" aria-hidden="true">4</span>
                                    <div>
                                        <div class="trend-band-kicker">TAMPILAN 4 DARI 4</div>
                                        <h3 class="dash-section-title">Perbandingan Team Leader antarbulan</h3>
                                        <p class="dash-section-sub">Membandingkan tanggal yang sama antar dua bulan terpilih untuk level Team Leader</p>
                                    </div>
                                </div>
                                <div class="dash-section-actions">
                                    <select id="vsTlBulanBefore" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderTlVsChart();" aria-label="Bulan pertama TL"></select>
                                    <span class="text-muted small">vs</span>
                                    <select id="vsTlBulanAfter" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderTlVsChart();" aria-label="Bulan pembanding TL"></select>
                                    <select id="vsTlNama" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderTlVsChart();" aria-label="Pilih team leader">
                                        <option value="">Semua team leader</option>
                                    </select>
                                    <select id="vsTlKolomL" class="form-select form-select-sm" style="width:auto;" onchange="if(hasSearched) renderTlVsChart();" aria-label="Pilih kategori TL">
                                        <option value="">Semua kategori</option>
                                    </select>
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('tlVs', 'Perbandingan_Team_Leader')">Unduh PNG</button>
                                </div>
                            </div>
                            <div class="dash-inline-key mb-2" id="tlVsInlineKey">
                                <span class="dash-key-item"><span class="dash-key-swatch is-compare"></span> <span id="tlVsKeyBeforeLabel">Bulan sebelumnya</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> <span id="tlVsKeyAfterLabel">Bulan ini</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata</span>
                            </div>
                            <div class="dash-chart-box"><canvas id="chartTlVs"></canvas></div>
                        </section>
                    </div>
                </div>
            </div>

            <div id="page-breakdown-agent" style="display:none;">
                <header class="dash-header">
                    <div>
                        <h2 class="dash-title">Team Insights</h2>
                        <p class="dash-filter-summary" id="bdFilterSummary">Pilih filter yang diinginkan lalu tekan Terapkan filter untuk menampilkan analisis tim</p>
                    </div>
                    <span class="dash-scope-note" id="bdDomainScopeLabel">Layanan Fixed</span>
                    <span id="teamDomainBadge" style="display:none;">Fixed</span>
                </header>

                <!-- 1. Filter Langsung + Chip Aktif + Terapkan Gradient -->
                <section class="mata-stage dash-filter-bar" aria-label="Filter Team Insights">
                    <div class="bd-filter-chip-row">
                        <div class="bd-filter-chip-left">
                            <span class="bd-filter-chip-kicker">Filter aktif</span>
                            <div class="mata-filter-chips" id="bdActiveFilterChips" aria-label="Filter aktif Team Insights"></div>
                        </div>
                        <div class="dash-filter-compact-actions">
                            <button type="button" class="mata-btn mata-btn-sm" id="btnToggleBdFilter" aria-expanded="true" aria-controls="bdFilterDrawer" onclick="toggleBdFilterDrawer()">
                                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                                <span>Sembunyikan filter</span>
                                <span class="btn-adv-filter-count" id="btnAdvBdFilterCount" style="display:none;">0</span>
                            </button>
                        </div>
                    </div>

                    <div class="dash-filter-drawer" id="bdFilterDrawer">
                        <div class="dash-filter-grid">
                            <div>
                                <label class="form-label" for="filBdTanggal" data-admin-col="Kolom A (Tanggal)">Tanggal (s.d.)</label>
                                <select id="filBdTanggal" class="form-select">
                                    <option value="">Semua tanggal</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdBulan" data-admin-col="Kolom B (Bulan)">Bulan</label>
                                <select id="filBdBulan" class="form-select" onchange="onBdBulanChange()">
                                    <option value="">Semua bulan</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdTahun" data-admin-col="Kolom C (Tahun)">Tahun</label>
                                <select id="filBdTahun" class="form-select">
                                    <option value="">Semua tahun</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="btn_filBdUnit" data-admin-col="Kolom J (Unit Name)">Unit</label>
                                <div class="dropdown unit-ms-dropdown" id="dropdown_filBdUnit">
                                    <button class="form-select text-start d-flex justify-content-between align-items-center" type="button" id="btn_filBdUnit" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                        <span class="unit-ms-text text-truncate me-2" id="label_filBdUnit">Semua unit</span>
                                        <span id="badge_filBdUnit" style="display:none;">0</span>
                                    </button>
                                    <div class="dropdown-menu p-2 unit-ms-menu" aria-labelledby="btn_filBdUnit">
                                        <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                            <div class="form-check mb-0 d-flex align-items-center gap-2" style="padding-left:0;">
                                                <input class="form-check-input m-0" type="checkbox" id="checkAll_filBdUnit" checked onchange="toggleSelectAllUnits('filBdUnit', this.checked)">
                                                <label class="form-check-label small fw-medium mb-0" for="checkAll_filBdUnit">Pilih semua</label>
                                            </div>
                                            <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" onclick="clearUnitMultiSelect('filBdUnit')">Kosongkan</button>
                                        </div>
                                        <div class="mb-2">
                                            <input type="text" class="form-control form-control-sm" placeholder="Cari unit..." oninput="filterUnitOptions('filBdUnit', this.value)">
                                        </div>
                                        <div class="unit-ms-options" id="options_filBdUnit" style="max-height: 220px; overflow-y: auto;"></div>
                                    </div>
                                    <select id="filBdUnit" class="d-none" multiple></select>
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="filBdSourceBy" data-admin-col="Kolom P (Source by)">Sumber temuan</label>
                                <select id="filBdSourceBy" class="form-select">
                                    <option value="">Semua sumber</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdSpv" data-admin-col="Kolom I (Supervisor)">Supervisor</label>
                                <select id="filBdSpv" class="form-select" onchange="onBdSpvChange()">
                                    <option value="">Semua supervisor</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdTl" data-admin-col="Kolom H (Team Leader)">Team leader</label>
                                <select id="filBdTl" class="form-select" onchange="onBdTlChange()">
                                    <option value="">Semua team leader</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdKategoriL" data-admin-col="Kolom L (Kategori)">Kategori</label>
                                <select id="filBdKategoriL" class="form-select">
                                    <option value="">Semua kategori</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdKip" data-admin-col="Kolom K (KIP)">KIP</label>
                                <select id="filBdKip" class="form-select">
                                    <option value="">Semua KIP</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdStatusSanggahan" data-admin-col="Kolom O (Status sanggahan)">Status sanggahan</label>
                                <select id="filBdStatusSanggahan" class="form-select">
                                    <option value="all" selected>Total temuan (sebelum sanggahan)</option>
                                    <option value="net">Bad tiket bersih (setelah sanggahan diterima)</option>
                                    <option value="only_sanggahan">Sanggahan diterima</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filBdAgentSearch" data-admin-col="Kolom G (Nama Agent)">Cari agent</label>
                                <input type="text" id="filBdAgentSearch" class="form-control"
                                    placeholder="Nama agent..." onkeydown="if(event.key==='Enter') applyAndCloseBdFilter();">
                            </div>
                        </div>
                        <div class="dash-filter-footer">
                            <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnQuickResetBdFilter" onclick="resetBreakdownFilters()">Atur ulang</button>
                            <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" id="btnCariBreakdown" onclick="applyAndCloseBdFilter()">Terapkan filter</button>
                        </div>
                    </div>
                </section>

                <!-- Skeleton Loading Saat Data Awal Diambil -->
                <div id="bdSkeletonOverlay" aria-hidden="true">
                    <span class="mata-skeleton" style="height:260px; border-radius:16px;"></span>
                    <span class="mata-skeleton" style="height:260px; border-radius:16px;"></span>
                </div>

                <!-- Empty state (kondisi awal sebelum Terapkan filter ditekan) -->
                <section class="mata-stage cmp-empty-card" id="breakdownEmptyState" aria-live="polite">
                    <div class="cmp-empty-icon-ring" aria-hidden="true">
                        <i class="fa-solid fa-users-viewfinder"></i>
                    </div>
                    <h3 class="cmp-empty-title">Pilih filter untuk mulai menganalisis tim</h3>
                    <p class="cmp-empty-desc">Ringkasan total temuan tim, TOP 5 KIP teratas, rekomendasi improvement, pemetaan agent, dan rincian catatan solver akan tampil setelah kamu menekan Terapkan filter.</p>
                    <div class="cmp-empty-steps">
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">1</span>
                            <span>Atur filter periode atau tim</span>
                        </div>
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">2</span>
                            <span>Pilih status sanggahan</span>
                        </div>
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">3</span>
                            <span>Tekan Terapkan filter</span>
                        </div>
                    </div>
                </section>

                <div id="breakdownResultContainer" style="display:none;">
                    <!-- 2 & 3. Row 1: Hero Card Gradient Maroon + Kartu KIP yang paling sering jadi temuan -->
                    <div class="bd-row-1-grid">
                        <section class="mata-hero-card" id="bdHeroSection" aria-live="polite">
                            <div class="mata-hero-top">
                                <p class="hero-kicker" id="bdHeroKicker">Total temuan tim</p>
                                <div class="hero-number-row">
                                    <span class="hero-number tabular" id="bdKpiTotalBad">-</span>
                                    <span class="hero-unit-label">tiket</span>
                                </div>
                                <div class="hero-badge-row" id="bdHeroBadgeRow"></div>
                                <p class="hero-equation tabular" id="bdKpiSanggahanPills" style="display:none;"></p>
                            </div>

                            <div class="bd-submetrics">
                                <div class="bd-submetric-item">
                                    <span class="bd-submetric-label">Agent dengan temuan</span>
                                    <div id="bdKpiAgentKenaBad" class="bd-submetric-val">-</div>
                                </div>
                            </div>

                            <div id="bdExecutiveNarrative"></div>
                        </section>

                        <section class="mata-stage" id="bdTopKipStage">
                            <div class="mata-stage-head">
                                <div>
                                    <h3 class="mata-stage-title">KIP yang paling sering jadi temuan</h3>
                                    <p class="mata-stage-sub">TOP 5 KIP teratas</p>
                                </div>
                            </div>
                            <div class="cat-rank-list" id="bdTopKipBars"></div>
                        </section>
                    </div>

                    <!-- 4 & 5. Row 2: Kartu Tindakan yang disarankan + Kartu Bad Tiket per kategori -->
                    <div class="bd-row-2-grid">
                        <section class="mata-stage bd-action-stage" id="bdActionStage">
                            <div class="mata-stage-head">
                                <div>
                                    <h3 class="mata-stage-title">Tindakan yang disarankan</h3>
                                    <p class="mata-stage-sub">Rekomendasi improvement</p>
                                </div>
                            </div>
                            <div id="bdCoachingActionBox"></div>
                        </section>

                        <section class="mata-stage" id="bdCategoryStage">
                            <div class="mata-stage-head">
                                <div>
                                    <h3 class="mata-stage-title">Bad Tiket per kategori</h3>
                                    <p class="mata-stage-sub">Menampilkan kategori ketidaksesuaian beserta jumlah Total Bad Ticket, Bad Ticket Bersih, dan Sanggahan Diterima.</p>
                                </div>
                            </div>
                            <div class="cat-rank-list" id="bdCategoryChips"></div>
                        </section>
                    </div>

                    <!-- 6. Pemetaan agent (Dua Tabel Sejajar) -->
                    <div class="mata-stage" id="bdAgentMappingStage">
                        <div class="mata-stage-head">
                            <div>
                                <h3 class="mata-stage-title">Pemetaan agent</h3>
                                <p class="mata-stage-sub">TOP 10 agent dengan temuan terbanyak dan paling sedikit</p>
                            </div>
                        </div>
                        <div class="bd-dual-tables">
                            <div>
                                <div class="bd-map-head-inline">
                                    <h3 class="dash-section-title mb-0">Agent dengan temuan terbanyak</h3>
                                    <span class="bd-map-badge is-coaching">Prioritas coaching</span>
                                </div>
                                <div class="mata-table-wrap" style="max-height: 360px;">
                                    <table class="mata-table bd-map-table">
                                        <thead>
                                            <tr>
                                                <th width="8%" class="text-center">No</th>
                                                <th>Nama agent</th>
                                                <th>Unit</th>
                                                <th>Team leader</th>
                                                <th>Supervisor</th>
                                                <th>KIP</th>
                                                <th class="text-end" width="14%">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody id="breakdownTopHighestTable"></tbody>
                                    </table>
                                </div>
                            </div>

                            <div>
                                <div class="bd-map-head-inline">
                                    <h3 class="dash-section-title mb-0">Agent dengan temuan paling sedikit</h3>
                                    <span class="bd-map-badge is-best">Terbaik</span>
                                </div>
                                <div class="mata-table-wrap" style="max-height: 360px;">
                                    <table class="mata-table bd-map-table">
                                        <thead>
                                            <tr>
                                                <th width="8%" class="text-center">No</th>
                                                <th>Nama agent</th>
                                                <th>Unit</th>
                                                <th>Team leader</th>
                                                <th>Supervisor</th>
                                                <th>KIP</th>
                                                <th class="text-end" width="14%">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody id="breakdownTopLowestTable"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 7. Rincian temuan dan catatan solver -->
                    <div class="mata-stage" id="bdTemuanStage">
                        <div class="mata-stage-head">
                            <div>
                                <h3 class="mata-stage-title">Rincian temuan dan catatan solver</h3>
                                <p class="mata-stage-sub" id="bdTemuanTableSummaryText">Memuat daftar temuan...</p>
                            </div>
                            <div class="dash-section-actions">
                                <span id="bdTemuanCountBadge" class="bd-ticket-badge tabular">0 tiket</span>
                                <button type="button" class="mata-btn mata-btn-sm" onclick="downloadBreakdownTemuanExcel()">
                                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                                    <span>Unduh Excel</span>
                                </button>
                            </div>
                        </div>

                        <section class="dash-section" id="sectionBreakdownTemuan">
                            <div class="dash-table-toolbar">
                                <div class="dash-table-filters">
                                    <input type="text" id="searchTemuanMatrixInput" class="form-control form-control-sm"
                                        placeholder="Cari no tiket, agent, KIP, atau catatan..." oninput="renderBreakdownTemuanTable()" aria-label="Saring rincian temuan">
                                </div>
                                <span class="dash-scope-note" id="bdTemuanTableHintText">Setiap baris mewakili satu tiket</span>
                            </div>

                            <div class="mata-table-wrap" style="max-height: 440px;">
                                <table class="mata-table">
                                    <thead id="bdTemuanTableThead"></thead>
                                    <tbody id="bdTemuanTable"></tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    <!-- 8. Perbandingan tren harian per agent -->
                    <div class="mata-stage" id="bdTrendStage">
                        <section class="dash-section" id="bdAgentTrendSection">
                            <div class="mata-stage-head">
                                <div>
                                    <h3 class="mata-stage-title">Perbandingan tren harian per agent</h3>
                                    <p class="mata-stage-sub">Perubahan jumlah temuan antar dua bulan serta pergerakan harian per agent</p>
                                </div>
                                <div class="dash-section-actions">
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadBreakdownTableAsPng()">
                                        <i class="fa-solid fa-download" aria-hidden="true"></i>
                                        <span>Unduh PNG</span>
                                    </button>
                                </div>
                            </div>

                            <div class="dash-table-toolbar">
                                <div class="dash-table-filters">
                                    <input type="text" id="searchBreakdownAgentName" class="form-control form-control-sm"
                                        placeholder="Cari nama agent..." oninput="renderBreakdownTable(currentBreakdownFiltered)" aria-label="Cari nama agent di tabel tren">
                                    <span class="text-muted small">Bandingkan</span>
                                    <select id="bdTrendBulanA" class="form-select form-select-sm" style="width:auto; min-width:120px;"
                                        onchange="renderBreakdownTable(currentBreakdownFiltered)" aria-label="Bulan pertama perbandingan"></select>
                                    <span class="text-muted small">vs</span>
                                    <select id="bdTrendBulanB" class="form-select form-select-sm" style="width:auto; min-width:120px;"
                                        onchange="renderBreakdownTable(currentBreakdownFiltered)" aria-label="Bulan kedua perbandingan"></select>
                                    <select id="bdSortMode" class="form-select form-select-sm" style="width:auto; min-width:180px;"
                                        onchange="renderBreakdownTable(currentBreakdownFiltered)" aria-label="Urutkan daftar agent">
                                        <option value="total_desc">Urutkan: Total tertinggi</option>
                                        <option value="total_asc">Urutkan: Total terendah</option>
                                        <option value="naik">Urutkan: Kenaikan tertinggi</option>
                                        <option value="turun">Urutkan: Penurunan terbesar</option>
                                        <option value="stabil">Urutkan: Stabil</option>
                                        <option value="belum_ada_data">Urutkan: Belum ada data</option>
                                    </select>
                                </div>
                                <div class="dash-inline-key">
                                    <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> Tren harian</span>
                                </div>
                            </div>

                            <div class="mata-table-wrap" style="max-height: 540px;">
                                <table class="mata-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th>Nama agent</th>
                                            <th>Unit</th>
                                            <th>Team leader</th>
                                            <th>Supervisor</th>
                                            <th width="14%" class="text-center" id="thBdBulanA">Bulan awal</th>
                                            <th width="14%" class="text-center" id="thBdBulanB">Bulan ini</th>
                                            <th width="18%" class="text-center">Perubahan</th>
                                            <th width="14%">Tren harian</th>
                                            <th width="10%" class="text-end">Grafik</th>
                                        </tr>
                                    </thead>
                                    <tbody id="breakdownAgentTable"></tbody>
                                </table>
                            </div>
                            <p class="bd-table-foot-note" id="bdTrendFootNote">Basis angka mengikuti filter Status sanggahan; "Awal" dan "Sgh" menampilkan total temuan awal dan sanggahan diterima.</p>
                        </section>
                    </div>
                </div>
            </div>

            <div id="page-breakdown-kip" style="display:none;">
                <header class="dash-header">
                    <div>
                        <h2 class="dash-title">KIP Insights</h2>
                        <p class="dash-filter-summary" id="kipHeaderSubtitle">Pilih filter dan tekan Terapkan filter untuk menampilkan analisis KIP</p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="dash-scope-note" id="kipDomainScopeLabel">Layanan Fixed</span>
                        <span id="kipDomainBadge" style="display:none;">Fixed</span>
                        <button type="button" class="mata-btn mata-btn-sm" id="btnCopyKipSummary" onclick="copyKipExecutiveSummary()" disabled>Salin rangkuman</button>
                        <button type="button" class="mata-btn mata-btn-sm" id="btnExportKipExcel" onclick="downloadKipBreakdownExcel()" disabled>
                            <i class="fa-solid fa-download" aria-hidden="true"></i>
                            <span>Unduh Excel</span>
                        </button>
                    </div>
                </header>

                <!-- 1. Panel Filter Lengkap Terbuka Secara Default -->
                <section class="kip-filter-card mata-stage" aria-label="Filter KIP Insights">
                    <div class="dash-filter-top">
                        <p class="dash-filter-summary" id="kipFilterSummary">Belum ada analisis KIP ditampilkan. Atur filter di bawah lalu tekan <strong>Terapkan filter</strong>.</p>
                        <div class="dash-filter-actions">
                            <span class="kip-basis-pill" id="kipBasisBadge">Basis: Temuan awal</span>
                            <button type="button" class="mata-btn mata-btn-sm" id="btnToggleKipFilter" aria-expanded="true" aria-controls="kipFilterDrawer" onclick="toggleKipFilterDrawer()">Sembunyikan filter</button>
                        </div>
                    </div>

                    <div id="kipActiveFilterChipsWrap" class="align-items-center gap-2 mt-2" style="display:none;">
                        <div class="mata-filter-chips" id="kipActiveFilterChips" aria-label="Filter aktif KIP Insights"></div>
                    </div>

                    <div class="dash-filter-drawer mt-3" id="kipFilterDrawer" style="background:transparent; border:none; padding:0;">
                        <div class="kip-filter-grid">
                            <div>
                                <label class="form-label" for="filKipTanggal" data-admin-col="Kolom A (Tanggal)">Tanggal (s.d.)</label>
                                <select id="filKipTanggal" class="form-select">
                                    <option value="">Semua tanggal</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filKipBulan" data-admin-col="Kolom B (Bulan)">Bulan</label>
                                <select id="filKipBulan" class="form-select">
                                    <option value="">Semua bulan</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filKipTahun" data-admin-col="Kolom C (Tahun)">Tahun</label>
                                <select id="filKipTahun" class="form-select">
                                    <option value="">Semua tahun</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="btn_filKipUnit" data-admin-col="Kolom J (Unit Name)">Unit</label>
                                <div class="dropdown unit-ms-dropdown" id="dropdown_filKipUnit">
                                    <button class="form-select text-start d-flex justify-content-between align-items-center" type="button" id="btn_filKipUnit" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                        <span class="unit-ms-text text-truncate me-2" id="label_filKipUnit">Semua unit</span>
                                        <span id="badge_filKipUnit" style="display:none;">0</span>
                                    </button>
                                    <div class="dropdown-menu p-2 unit-ms-menu" aria-labelledby="btn_filKipUnit">
                                        <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                            <div class="form-check mb-0 d-flex align-items-center gap-2" style="padding-left:0;">
                                                <input class="form-check-input m-0" type="checkbox" id="checkAll_filKipUnit" checked onchange="toggleSelectAllUnits('filKipUnit', this.checked)">
                                                <label class="form-check-label small fw-medium mb-0" for="checkAll_filKipUnit">Pilih semua</label>
                                            </div>
                                            <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" onclick="clearUnitMultiSelect('filKipUnit')">Kosongkan</button>
                                        </div>
                                        <div class="mb-2">
                                            <input type="text" class="form-control form-control-sm" placeholder="Cari unit..." oninput="filterUnitOptions('filKipUnit', this.value)">
                                        </div>
                                        <div class="unit-ms-options" id="options_filKipUnit" style="max-height: 220px; overflow-y: auto;"></div>
                                    </div>
                                    <select id="filKipUnit" class="d-none" multiple></select>
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="filKipSourceBy" data-admin-col="Kolom P (Source by)">Sumber temuan</label>
                                <select id="filKipSourceBy" class="form-select">
                                    <option value="">Semua sumber</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filKipKategoriL" data-admin-col="Kolom L (Kategori)">Kategori temuan</label>
                                <select id="filKipKategoriL" class="form-select">
                                    <option value="">Semua kategori</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filKipNama" data-admin-col="Kolom K (KIP)">KIP</label>
                                <select id="filKipNama" class="form-select">
                                    <option value="">Semua KIP</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="filKipStatusSanggahan" data-admin-col="Kolom O (Status sanggahan)">Status sanggahan</label>
                                <select id="filKipStatusSanggahan" class="form-select kip-status-select">
                                    <option value="all" selected>Semua temuan awal (sebelum sanggahan)</option>
                                    <option value="net">Bad tiket bersih (setelah sanggahan diterima)</option>
                                    <option value="only_sanggahan">Hanya sanggahan diterima</option>
                                </select>
                            </div>
                            <div class="kip-keyword-col">
                                <label class="form-label" for="searchKipInput" data-admin-col="Kolom K, L, M, N">Kata kunci</label>
                                <input type="text" id="searchKipInput" class="form-control"
                                    placeholder="Cari KIP, detail, atau catatan..." onkeydown="if(event.key==='Enter') applyAndCloseKipFilter();">
                            </div>
                            <div class="kip-filter-actions-inline">
                                <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnQuickResetKipFilter" onclick="resetBreakdownKipFilters()">Atur ulang</button>
                                <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" id="btnCariBreakdownKip" onclick="applyAndCloseKipFilter()">Terapkan filter</button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Skeleton Loading Saat Data Awal Diambil -->
                <div id="kipSkeletonOverlay" aria-hidden="true">
                    <span class="mata-skeleton" style="height:380px; border-radius:16px;"></span>
                    <div class="kip-right-stack">
                        <span class="mata-skeleton" style="height:210px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:150px; border-radius:16px;"></span>
                    </div>
                </div>

                <!-- Empty state (kondisi awal sebelum Terapkan filter ditekan) -->
                <section class="mata-stage cmp-empty-card" id="kipEmptyState" aria-live="polite">
                    <div class="cmp-empty-icon-ring" aria-hidden="true">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h3 class="cmp-empty-title">Pilih filter untuk mulai menganalisis KIP</h3>
                    <p class="cmp-empty-desc">Ringkasan total temuan KIP, TOP 10 KIP terbanyak, sebaran kategori, dan daftar ketidaksesuaian KIP akan tampil setelah kamu menekan Terapkan filter.</p>
                    <div class="cmp-empty-steps">
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">1</span>
                            <span>Atur filter periode, unit, atau kategori</span>
                        </div>
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">2</span>
                            <span>Pilih status sanggahan atau kata kunci</span>
                        </div>
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">3</span>
                            <span>Tekan Terapkan filter</span>
                        </div>
                    </div>
                </section>

                <div id="kipResultContainer" style="display:none;">
                    <!-- 2. Baris 1: Hero + Ringkasan & Tindakan Korektif (Grid 5fr / 7fr) -->
                    <div class="kip-row-1-grid">
                        <section class="mata-hero-card" id="kipHeroCard" aria-live="polite">
                            <div>
                                <span id="kipExecFilterLabel" style="display:none;">Semua data</span>
                                <p class="hero-kicker" id="kipHeroKicker">TOTAL TEMUAN AWAL KIP</p>
                                <div class="hero-number-row">
                                    <span class="hero-number tabular" id="kipKpiTotalTiket">-</span>
                                    <span class="hero-unit-label">tiket</span>
                                </div>
                                <div class="hero-badge-row" id="kipHeroBadgeRow"></div>
                                <span id="kipKpiTotalTiketSub" style="display:none;"></span>

                                <div class="kip-hero-divider">
                                    <div>
                                        <span class="kip-hero-meta-label">KIP terdampak</span>
                                        <span class="kip-hero-meta-val tabular" id="kipKpiTotalKip">-</span>
                                        <span id="kipKpiTotalKipSub" style="display:none;"></span>
                                    </div>
                                    <div>
                                        <span class="kip-hero-meta-label">KIP tersering</span>
                                        <span class="kip-hero-meta-val" id="kipKpiTopKipName" title="-">-</span>
                                        <span class="kip-hero-meta-sub tabular" id="kipKpiTopKipStat">-</span>
                                    </div>
                                    <div class="kip-hero-meta-full">
                                        <span class="kip-hero-meta-label">Kategori dominan</span>
                                        <span class="kip-hero-meta-val" id="kipKpiTopKategoriName" title="-">-</span>
                                        <span class="kip-hero-meta-sub tabular" id="kipKpiTopKategoriStat">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="kip-hero-comp-wrap">
                                <div class="kip-hero-comp-label">KOMPOSISI KATEGORI</div>
                                <div class="kip-hero-comp-bar" id="kipHeroCompBar" aria-label="Komposisi proporsi kategori"></div>
                                <div class="kip-hero-comp-legend tabular" id="kipHeroCompLegend">-</div>
                            </div>
                        </section>

                        <div class="kip-right-stack">
                            <section class="mata-stage" id="kipSummaryCard">
                                <div class="mata-stage-head">
                                    <div>
                                        <h3 class="mata-stage-title">Summary</h3>
                                        <p class="mata-stage-sub">Total temuan KIP, catatan solver berulang, serta KIP dengan temuan tertinggi</p>
                                    </div>
                                </div>
                                <div id="kipNarrativeText" class="kip-narrative-wrap"></div>
                            </section>

                            <section class="mata-stage bd-action-stage" id="kipActionCard">
                                <div class="mata-stage-head">
                                    <div>
                                        <h3 class="mata-stage-title">Suggest tindakan korektif</h3>
                                        <p class="mata-stage-sub">Untuk supervisor dan team leader</p>
                                    </div>
                                </div>
                                <div id="kipActionGrid"></div>
                            </section>
                        </div>
                    </div>

                    <!-- 3. Baris 2: Dua Kartu Sejajar (TOP 10 KIP & Bad Tiket per kategori) -->
                    <div class="kip-row-2-grid">
                        <section class="mata-stage" id="kipTop10Card">
                            <div class="mata-stage-head">
                                <div>
                                    <h3 class="mata-stage-title">TOP 10 KIP yang paling sering jadi temuan</h3>
                                    <p class="mata-stage-sub" id="kipTop10Sub">Total temuan awal · pilih salah satu KIP untuk memfokuskan tabel di bawah</p>
                                </div>
                            </div>
                            <div class="cat-rank-list" id="kipTopRankList"></div>
                        </section>

                        <section class="mata-stage" id="kipCategoryDistCard">
                            <div class="mata-stage-head">
                                <div>
                                    <h3 class="mata-stage-title">Bad Tiket per kategori</h3>
                                    <p class="mata-stage-sub" id="kipCategoryDistSub">Menampilkan kategori ketidaksesuaian beserta jumlah Total Bad Ticket, Bad Ticket Bersih, dan Sanggahan Diterima.</p>
                                </div>
                            </div>
                            <div class="cat-rank-list" id="kipCategoryRankList"></div>
                        </section>
                    </div>

                    <!-- 4. Tabel Daftar Ketidaksesuaian KIP dan Kategori -->
                    <section class="mata-stage" id="sectionKipTable">
                        <div class="mata-stage-head">
                            <div>
                                <h3 class="mata-stage-title">Daftar ketidaksesuaian KIP dan kategori</h3>
                                <p class="mata-stage-sub" id="kipTableCountInfo">Menampilkan ringkasan detil temuan dan catatan solver</p>
                            </div>
                            <div class="dash-section-actions">
                                <button type="button" class="mata-btn mata-btn-sm" onclick="downloadKipBreakdownExcel()">
                                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                                    <span>Unduh Excel</span>
                                </button>
                            </div>
                        </div>

                        <div class="dash-table-toolbar">
                            <div class="dash-table-filters">
                                <input type="text" class="form-control form-control-sm" id="searchKipTable"
                                    placeholder="Cari KIP, kategori, detail, atau catatan..." oninput="handleKipTableSearch()" aria-label="Saring daftar KIP">
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <label class="text-muted small mb-0" for="kipTablePageSize">Tampilkan</label>
                                <select id="kipTablePageSize" class="form-select form-select-sm" style="width:auto;" onchange="handleKipPageSizeChange()">
                                    <option value="10">10 baris</option>
                                    <option value="25" selected>25 baris</option>
                                    <option value="50">50 baris</option>
                                    <option value="100">100 baris</option>
                                </select>
                            </div>
                        </div>

                        <div class="mata-table-wrap" style="max-height: 620px;">
                            <table class="mata-table" id="tableKipBreakdown">
                                <thead>
                                    <tr>
                                        <th width="4%">No</th>
                                        <th style="min-width:200px;" data-admin-col="Kolom K">KIP</th>
                                        <th style="min-width:185px;" data-admin-col="Kolom L">Kategori</th>
                                        <th width="15%" class="text-end">Jumlah</th>
                                        <th style="min-width:250px;" data-admin-col="Kolom M">Ringkasan detail temuan</th>
                                        <th style="min-width:250px;" data-admin-col="Kolom N">Ringkasan catatan solver</th>
                                        <th width="9%" class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyKipBreakdown"></tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2" id="kipPaginationWrapper">
                            <span class="small tabular" style="color:var(--muted);" id="kipPaginationText">Menampilkan 0 dari 0 data</span>
                            <ul class="mata-pagination" id="kipPaginationUl"></ul>
                        </div>
                    </section>
                </div>
            </div>

            <div id="page-compare-range" style="display:none;">
                <!-- Banner resmi khusus cetak PDF -->
                <div class="print-header-banner d-none mb-3 pb-2 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold m-0" style="color:#8B1A3A !important; font-size:1.25rem;">MATA - Laporan Perbandingan Periode</h3>
                            <span class="text-muted small" style="font-size:0.8rem;">Monitoring Akurasi Tiket (<span id="printCmpDomainText">Fixed Broadband</span>)</span>
                        </div>
                        <div class="text-end text-muted small" style="font-size:0.75rem;">
                            <div class="fw-bold" id="printCmpPeriodMeta">Bulan A vs Bulan B</div>
                        </div>
                    </div>
                </div>

                <!-- 1. Header -->
                <header class="dash-header compare-page-header-web">
                    <div>
                        <h2 class="dash-title">Perbandingan periode</h2>
                        <p class="dash-filter-summary" id="cmpHeaderSubtitle">Pilih rentang tanggal dan dua bulan untuk dibandingkan</p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="dash-scope-note" id="cmpDomainScopeLabel">Layanan Fixed</span>
                        <span id="compareDomainBadge" style="display:none;">Fixed</span>
                        <div class="dash-section-actions no-print">
                            <button type="button" class="mata-btn mata-btn-sm" id="btnPrintComparePdf" onclick="printPeriodComparison()" disabled>Cetak atau simpan PDF</button>
                        </div>
                    </div>
                </header>

                <!-- 2. Panel Filter (Kondisi Awal Kosong) -->
                <section class="mata-stage cmp-filter-card compare-filter-card" aria-label="Filter Perbandingan periode">
                    <div class="cmp-filter-top">
                        <p class="cmp-filter-notice" id="cmpFilterNotice">Belum ada periode yang dipilih. Isi kolom bertanda <span class="cmp-req-star">*</span> untuk membandingkan <strong>semua temuan awal (sebelum sanggahan)</strong>.</p>
                        <div class="dash-filter-actions no-print">
                            <span class="kip-basis-pill" id="cmpBasisBadge">Basis: Temuan awal</span>
                            <button type="button" class="mata-btn mata-btn-sm" id="btnToggleCmpFilter" aria-expanded="true" aria-controls="cmpFilterDrawer" onclick="toggleCmpFilterDrawer()">Sembunyikan filter</button>
                        </div>
                    </div>

                    <div id="cmpFilterDrawer">
                        <div class="cmp-filter-grid">
                            <div>
                                <label class="form-label" for="cmpTglAwal">Dari tanggal<span class="cmp-req-star" aria-hidden="true">*</span></label>
                                <select id="cmpTglAwal" class="form-select is-empty" onchange="onCompareFilterInputChange()" aria-required="true">
                                    <option value="">Pilih tanggal awal</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="cmpTglAkhir">Sampai tanggal<span class="cmp-req-star" aria-hidden="true">*</span></label>
                                <select id="cmpTglAkhir" class="form-select is-empty" onchange="onCompareFilterInputChange()" aria-required="true">
                                    <option value="">Pilih tanggal akhir</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="cmpBulanA">Bulan pertama (acuan)<span class="cmp-req-star" aria-hidden="true">*</span></label>
                                <select id="cmpBulanA" class="form-select is-empty" onchange="onCompareFilterInputChange()" aria-required="true">
                                    <option value="">Pilih bulan acuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="cmpBulanB">Bulan pembanding<span class="cmp-req-star" aria-hidden="true">*</span></label>
                                <select id="cmpBulanB" class="form-select is-empty" onchange="onCompareFilterInputChange()" aria-required="true">
                                    <option value="">Pilih bulan pembanding</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="btn_cmpUnit" data-admin-col="Kolom J (Unit Name)">Unit</label>
                                <div class="dropdown unit-ms-dropdown" id="dropdown_cmpUnit">
                                    <button class="form-select text-start d-flex justify-content-between align-items-center" type="button" id="btn_cmpUnit" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                        <span class="unit-ms-text text-truncate me-2" id="label_cmpUnit">Semua Unit</span>
                                        <span id="badge_cmpUnit" style="display:none;">0</span>
                                    </button>
                                    <div class="dropdown-menu p-2 unit-ms-menu" aria-labelledby="btn_cmpUnit">
                                        <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                                            <div class="form-check mb-0 d-flex align-items-center gap-2" style="padding-left:0;">
                                                <input class="form-check-input m-0" type="checkbox" id="checkAll_cmpUnit" checked onchange="toggleSelectAllUnits('cmpUnit', this.checked)">
                                                <label class="form-check-label small fw-medium mb-0" for="checkAll_cmpUnit">Pilih semua</label>
                                            </div>
                                            <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" onclick="clearUnitMultiSelect('cmpUnit')">Kosongkan</button>
                                        </div>
                                        <div class="mb-2">
                                            <input type="text" class="form-control form-control-sm" placeholder="Cari unit..." oninput="filterUnitOptions('cmpUnit', this.value)">
                                        </div>
                                        <div class="unit-ms-options" id="options_cmpUnit" style="max-height: 220px; overflow-y: auto;"></div>
                                    </div>
                                    <select id="cmpUnit" class="d-none" multiple></select>
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="cmpKategoriL" data-admin-col="Kolom L (Kategori)">Kategori temuan</label>
                                <select id="cmpKategoriL" class="form-select" onchange="onCompareFilterInputChange()">
                                    <option value="">Semua kategori</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="cmpSourceBy" data-admin-col="Kolom P (Source by)">Sumber temuan</label>
                                <select id="cmpSourceBy" class="form-select" onchange="onCompareFilterInputChange()">
                                    <option value="">Semua sumber</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="cmpStatusSanggahan" data-admin-col="Kolom O (Status sanggahan)">Status sanggahan</label>
                                <select id="cmpStatusSanggahan" class="form-select is-cmp-highlighted" onchange="onCompareStatusChange()">
                                    <option value="all" selected>Semua temuan awal (sebelum sanggahan)</option>
                                    <option value="net">Bad tiket bersih (setelah sanggahan diterima)</option>
                                    <option value="only_sanggahan">Hanya sanggahan diterima</option>
                                </select>
                            </div>
                        </div>

                        <div id="cmpValidationMsg" class="cmp-validation-msg" role="status" aria-live="polite"></div>

                        <div class="cmp-filter-footer no-print">
                            <div class="cmp-shortcut-chips" role="group" aria-label="Pintasan periode perbandingan">
                                <button type="button" class="cmp-shortcut-chip" onclick="applyCompareShortcut('mtd')">Bulan ini vs bulan lalu (tgl 1-hari ini)</button>
                                <button type="button" class="cmp-shortcut-chip" onclick="applyCompareShortcut('full')">Bulan penuh vs bulan lalu</button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="mata-btn mata-btn-ghost mata-btn-sm" id="btnQuickResetCmpFilter" onclick="resetCompareRange()">Atur ulang</button>
                                <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" id="btnCariCompareRange" onclick="applyAndCloseCompareFilter()" disabled>Bandingkan periode</button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 3. Empty State (Sebelum Dibandingkan) -->
                <section class="mata-stage cmp-empty-card" id="compareEmptyState" aria-live="polite">
                    <div class="cmp-empty-icon-ring" aria-hidden="true">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>
                    <h3 class="cmp-empty-title">Pilih periode untuk mulai membandingkan</h3>
                    <p class="cmp-empty-desc">Hasil perbandingan selisih tiket, pengaruh sanggahan, tren harian, dan perubahan per kategori akan tampil setelah kamu menekan Bandingkan periode.</p>
                    <div class="cmp-empty-steps">
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">1</span>
                            <span>Pilih rentang tanggal</span>
                        </div>
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">2</span>
                            <span>Pilih bulan acuan dan pembanding</span>
                        </div>
                        <div class="cmp-empty-step">
                            <span class="kip-step-num" aria-hidden="true">3</span>
                            <span>Tekan Bandingkan periode</span>
                        </div>
                    </div>
                </section>

                <!-- Skeleton Loading Overlay -->
                <div id="cmpSkeletonOverlay" aria-hidden="true">
                    <span class="mata-skeleton" style="height:370px; border-radius:16px;"></span>
                    <div class="kip-right-stack">
                        <span class="mata-skeleton" style="height:175px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:175px; border-radius:16px;"></span>
                    </div>
                </div>

                <!-- 4. Baris 1: Hero Selisih (5fr) + Insight & Suggest Tindakan Korektif (7fr) -->
                <div id="compareOverviewStage" style="display:none;">
                    <div class="cmp-row-1-grid" id="compareExecutiveSummaryRow">
                        <section class="mata-hero-card" id="cmpHeroCard" aria-live="polite">
                            <div class="mata-hero-top">
                                <p class="hero-kicker" id="cmpHeroKicker">SELISIH TEMUAN AWAL</p>
                                <div class="hero-number-row">
                                    <span class="hero-number tabular" id="cmpGrowthValue">0</span>
                                    <span class="hero-unit-label" id="cmpGrowthUnitLabel">tiket</span>
                                </div>
                                <div class="hero-badge-row" id="cmpHeroChipRow"></div>

                                <div class="cmp-hero-glass-grid">
                                    <div class="cmp-hero-glass">
                                        <span class="cmp-hero-glass-label" id="cmpLabelA">Bulan A</span>
                                        <span class="cmp-hero-glass-val tabular" id="cmpTotalA">-</span>
                                        <span class="cmp-hero-glass-sub tabular" id="cmpPillsA">-</span>
                                    </div>
                                    <div class="cmp-hero-glass is-bright">
                                        <span class="cmp-hero-glass-label" id="cmpLabelB">Bulan B</span>
                                        <span class="cmp-hero-glass-val tabular" id="cmpTotalB">-</span>
                                        <span class="cmp-hero-glass-sub tabular" id="cmpPillsB">-</span>
                                    </div>
                                    <div class="cmp-hero-glass is-full">
                                        <div>
                                            <span class="cmp-hero-glass-label">Rata-rata per hari</span>
                                            <span class="cmp-hero-glass-val tabular" id="execDailyAvg">-</span>
                                        </div>
                                        <span class="cmp-hero-glass-sub tabular" id="execDailyAvgSub">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="cmp-hero-cat-foot">
                                <div class="kip-hero-comp-label">PERUBAHAN PER KATEGORI</div>
                                <div class="cmp-hero-cat-list tabular" id="cmpHeroCatList">-</div>
                            </div>
                        </section>

                        <div class="kip-right-stack">
                            <section class="mata-stage" id="cmpInsightCard">
                                <div class="mata-stage-head">
                                    <div>
                                        <h3 class="mata-stage-title">Insight</h3>
                                        <p class="mata-stage-sub">Perbandingan jumlah tiket antarperiode dan dampak sanggahan yang diterima</p>
                                    </div>
                                </div>
                                <p id="execNarrativeText" class="kip-narrative-text mb-0"></p>
                            </section>

                            <section class="mata-stage bd-action-stage" id="cmpActionCard">
                                <div class="mata-stage-head">
                                    <div>
                                        <h3 class="mata-stage-title">Suggest tindakan korektif</h3>
                                        <p class="mata-stage-sub">Untuk supervisor dan team leader</p>
                                    </div>
                                </div>
                                <div id="execRecommendations"></div>
                            </section>
                        </div>
                    </div>
                </div>

                <!-- 5. Kartu Pengaruh Sanggahan Diterima -->
                <section class="mata-stage" id="compareSanggahanSection" style="display:none;">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Pengaruh sanggahan diterima</h3>
                            <p class="mata-stage-sub">Perbandingan jumlah temuan awal, sanggahan yang diterima, dan Bad Ticket bersih</p>
                        </div>
                    </div>
                    <div class="cmp-sgh-grid">
                        <div id="cmpSanggahanBars"></div>
                        <div class="mata-table-wrap">
                            <table class="mata-table" id="tableCompareSanggahan">
                                <thead>
                                    <tr>
                                        <th width="38%">Status tiket</th>
                                        <th width="18%" class="text-center" id="thSanggahanA">Bulan A</th>
                                        <th width="18%" class="text-center" id="thSanggahanB">Bulan B</th>
                                        <th width="26%" class="text-center">Perubahan</th>
                                    </tr>
                                </thead>
                                <tbody id="compareSanggahanTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- 6. Kartu Perbandingan Bad Ticket Harian (Mtd) -->
                <section class="mata-stage cmp-banded-stage" id="compareChartRow" style="display:none;">
                    <div class="cmp-band-head">
                        <div class="cmp-band-title-wrap">
                            <span class="trend-band-num" aria-hidden="true">1</span>
                            <div>
                                <div class="trend-band-kicker">PERBANDINGAN HARIAN</div>
                                <h3 class="mata-stage-title">Perbandingan Bad Ticket Harian (Mtd)</h3>
                                <p class="mata-stage-sub" id="cmpChartMainSubTitle">Perbandingan Bad Ticket dan Sanggahan per Tanggal</p>
                            </div>
                        </div>
                        <div class="dash-section-actions no-print">
                            <div class="bd-seg-group" role="group" id="cmpChartLayoutToggle" aria-label="Tata letak grafik harian">
                                <button type="button" class="bd-seg-btn is-active" id="btnCmpViewDual" onclick="setCmpChartViewMode('dual')">Dua grafik terpisah</button>
                                <button type="button" class="bd-seg-btn" id="btnCmpViewCombined" onclick="setCmpChartViewMode('combined')">Grafik gabungan</button>
                            </div>
                        </div>
                    </div>

                    <div class="cmp-band-body">
                        <div id="cmpDualChartContainer" class="cmp-dual-charts">
                            <div class="cmp-chart-panel">
                                <div class="cmp-panel-head">
                                    <h4 class="cmp-panel-title" id="cmpChartTitleA">Bulan A</h4>
                                    <button type="button" class="mata-btn mata-btn-sm no-print" onclick="downloadChartPng('compareRangeA', 'Komposisi_Harian_BulanA')" aria-label="Unduh grafik PNG bulan acuan">PNG</button>
                                </div>
                                <div class="cmp-panel-meta" id="cmpDualSummaryA">-</div>
                                <div class="dash-inline-key mb-2">
                                    <span class="dash-key-item"><span class="dash-key-swatch is-compare"></span> Tetap bad tiket</span>
                                    <span class="dash-key-item"><span class="dash-key-swatch is-ok"></span> Sanggahan diterima</span>
                                    <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata</span>
                                </div>
                                <div class="dash-chart-box" style="height: 290px;"><canvas id="chartCompareRangeA" tabindex="0" role="img" aria-label="Grafik harian bulan acuan"></canvas></div>
                                <p class="cmp-chart-caption" id="cmpDualCaptionA">-</p>
                            </div>

                            <div class="cmp-chart-panel">
                                <div class="cmp-panel-head">
                                    <h4 class="cmp-panel-title" id="cmpChartTitleB">Bulan B</h4>
                                    <button type="button" class="mata-btn mata-btn-sm no-print" onclick="downloadChartPng('compareRangeB', 'Komposisi_Harian_BulanB')" aria-label="Unduh grafik PNG bulan pembanding">PNG</button>
                                </div>
                                <div class="cmp-panel-meta" id="cmpDualSummaryB">-</div>
                                <div class="dash-inline-key mb-2">
                                    <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> Tetap bad tiket</span>
                                    <span class="dash-key-item"><span class="dash-key-swatch is-ok"></span> Sanggahan diterima</span>
                                    <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata</span>
                                </div>
                                <div class="dash-chart-box" style="height: 290px;"><canvas id="chartCompareRangeB" tabindex="0" role="img" aria-label="Grafik harian bulan pembanding"></canvas></div>
                                <p class="cmp-chart-caption" id="cmpDualCaptionB">-</p>
                            </div>
                        </div>

                        <div id="cmpCombinedChartContainer" style="display:none;">
                            <div class="dash-section-head">
                                <div>
                                    <p class="dash-section-sub" id="cmpChartSubTitle">Perbandingan volume harian per tanggal antara kedua bulan.</p>
                                </div>
                                <div class="dash-section-actions no-print">
                                    <div class="bd-seg-group" role="group" id="cmpChartModeToggle" aria-label="Metrik grafik gabungan">
                                        <button type="button" class="bd-seg-btn is-active" id="btnCmpChartAll" onclick="setCmpChartMetric('all')">Temuan awal</button>
                                        <button type="button" class="bd-seg-btn" id="btnCmpChartNet" onclick="setCmpChartMetric('net')">Bad tiket bersih</button>
                                        <button type="button" class="bd-seg-btn" id="btnCmpChartSanggahan" onclick="setCmpChartMetric('sanggahan')">Sanggahan diterima</button>
                                    </div>
                                    <button type="button" class="mata-btn mata-btn-sm" onclick="downloadChartPng('compareRange', 'Perbandingan_Periode')" aria-label="Unduh grafik gabungan PNG">PNG</button>
                                </div>
                            </div>
                            <div class="dash-inline-key mb-2">
                                <span class="dash-key-item"><span class="dash-key-swatch is-compare"></span> <span id="cmpCombKeyA">Bulan A</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-bad" id="cmpCombSwatchB"></span> <span id="cmpCombKeyB">Bulan B</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata bulan pembanding</span>
                            </div>
                            <div class="dash-chart-box" style="height: 310px;"><canvas id="chartCompareRange" tabindex="0" role="img" aria-label="Grafik gabungan harian"></canvas></div>
                        </div>
                    </div>
                </section>

                <!-- 7. Kartu Bad Tiket per kategori -->
                <section class="mata-stage" id="compareCategoryRow" style="display:none;">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Bad Tiket per kategori</h3>
                            <p class="mata-stage-sub">Menampilkan perubahan Total Bad Ticket, Bad Ticket Bersih, dan Sanggahan Diterima pada setiap kategori</p>
                        </div>
                    </div>

                    <div class="mata-table-wrap">
                        <table class="mata-table" id="tableCompareCategory">
                            <thead>
                                <tr>
                                    <th width="27%">Kategori temuan</th>
                                    <th width="18%" class="text-center" id="cmpCatThA">Bulan A</th>
                                    <th width="18%" class="text-center" id="cmpCatThB">Bulan B</th>
                                    <th width="17%">Perbandingan</th>
                                    <th width="20%" class="text-center">Perubahan</th>
                                </tr>
                            </thead>
                            <tbody id="compareCategoryTable"></tbody>
                        </table>
                    </div>

                    <div class="cmp-cat-insight-cards" id="compareCategoryInsight"></div>
                </section>
            </div>

            <div id="page-user-management" style="display:none;">
                <header class="dash-header">
                    <div class="dash-header-left">
                        <h2 class="dash-title">Kelola akun</h2>
                        <p class="dash-subtitle">Kelola pengguna, hak akses peran Superadmin dan View, serta persetujuan pendaftaran dashboard.</p>
                    </div>
                    <div class="dash-header-meta">
                        <div class="dash-inline-actions">
                            <button type="button" class="mata-btn mata-btn-sm" onclick="loadUserManagementTable(); loadPendingRequests();">
                                <i class="fa-solid fa-rotate"></i> Muat ulang
                            </button>
                            <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" onclick="openUserModal('add')">
                                <i class="fa-solid fa-user-plus"></i> Tambah akun
                            </button>
                        </div>
                    </div>
                </header>

                <section class="mata-stage mata-stage-pending" id="pendingRequestsCard" style="display:none;">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Permintaan akses menunggu persetujuan</h3>
                            <p class="mata-stage-sub">Tinjau akun yang baru mendaftar sebelum diberikan akses dashboard.</p>
                        </div>
                        <div class="dash-inline-actions">
                            <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" onclick="approveAllAccessRequests()">
                                <i class="fa-solid fa-check-double"></i> Setujui semua
                            </button>
                        </div>
                    </div>
                    <div class="mata-table-wrap" style="max-height:240px;">
                        <table class="mata-table">
                            <thead>
                                <tr>
                                    <th width="8%" class="text-center">No</th>
                                    <th width="20%">CSDM</th>
                                    <th>Nama</th>
                                    <th width="26%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pendingRequestsTable"></tbody>
                        </table>
                    </div>
                </section>

                <section class="mata-stage">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Daftar akun pengguna</h3>
                            <p class="mata-stage-sub"><span id="userCountBadge">Total: 0 Pengguna</span></p>
                        </div>
                        <div class="mata-admin-controls">
                            <div class="mata-admin-search">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" id="searchUserManagement" class="mata-admin-input" placeholder="Cari username atau nama..." oninput="filterUserManagementTable()">
                            </div>
                            <select id="filterUserRoleSelect" class="mata-admin-select" onchange="filterUserManagementTable()">
                                <option value="all">Semua role</option>
                                <option value="superadmin">Superadmin</option>
                                <option value="user">View (User)</option>
                                <option value="telegram">Akses Kirim Telegram</option>
                            </select>
                        </div>
                    </div>

                    <div class="mata-table-wrap">
                        <table class="mata-table">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="15%">Username</th>
                                    <th width="19%">Nama</th>
                                    <th width="15%">Password</th>
                                    <th width="18%">Role dan hak akses</th>
                                    <th width="16%" class="text-center">Kirim Telegram</th>
                                    <th width="12%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="userManagementTable"></tbody>
                        </table>
                    </div>

                    <div class="mata-stage-meta">
                        <span>Role <strong>Superadmin</strong> dapat mengelola akun, log aktivitas, dan memberi izin <strong>Kirim Telegram</strong> ke akun <strong>View</strong> tertentu.</span>
                        <span id="userFilteredCountText"></span>
                    </div>
                </section>
            </div>

            <div id="page-activity-log" style="display:none;">
                <header class="dash-header">
                    <div class="dash-header-left">
                        <h2 class="dash-title">Log aktivitas</h2>
                        <p class="dash-subtitle">Riwayat masuk, keluar, dan perpindahan halaman setiap pengguna hingga 300 aktivitas terbaru.</p>
                    </div>
                    <div class="dash-header-meta">
                        <div class="dash-inline-actions">
                            <button type="button" class="mata-btn mata-btn-sm" id="btnDownloadActivityLog" onclick="downloadActivityLogsExcel()">
                                <i class="fa-solid fa-file-excel"></i> Unduh Excel
                            </button>
                            <button type="button" class="mata-btn mata-btn-sm" id="btnRefreshActivityLog" onclick="loadActivityLogs()">
                                <i class="fa-solid fa-rotate" id="iconRefreshLog"></i> Muat ulang
                            </button>
                        </div>
                    </div>
                </header>

                <section class="mata-stage">
                    <div class="mata-stage-head">
                        <div>
                            <h3 class="mata-stage-title">Riwayat aktivitas pengguna</h3>
                            <p class="mata-stage-sub"><span id="activityLogCountBadge">0 Aktivitas</span></p>
                        </div>
                        <div class="mata-admin-controls">
                            <div class="mata-admin-search">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" id="searchActivityLog" class="mata-admin-input" placeholder="Cari username, nama, atau aktivitas..." oninput="filterActivityLogsTable()">
                            </div>
                            <select id="filterActivityTypeSelect" class="mata-admin-select" onchange="filterActivityLogsTable()">
                                <option value="all">Semua tipe</option>
                                <option value="login">Login</option>
                                <option value="logout">Logout</option>
                                <option value="page">Navigasi halaman</option>
                            </select>
                        </div>
                    </div>

                    <div class="mata-table-wrap">
                        <table class="mata-table">
                            <thead>
                                <tr>
                                    <th width="6%" class="text-center">No</th>
                                    <th width="20%">Pengguna</th>
                                    <th width="14%">Role</th>
                                    <th width="38%">Aktivitas</th>
                                    <th width="22%">Waktu dan tanggal</th>
                                </tr>
                            </thead>
                            <tbody id="activityLogTable"></tbody>
                        </table>
                    </div>

                    <div class="mata-stage-meta">
                        <span>Audit log dicatat otomatis untuk keamanan dan transparansi operasional dashboard.</span>
                        <span id="activityFilteredCountText"></span>
                    </div>
                </section>
            </div>

            <div id="page-user-guide" style="display:none;">
                <div class="print-header-banner d-none mb-3 pb-2 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold m-0" style="color:#8B1A3A !important; font-size:1.25rem;">MATA - Panduan Penggunaan</h3>
                            <span class="text-muted small" style="font-size:0.8rem;">Monitoring Akurasi Tiket Call Center (Fixed dan Mobile)</span>
                        </div>
                        <div class="text-end text-muted small" style="font-size:0.75rem;">
                            <div class="fw-bold">Dashboard MATA</div>
                        </div>
                    </div>
                </div>

                <!-- 1. Banner Hero Gradient Maroon + Pencarian -->
                <header class="mata-hero-card" id="guideHeroBanner">
                    <div class="guide-hero-grid">
                        <div>
                            <p class="hero-kicker">PANDUAN</p>
                            <h1 class="guide-hero-title">Panduan penggunaan</h1>
                        </div>
                        <div class="guide-hero-right">
                            <div class="guide-hero-actions no-print">
                                <span class="guide-hero-badge">Fixed dan Mobile</span>
                                <button type="button" class="guide-hero-btn-ghost" onclick="printUserGuide()">Cetak atau simpan PDF</button>
                                <button type="button" class="guide-hero-btn-solid" onclick="showPage('dashboard')">Buka Dashboard</button>
                            </div>
                            <div class="guide-search-wrap no-print">
                                <i class="fa-solid fa-magnifying-glass guide-search-icon" aria-hidden="true"></i>
                                <input type="search" id="guideSearchInput" class="guide-search-input"
                                    placeholder="Cari panduan, misalnya 'sanggahan' atau 'filter'..."
                                    aria-label="Cari topik atau kata kunci dalam panduan">
                                <button type="button" id="btnClearGuideSearch" class="guide-search-clear" style="display:none;"
                                    onclick="clearGuideSearch()" aria-label="Hapus kata pencarian" title="Hapus kata pencarian">
                                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Skeleton Loading Overlay -->
                <div id="guideSkeletonOverlay" aria-hidden="true">
                    <span class="mata-skeleton" style="height:360px; border-radius:16px;"></span>
                    <div class="guide-main">
                        <span class="mata-skeleton" style="height:220px; border-radius:16px;"></span>
                        <span class="mata-skeleton" style="height:260px; border-radius:16px;"></span>
                    </div>
                </div>

                <!-- 2. Layout 2 Kolom (Daftar Topik Sticky Kiri 250px + Konten Kanan) -->
                <div class="guide-layout">
                    <aside class="guide-toc-aside no-print">
                        <div id="guideMobileJumpWrap">
                            <label class="form-label" for="guideMobileJump">Lompat ke topik</label>
                            <select id="guideMobileJump" class="form-select" aria-label="Lompat ke topik"
                                onchange="if(this.value) scrollToGuideSection(this.value);"></select>
                            <div id="guideMobileChips" class="guide-mobile-chips" aria-label="Pilihan topik cepat"></div>
                        </div>
                        <nav class="guide-toc" id="guideTocNav" aria-label="Daftar topik panduan"></nav>
                        <div class="guide-toc-help">
                            <strong>Butuh bantuan lain?</strong> Hubungi admin dashboard.
                        </div>
                    </aside>

                    <div class="guide-main">
                        <div id="guideTopicsContainer" class="guide-main" aria-live="polite"></div>

                        <section class="mata-stage guide-empty-search" id="guideNoSearchResults" style="display:none;" aria-live="polite">
                            <div class="cmp-empty-icon-ring" aria-hidden="true">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div>
                            <h2 class="cmp-empty-title">Tidak ada hasil</h2>
                            <p class="cmp-empty-desc">Kata kunci yang kamu cari belum ditemukan di daftar panduan. Coba kata lain seperti sanggahan, filter, atau KIP.</p>
                            <button type="button" class="mata-btn mata-btn-primary mata-btn-sm" onclick="clearGuideSearch()">Tampilkan semua topik</button>
                        </section>

                        <div class="guide-back-top-wrap no-print" id="guideBackTopWrap">
                            <button type="button" class="mata-btn mata-btn-sm" id="guideBackTopBtn" onclick="scrollToGuideTop()">
                                <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
                                <span>Kembali ke atas</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="userFormModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header text-white py-3 px-4"
                    style="background: linear-gradient(135deg, #7E0025 0%, #A30030 100%); border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold" id="userFormModalTitle"><i
                            class="fa-solid fa-user-gear me-2"></i>Tambah Akun</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="userFormAlert" class="alert alert-danger d-none p-2.5 small rounded-3" role="alert"></div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Username / CSDM</label>
                        <input type="text" id="userFormUsername" class="form-control rounded-3"
                            placeholder="Masukkan username / CSDM">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                        <input type="text" id="userFormNama" class="form-control rounded-3"
                            placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted" id="userFormPasswordLabel">Password</label>
                        <input type="password" id="userFormPassword" class="form-control rounded-3"
                            placeholder="Masukkan password">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted">Role &amp; Hak Akses</label>
                        <select id="userFormRole" class="form-select rounded-3" onchange="syncUserFormTelegramToggle()">
                            <option value="user">View (User - Akses Terbatas)</option>
                            <option value="superadmin">Superadmin (Akses Penuh)</option>
                        </select>
                        <div class="form-text small text-muted mt-1.5">
                            <i class="fa-solid fa-circle-info me-1"></i> Role <strong>View</strong> hanya dapat melihat
                            dashboard analitik. Role <strong>Superadmin</strong> dapat mengelola akun dan audit log.
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <div class="form-check form-switch d-flex align-items-center gap-2 ps-0">
                                <input class="form-check-input ms-0 mt-0 tg-access-switch" type="checkbox" role="switch" id="userFormCanSendTelegram">
                                <label class="form-check-label small fw-semibold" for="userFormCanSendTelegram">
                                    <i class="fa-solid fa-paper-plane me-1 text-danger" aria-hidden="true"></i>Izinkan kirim laporan Telegram
                                </label>
                            </div>
                            <div class="form-text small text-muted mt-1" id="userFormTelegramHelp">
                                Pengguna ini dapat melihat preview, menyalin, dan mengirim laporan Fixed &amp; Mobile ke Telegram dari dashboard.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2.5 px-4 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-light border px-4 fw-bold rounded-pill"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn fw-bold text-white px-4 rounded-pill shadow-sm"
                        style="background:#A30030;" id="userFormSaveBtn" onclick="saveUserForm()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="telegramSendModal" tabindex="-1" aria-labelledby="telegramSendModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 560px;">
            <div class="modal-content mata-modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header text-white py-3 px-4"
                    style="background: linear-gradient(135deg, #7E0025 0%, #A30030 100%); border-top-left-radius: 16px; border-top-right-radius: 16px;">
                    <h5 class="modal-title fw-bold mb-0" id="telegramSendModalTitle"><i
                            class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Kirim Laporan Telegram</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="tgSendStatusAlert" class="tg-send-alert d-none" role="status" aria-live="polite"></div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted d-block mb-2">Pilih Produk Laporan</label>
                        <div class="tg-product-grid" role="group" aria-label="Pilih produk laporan Telegram">
                            <button type="button" class="tg-product-option is-active" data-product="BOTH" aria-pressed="true" onclick="selectTelegramProduct('BOTH')">
                                <span class="tg-product-title">Fixed &amp; Mobile</span>
                                <span class="tg-product-desc">Kirim keduanya sekaligus</span>
                            </button>
                            <button type="button" class="tg-product-option" data-product="FIXED" aria-pressed="false" onclick="selectTelegramProduct('FIXED')">
                                <span class="tg-product-title">Fixed</span>
                                <span class="tg-product-desc">Laporan Fixed saja</span>
                            </button>
                            <button type="button" class="tg-product-option" data-product="MOBILE" aria-pressed="false" onclick="selectTelegramProduct('MOBILE')">
                                <span class="tg-product-title">Mobile</span>
                                <span class="tg-product-desc">Laporan Mobile saja</span>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted" for="tgReportUnitSelect">Cakupan Unit</label>
                        <select id="tgReportUnitSelect" class="form-select rounded-3" onchange="onTelegramUnitChange()">
                            <option value="ALL">Semua Unit (All Unit)</option>
                            <option value="CC SEMARANG">CC SEMARANG</option>
                            <option value="CC BANDUNG">CC BANDUNG</option>
                            <option value="ECARE SEMARANG">ECARE SEMARANG</option>
                            <option value="ECARE BANDUNG">ECARE BANDUNG</option>
                        </select>
                    </div>
                    <div class="form-text small text-muted mb-0">
                        <i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>
                        Mengambil data terbaru dan mengirim langsung ke grup <strong>REPORT DASHBOARD MATA</strong> (<code>@agentmata_bot</code>).
                    </div>
                    <div id="tgPreviewContainer" class="tg-preview-box d-none mt-3">
                        <div class="tg-preview-head">
                            <span class="small fw-bold text-muted"><i class="fa-regular fa-file-lines me-1" aria-hidden="true"></i>Preview Format Telegram</span>
                            <button type="button" class="tg-preview-copy-btn d-none" id="btnCopyAllTelegramPreviews" onclick="copyAllTelegramPreviews(this)">
                                <i class="fa-regular fa-copy me-1" aria-hidden="true"></i>Salin Semua
                            </button>
                        </div>
                        <div id="tgPreviewList" class="d-flex flex-column gap-2"></div>
                    </div>
                </div>
                <div class="modal-footer mata-modal-footer py-2.5 px-4 rounded-bottom-4 gap-2">
                    <button type="button" class="btn btn-light border px-3 fw-bold rounded-pill me-auto"
                        data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-outline-secondary px-3 fw-semibold rounded-pill"
                        id="btnPreviewTelegramReport" onclick="loadTelegramReportPreview()" style="display:none;">
                        <i class="fa-solid fa-eye me-1" aria-hidden="true"></i>Lihat Preview
                    </button>
                    <button type="button" class="btn fw-bold text-white px-4 rounded-pill shadow-sm"
                        style="background: var(--btn-primary-gradient);" id="btnConfirmSendTelegram" onclick="submitTelegramReportSend()">
                        <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Kirim ke Telegram
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="agentDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen modal-dialog-centered">
            <div class="modal-content mata-modal-content">
                <div class="modal-header mata-modal-header">
                    <h5 class="modal-title fw-semibold mb-0" id="modalAgentTitle">Detail temuan tiket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-0" style="background:var(--surface);">
                    <div id="modalColumnToggle" class="mata-modal-toggle-bar align-items-center flex-wrap">
                        <span class="small fw-medium" style="color:var(--muted);">Sembunyikan dari peran View:</span>
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="checkbox" id="toggleHideDetil" onchange="toggleModalColumn()">
                            <label class="form-check-label small fw-medium" for="toggleHideDetil">Detail temuan</label>
                        </div>
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="checkbox" id="toggleHideNotes" onchange="toggleModalColumn()">
                            <label class="form-check-label small fw-medium" for="toggleHideNotes">Catatan solver</label>
                        </div>
                        <span class="small fw-medium" id="columnToggleSaveStatus" style="min-width:90px;"></span>
                    </div>
                    <div class="mata-table-wrap">
                        <table class="mata-table mb-0" id="agentDetailTable" style="min-width: 1550px;">
                            <thead>
                                <tr>
                                    <th style="min-width:120px;" data-admin-col="Kolom D">Tanggal input</th>
                                    <th style="min-width:100px;" data-admin-col="Kolom F">ID agent</th>
                                    <th style="min-width:150px;" data-admin-col="Kolom G">Nama agent</th>
                                    <th style="min-width:140px;" data-admin-col="Kolom H">Team leader</th>
                                    <th style="min-width:140px;" data-admin-col="Kolom I">Supervisor</th>
                                    <th style="min-width:120px;" data-admin-col="Kolom J">Unit</th>
                                    <th style="min-width:110px;" data-admin-col="Kolom E">No tiket</th>
                                    <th style="min-width:210px;" data-admin-col="Kolom K">KIP</th>
                                    <th style="min-width:180px;" data-admin-col="Kolom L">Kategori</th>
                                    <th style="min-width:240px;" class="col-detil-m" data-admin-col="Kolom M">Detail temuan</th>
                                    <th style="min-width:240px;" class="col-notes-n" data-admin-col="Kolom N">Catatan solver</th>
                                    <th style="min-width:140px;" data-admin-col="Kolom O">Status akhir</th>
                                    <th style="min-width:120px;" data-admin-col="Kolom P">Sumber</th>
                                </tr>
                            </thead>
                            <tbody id="modalTableBody"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer mata-modal-footer d-flex justify-content-between align-items-center">
                    <span class="small tabular" style="color:var(--muted);" id="modalTotalCount"></span>
                    <button type="button" class="mata-btn mata-btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="breakdownDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content mata-modal-content">
                <div class="modal-header mata-modal-header">
                    <div>
                        <h5 class="modal-title fw-semibold mb-0" id="modalBreakdownTitle">Perbandingan bulanan agent</h5>
                        <div class="small" style="color:var(--muted);" id="modalBreakdownSubtitle">Perbandingan jumlah temuan pada tanggal yang sama</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body mata-modal-body" style="max-height:80vh; overflow-y:auto;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-3" style="border-bottom:1px solid var(--line);">
                        <div>
                            <div class="dash-inline-key">
                                <span class="dash-key-item"><span class="dash-key-swatch is-compare"></span> <span id="bdModalKeyBefore">Bulan sebelumnya</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-bad"></span> <span id="bdModalKeyAfter">Bulan ini</span></span>
                                <span class="dash-key-item"><span class="dash-key-swatch is-avg"></span> Rata-rata</span>
                            </div>
                            <div class="small mt-1" style="color:var(--muted);" id="modalBreakdownFilterInfo"></div>
                        </div>
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            <select id="bdVsBulanBefore" class="form-select form-select-sm" style="width:auto;" onchange="renderBreakdownVsChart(currentBreakdownAgentName)" aria-label="Bulan pertama modal"></select>
                            <span class="text-muted small">vs</span>
                            <select id="bdVsBulanAfter" class="form-select form-select-sm" style="width:auto;" onchange="renderBreakdownVsChart(currentBreakdownAgentName)" aria-label="Bulan kedua modal"></select>
                        </div>
                    </div>
                    <div class="dash-chart-box" style="height:340px;">
                        <canvas id="chartBreakdownVs"></canvas>
                    </div>
                </div>
                <div class="modal-footer mata-modal-footer d-flex justify-content-between align-items-center">
                    <span class="small tabular" style="color:var(--muted);" id="modalBreakdownTotalCount"></span>
                    <button type="button" class="mata-btn mata-btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>


    
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/app-core-bundle.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/theme-ui.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/dashboard-cards.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/dashboard-charts.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/agent-table.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/kip-format.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/FilterPanel.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/HeroKip.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/RingkasanAkarMasalah.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/TindakanKorektif.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/DaftarBarKip.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/SebaranKategori.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/kip/TabelKipKategori.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/compare-utils.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/FilterPerbandingan.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/EmptyState.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/HeroSelisih.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/InsightCard.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/TindakanKorektif.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/PengaruhSanggahan.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/GrafikHarianBandingkan.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/compare/TabelKategori.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/guide-data.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/ChipTombol.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/KotakTips.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/BarisLangkah.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/Accordion.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/DaftarTopik.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/HeroPanduan.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}" src="/js/components/guide/KartuTopik.js"></script>
    <script nonce="{{ $cspNonce ?? '' }}">
        // Helper sensor masking 5 digit terakhir pada Kolom N (Notes by Solver / Catatan Solver)
        // Kategori: nomor 10-12 digit (misal: 0812345678 -> 08123*****, 02122412345 -> 021224*****, 
        // 143423112345 -> 1434231*****, 081326812345 -> 0813268*****) & dengan prefiks KM (KM34241112345 -> KM342411*****)
        function maskNotesKolomN(text) {
            if (!text) return text === 0 ? '0' : (text || '');
            const str = String(text);
            // 1. KM diikuti 10, 11, atau 12 digit (KM + 5-7 digit depan + 5 digit bintang)
            let res = str.replace(/\b(KM[\s:-]?)(\d{5,7})(\d{5})\b/gi, function(match, p1, p2) {
                return p1 + p2 + '*****';
            });
            // 2. Angka murni 10, 11, atau 12 digit (5-7 digit depan + 5 digit bintang)
            res = res.replace(/\b(\d{5,7})(\d{5})\b/g, function(match, p1) {
                return p1 + '*****';
            });
            return res;
        }

        let allRecords = [];
        let currentDomain = 'fixed'; // 'fixed' | 'mobile'
        let activeAppPage = 'dashboard';
        let allDatasets = {
            fixed: { records: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } },
            mobile: { records: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } }
        };
        let activeCharts = {};
        let currentFilteredRecords = [];
        let agentModalBootstrap;
        let breakdownModalBootstrap;
        let currentBreakdownFiltered = [];
        let userFormBootstrap;
        let userFormMode = 'add'; // 'add' | 'edit'
        let userFormEditingUsername = '';
        let currentBreakdownAgentName = '';
        let hasSearched = false;
        let bulanTerurutGlobal = [];

        const urutanBulanIndo = {
            "JANUARI": 1, "FEBRUARI": 2, "MARET": 3, "APRIL": 4, "MEI": 5, "JUNI": 6,
            "JULI": 7, "AGUSTUS": 8, "SEPTEMBER": 9, "OKTOBER": 10, "NOVEMBER": 11, "DESEMBER": 12
        };
        const singkatanBulanIndo = {
            "JANUARI": "Jan", "FEBRUARI": "Feb", "MARET": "Mar", "APRIL": "Apr", "MEI": "Mei", "JUNI": "Jun",
            "JULI": "Jul", "AGUSTUS": "Agu", "SEPTEMBER": "Sep", "OKTOBER": "Okt", "NOVEMBER": "Nov", "DESEMBER": "Des"
        };

        function normalizeBulanIndo(raw) {
            const s = String(raw || '').trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (!s) return '';
            if (urutanBulanIndo[s]) return s;
            if (s.startsWith('JAN') || s === '1' || s === '01') return 'JANUARI';
            if (s.startsWith('FEB') || s.startsWith('PEB') || s === '2' || s === '02') return 'FEBRUARI';
            if (s.startsWith('MAR') || s === '3' || s === '03') return 'MARET';
            if (s.startsWith('APR') || s === '4' || s === '04') return 'APRIL';
            if (s === 'MEI' || s === 'MAY' || s === '5' || s === '05') return 'MEI';
            if (s.startsWith('JUN') || s === '6' || s === '06') return 'JUNI';
            if (s.startsWith('JUL') || s === '7' || s === '07') return 'JULI';
            if (s.startsWith('AGU') || s.startsWith('AUG') || s === '8' || s === '08') return 'AGUSTUS';
            if (s.startsWith('SEP') || s === '9' || s === '09') return 'SEPTEMBER';
            if (s.startsWith('OKT') || s.startsWith('OCT') || s === '10') return 'OKTOBER';
            if (s.startsWith('NOV') || s === '11') return 'NOVEMBER';
            if (s.startsWith('DES') || s.startsWith('DEC') || s === '12') return 'DESEMBER';
            return String(raw || '').trim().toUpperCase();
        }

        // Helper mengecek apakah tiket berstatus "SANGGAHAN DITERIMA" pada Kolom O (Final Status / row[14])
        function isSanggahanDiterima(row) {
            if (!row || row.length <= 14 || row[14] === undefined || row[14] === null) return false;
            const st = String(row[14]).trim().toUpperCase();
            return st === 'SANGGAHAN DITERIMA' || st.includes('SANGGAHAN DITERIMA') || st === 'SANGGAHAN DISETUJUI';
        }
        function sortBulanIndo(arr) {
            const deduped = [];
            const seen = new Set();
            (arr || []).forEach(item => {
                const norm = normalizeBulanIndo(item);
                if (norm && !seen.has(norm)) {
                    seen.add(norm);
                    deduped.push(norm);
                }
            });
            return deduped.sort((a, b) => {
                return (urutanBulanIndo[a] || 99) - (urutanBulanIndo[b] || 99);
            });
        }

        // Registrasi plugin chartjs-plugin-datalabels & standardisasi tampilan grafik modern
        if (typeof ChartDataLabels !== 'undefined') {
            Chart.register(ChartDataLabels);
            Chart.defaults.set('plugins.datalabels', { display: false });
        }
        Chart.defaults.font.family = 'Poppins';
        Chart.defaults.color = '#64748B';
        if (Chart.defaults.plugins && Chart.defaults.plugins.tooltip) {
            Chart.defaults.plugins.tooltip.backgroundColor = '#0F172A';
            Chart.defaults.plugins.tooltip.titleColor = '#F8FAFC';
            Chart.defaults.plugins.tooltip.bodyColor = '#F1F5F9';
            Chart.defaults.plugins.tooltip.titleFont = { family: 'Poppins', size: 12, weight: '600' };
            Chart.defaults.plugins.tooltip.bodyFont = { family: 'Poppins', size: 11, weight: '400' };
            Chart.defaults.plugins.tooltip.padding = { top: 8, right: 12, bottom: 8, left: 12 };
            Chart.defaults.plugins.tooltip.cornerRadius = 8;
            Chart.defaults.plugins.tooltip.boxPadding = 4;
            Chart.defaults.plugins.tooltip.usePointStyle = true;
        }
        if (Chart.defaults.plugins && Chart.defaults.plugins.legend && Chart.defaults.plugins.legend.labels) {
            Chart.defaults.plugins.legend.labels.usePointStyle = true;
            Chart.defaults.plugins.legend.labels.pointStyle = 'circle';
            Chart.defaults.plugins.legend.labels.boxWidth = 8;
            Chart.defaults.plugins.legend.labels.boxHeight = 8;
            Chart.defaults.plugins.legend.labels.padding = 16;
            Chart.defaults.plugins.legend.labels.color = '#475569';
            Chart.defaults.plugins.legend.labels.font = { family: 'Poppins', size: 11, weight: '600' };
        }

        const barDataLabelOptions = {
            display: (ctx) => {
                const val = ctx.dataset && ctx.dataset.data ? ctx.dataset.data[ctx.dataIndex] : null;
                return val !== 0 && val !== null && val !== undefined && val !== '';
            },
            anchor: 'end',
            align: 'top',
            offset: 2,
            color: '#64748B',
            font: { family: 'Poppins', weight: '600', size: 9.5 },
            formatter: (value) => (value === 0 ? '' : value)
        };

        // Berpindah antara halaman "Dashboard", "Breakdown Agent", "Bandingkan Periode", "Kelola Akun"
        function showPage(page) {
            activeAppPage = page;
            document.getElementById('page-dashboard').style.display = (page === 'dashboard') ? 'block' : 'none';
            document.getElementById('page-breakdown-agent').style.display = (page === 'breakdown') ? 'block' : 'none';
            const pageBreakdownKipEl = document.getElementById('page-breakdown-kip');
            if (pageBreakdownKipEl) pageBreakdownKipEl.style.display = (page === 'breakdownKip') ? 'block' : 'none';
            document.getElementById('page-compare-range').style.display = (page === 'compare') ? 'block' : 'none';
            document.getElementById('page-user-management').style.display = (page === 'usermgmt') ? 'block' : 'none';
            document.getElementById('page-activity-log').style.display = (page === 'activitylog') ? 'block' : 'none';

            const pageUserGuideEl = document.getElementById('page-user-guide');
            if (pageUserGuideEl) pageUserGuideEl.style.display = (page === 'userguide') ? 'block' : 'none';
            if (page === 'userguide' && typeof initUserGuidePage === 'function') {
                initUserGuidePage();
            }

            // Update indikator halaman aktif di top header bar (desktop)
            const pageMeta = {
                dashboard: { icon: 'fa-chart-pie', label: 'Dashboard' },
                breakdown: { icon: 'fa-users-viewfinder', label: 'Team Insights' },
                breakdownKip: { icon: 'fa-list-check', label: 'KIP Insights' },
                compare: { icon: 'fa-calendar-week', label: 'Period Comparison' },
                usermgmt: { icon: 'fa-users-gear', label: 'Kelola Akun' },
                activitylog: { icon: 'fa-clock-rotate-left', label: 'Log Aktivitas' },
                userguide: { icon: 'fa-book-open', label: 'User Guide' }
            };
            const indicatorEl = document.getElementById('topHeaderPageIndicator');
            if (indicatorEl && pageMeta[page]) {
                const isDomainPage = ['dashboard', 'breakdown', 'breakdownKip', 'compare'].includes(page);
                const domainTag = isDomainPage 
                    ? `<span class="badge-domain-chip ${currentDomain} me-1.5"><i class="fa-solid ${currentDomain === 'fixed' ? 'fa-wifi' : 'fa-mobile-screen-button'} me-1"></i>${currentDomain === 'fixed' ? 'Fixed' : 'Mobile'}</span>` 
                    : '';
                indicatorEl.innerHTML = `${domainTag}<i class="fa-solid ${pageMeta[page].icon} me-1"></i> ${pageMeta[page].label}`;
            }

            document.getElementById('navDashboard').classList.toggle('active', page === 'dashboard');
            document.getElementById('navBreakdown').classList.toggle('active', page === 'breakdown');
            const navBreakdownKip = document.getElementById('navBreakdownKip');
            if (navBreakdownKip) navBreakdownKip.classList.toggle('active', page === 'breakdownKip');
            document.getElementById('navCompareRange').classList.toggle('active', page === 'compare');
            const navUserMgmt = document.getElementById('navUserMgmt');
            if (navUserMgmt) navUserMgmt.classList.toggle('active', page === 'usermgmt');
            const navActivityLog = document.getElementById('navActivityLog');
            if (navActivityLog) navActivityLog.classList.toggle('active', page === 'activitylog');
            const navUserGuide = document.getElementById('navUserGuide');
            if (navUserGuide) navUserGuide.classList.toggle('active', page === 'userguide');

            if (page === 'breakdown') {
                populateBreakdownFilterDropdowns();
                const emptyState = document.getElementById('breakdownEmptyState');
                const resultContainer = document.getElementById('breakdownResultContainer');
                if (typeof setTeamInsightsSkeleton === 'function') setTeamInsightsSkeleton(false);
                if (hasSearchedBreakdown && allRecords && allRecords.length > 0) {
                    if (emptyState) emptyState.style.display = 'none';
                    if (resultContainer) resultContainer.style.display = 'block';
                } else {
                    if (emptyState) emptyState.style.display = 'block';
                    if (resultContainer) resultContainer.style.display = 'none';
                }
            }
            if (page === 'breakdownKip') {
                if (!isBreakdownKipInitialized) {
                    populateBreakdownKipFilters();
                    isBreakdownKipInitialized = true;
                }
                const emptyState = document.getElementById('kipEmptyState');
                const resultContainer = document.getElementById('kipResultContainer');
                if (typeof setKipInsightsSkeleton === 'function') setKipInsightsSkeleton(false);
                if (hasSearchedKip && allRecords && allRecords.length > 0) {
                    if (emptyState) emptyState.style.display = 'none';
                    if (resultContainer) resultContainer.style.display = 'block';
                } else {
                    if (emptyState) emptyState.style.display = 'block';
                    if (resultContainer) resultContainer.style.display = 'none';
                }
            }
            if (page === 'compare') {
                if (typeof refreshCompareFilterUi === 'function') {
                    refreshCompareFilterUi();
                }
            }
            if (page === 'usermgmt') { loadUserManagementTable(); loadPendingRequests(); }
            if (page === 'activitylog') { loadActivityLogs(); }

            // Catat aktivitas perpindahan halaman (khusus halaman yang punya menu di sidebar)
            const pageLabels = {
                dashboard: 'Membuka halaman Dashboard',
                breakdown: 'Membuka halaman Team Insights',
                breakdownKip: 'Membuka halaman KIP Insights',
                compare: 'Membuka halaman Period Comparison',
                usermgmt: 'Membuka halaman Kelola Akun',
                activitylog: 'Membuka halaman Log Aktivitas',
                userguide: 'Membuka User Guide'
            };
            if (pageLabels[page] && currentUsername && String(currentUsername).trim().toLowerCase() !== 'superadmin') {
                google.script.run.logActivity(currentUsername, currentUserRole, pageLabels[page]);
            }

            if (window.innerWidth < 992) {
                document.querySelector('.sidebar').classList.remove('show');
                document.getElementById('sidebarOverlay').classList.remove('show');
            }
        }

        function canCurrentUserSendTelegram() {
            return currentUserRole === 'superadmin' || Boolean(currentUserCanSendTelegram);
        }

        // Menampilkan/menyembunyikan menu "Kelola Akun", "Log Aktivitas" & "Kirim Telegram" sesuai hak akses akun yang login
        function applyUserRoleUI() {
            const navUserMgmt = document.getElementById('navUserMgmt');
            if (navUserMgmt) {
                navUserMgmt.style.display = (currentUserRole === 'superadmin') ? '' : 'none';
            }
            const isAdmin = (currentUserRole === 'superadmin');
            const canSendTg = canCurrentUserSendTelegram();
            const sidebarAdminGroup = document.getElementById('sidebarAdminGroup');
            if (sidebarAdminGroup) {
                sidebarAdminGroup.style.display = isAdmin ? '' : 'none';
            }
            const navActivityLog = document.getElementById('navActivityLog');
            if (navActivityLog) {
                navActivityLog.style.display = isAdmin ? '' : 'none';
            }
            const btnTopSendTelegram = document.getElementById('btnTopSendTelegram');
            if (btnTopSendTelegram) {
                btnTopSendTelegram.style.display = canSendTg ? 'inline-flex' : 'none';
            }
            const navSendTelegram = document.getElementById('navSendTelegram');
            if (navSendTelegram) {
                navSendTelegram.style.display = canSendTg ? '' : 'none';
            }

            const userBadge = document.getElementById('topHeaderUserBadge');
            if (userBadge) {
                userBadge.style.display = currentUsername ? 'flex' : 'none';
                const nameEl = document.getElementById('topHeaderUserName');
                if (nameEl) nameEl.innerText = currentUsername || '-';
                const roleEl = document.getElementById('topHeaderUserRole');
                if (roleEl) roleEl.innerText = (currentUserRole === 'superadmin') ? 'Superadmin' : 'View';
            }
            const isAdminRole = (currentUserRole === 'superadmin');
            document.querySelectorAll('[data-admin-col]').forEach(el => {
                if (isAdminRole) {
                    el.setAttribute('title', 'Referensi sheet: ' + el.getAttribute('data-admin-col'));
                } else {
                    el.removeAttribute('title');
                }
            });
            if (isAdminRole) {
                loadPendingRequests();
            }
            restoreSidebarPreference();
            if (typeof startIdleTimer === 'function') {
                startIdleTimer();
            }
        }

        let selectedTelegramProduct = 'BOTH';
        let isSendingTelegramReport = false;
        let isLoadingTelegramPreview = false;
        let latestTelegramPreviews = [];
        let tgPreviewReqSeq = 0;

        function setTelegramSendAlert(type, htmlContent) {
            const box = document.getElementById('tgSendStatusAlert');
            if (!box) return;
            box.classList.remove('d-none', 'is-info', 'is-success', 'is-error');
            if (!type) {
                box.classList.add('d-none');
                box.innerHTML = '';
                return;
            }
            box.classList.add('is-' + type);
            box.innerHTML = htmlContent;
        }

        function clearTelegramPreviewPanel() {
            latestTelegramPreviews = [];
            const box = document.getElementById('tgPreviewContainer');
            const list = document.getElementById('tgPreviewList');
            const copyAllBtn = document.getElementById('btnCopyAllTelegramPreviews');
            if (box) box.classList.add('d-none');
            if (list) list.innerHTML = '';
            if (copyAllBtn) copyAllBtn.classList.add('d-none');
        }

        function isTelegramPreviewVisible() {
            const box = document.getElementById('tgPreviewContainer');
            return Boolean(box && !box.classList.contains('d-none'));
        }

        function onTelegramUnitChange() {
            if (isTelegramPreviewVisible() && canCurrentUserSendTelegram()) {
                loadTelegramReportPreview(false);
            } else {
                clearTelegramPreviewPanel();
            }
        }

        function selectTelegramProduct(product) {
            const norm = String(product || 'BOTH').toUpperCase();
            selectedTelegramProduct = (norm === 'FIXED' || norm === 'MOBILE') ? norm : 'BOTH';
            document.querySelectorAll('#telegramSendModal .tg-product-option').forEach(btn => {
                const isAct = (btn.getAttribute('data-product') || '').toUpperCase() === selectedTelegramProduct;
                btn.classList.toggle('is-active', isAct);
                btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
            });
            if (isTelegramPreviewVisible() && canCurrentUserSendTelegram()) {
                loadTelegramReportPreview(false);
            } else {
                clearTelegramPreviewPanel();
            }
        }

        function openTelegramReportModal() {
            if (!canCurrentUserSendTelegram()) return;
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                if (overlay) overlay.classList.remove('show');
            }
            setTelegramSendAlert(null, '');
            clearTelegramPreviewPanel();
            selectTelegramProduct('BOTH');
            const unitSel = document.getElementById('tgReportUnitSelect');
            if (unitSel) unitSel.value = 'ALL';
            const btn = document.getElementById('btnConfirmSendTelegram');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Kirim ke Telegram';
            }
            const previewBtn = document.getElementById('btnPreviewTelegramReport');
            if (previewBtn) {
                previewBtn.style.display = canCurrentUserSendTelegram() ? 'inline-flex' : 'none';
                previewBtn.disabled = false;
                previewBtn.innerHTML = '<i class="fa-solid fa-eye me-1" aria-hidden="true"></i>Lihat Preview';
            }
            const modalEl = document.getElementById('telegramSendModal');
            if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        }

        function copyTextToClipboardSafe(text) {
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                return navigator.clipboard.writeText(text).catch(() => fallbackCopyText(text));
            }
            return fallbackCopyText(text);
        }

        function fallbackCopyText(text) {
            return new Promise((resolve, reject) => {
                try {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.left = '-9999px';
                    document.body.appendChild(ta);
                    ta.select();
                    const ok = document.execCommand('copy');
                    document.body.removeChild(ta);
                    if (ok) resolve();
                    else reject(new Error('copy command failed'));
                } catch (e) {
                    reject(e);
                }
            });
        }

        function flashCopyBtn(btnEl, defaultHtml) {
            if (!btnEl) return;
            btnEl.innerHTML = '<i class="fa-solid fa-check me-1" aria-hidden="true"></i>Tersalin!';
            btnEl.classList.add('is-copied');
            setTimeout(() => {
                btnEl.innerHTML = defaultHtml;
                btnEl.classList.remove('is-copied');
            }, 2000);
        }

        function copyTelegramPreviewItem(idx, btnEl) {
            const item = latestTelegramPreviews[idx];
            if (!item || !item.plain_text) return;
            copyTextToClipboardSafe(item.plain_text).then(() => {
                flashCopyBtn(btnEl, '<i class="fa-regular fa-copy me-1" aria-hidden="true"></i>Salin');
            }).catch(() => {
                alert('Gagal menyalin otomatis. Silakan blok teks pada kotak preview lalu tekan Ctrl+C.');
            });
        }

        function copyAllTelegramPreviews(btnEl) {
            if (!latestTelegramPreviews.length) return;
            const joined = latestTelegramPreviews.map(item => item.plain_text || '').filter(Boolean).join('\n\n\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\u2501\n\n');
            copyTextToClipboardSafe(joined).then(() => {
                flashCopyBtn(btnEl, '<i class="fa-regular fa-copy me-1" aria-hidden="true"></i>Salin Semua');
            }).catch(() => {
                alert('Gagal menyalin otomatis. Silakan blok teks pada kotak preview lalu tekan Ctrl+C.');
            });
        }

        function loadTelegramReportPreview(forceRefreshArg) {
            if (!canCurrentUserSendTelegram() || isSendingTelegramReport) return;
            const forceRefresh = forceRefreshArg !== false;
            const reqId = ++tgPreviewReqSeq;
            const unitSel = document.getElementById('tgReportUnitSelect');
            const unit = unitSel ? unitSel.value : 'ALL';
            const product = selectedTelegramProduct || 'BOTH';
            const previewBtn = document.getElementById('btnPreviewTelegramReport');

            isLoadingTelegramPreview = true;
            if (previewBtn) {
                previewBtn.disabled = true;
                previewBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memuat...';
            }
            setTelegramSendAlert('info', '<i class="fa-solid fa-spinner fa-spin me-2" aria-hidden="true"></i>Memuat preview laporan terbaru (tidak dikirim ke Telegram)...');

            const resetPreviewBtn = () => {
                if (reqId !== tgPreviewReqSeq) return;
                isLoadingTelegramPreview = false;
                if (previewBtn) {
                    previewBtn.disabled = false;
                    previewBtn.innerHTML = '<i class="fa-solid fa-eye me-1" aria-hidden="true"></i>Lihat Preview';
                }
            };

            const escapeTgText = (str) => String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

            google.script.run
                .withSuccessHandler(function (res) {
                    if (reqId !== tgPreviewReqSeq) return;
                    resetPreviewBtn();
                    if (res && res.success && Array.isArray(res.previews) && res.previews.length > 0) {
                        latestTelegramPreviews = res.previews;
                        const box = document.getElementById('tgPreviewContainer');
                        const list = document.getElementById('tgPreviewList');
                        const copyAllBtn = document.getElementById('btnCopyAllTelegramPreviews');
                        if (list) {
                            list.innerHTML = res.previews.map((item, idx) => {
                                const pLabel = item.product === 'MOBILE' ? 'MOBILE' : 'FIXED';
                                const uLabel = item.unit === 'ALL' ? 'ALL UNIT' : item.unit;
                                return `
                                  <div class="tg-preview-card">
                                    <div class="tg-preview-card-head">
                                      <span class="tg-preview-badge">${escapeTgText(pLabel)} &bull; ${escapeTgText(uLabel)}</span>
                                      <button type="button" class="tg-preview-copy-btn" onclick="copyTelegramPreviewItem(${idx}, this)">
                                        <i class="fa-regular fa-copy me-1" aria-hidden="true"></i>Salin
                                      </button>
                                    </div>
                                    <pre class="tg-preview-pre">${escapeTgText(item.plain_text || '')}</pre>
                                  </div>`;
                            }).join('');
                        }
                        if (copyAllBtn) copyAllBtn.classList.toggle('d-none', res.previews.length <= 1);
                        if (box) box.classList.remove('d-none');
                        setTelegramSendAlert('success', '<i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i>Preview siap dilihat dan disalin (<strong>belum dikirim</strong> ke Telegram).');
                    } else {
                        clearTelegramPreviewPanel();
                        const errMsg = (res && res.error) ? escapeTgText(res.error) : 'Gagal memuat preview laporan Telegram.';
                        setTelegramSendAlert('error', `<i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>${errMsg}`);
                    }
                })
                .withFailureHandler(function (err) {
                    if (reqId !== tgPreviewReqSeq) return;
                    resetPreviewBtn();
                    clearTelegramPreviewPanel();
                    const errMsg = (err && err.message) ? escapeTgText(err.message) : 'Koneksi ke server gagal.';
                    setTelegramSendAlert('error', `<i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>${errMsg}`);
                })
                .previewTelegramReport(unit, product, forceRefresh);
        }

        function submitTelegramReportSend() {
            if (!canCurrentUserSendTelegram() || isSendingTelegramReport) return;
            const unitSel = document.getElementById('tgReportUnitSelect');
            const unit = unitSel ? unitSel.value : 'ALL';
            const product = selectedTelegramProduct || 'BOTH';
            const btn = document.getElementById('btnConfirmSendTelegram');

            isSendingTelegramReport = true;
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengirim...';
            }
            setTelegramSendAlert('info', '<i class="fa-solid fa-spinner fa-spin me-2" aria-hidden="true"></i>Mengambil data terbaru &amp; mengirim laporan ke Telegram...');

            const resetBtn = () => {
                isSendingTelegramReport = false;
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Kirim ke Telegram';
                }
            };

            const escapeTgText = (str) => String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

            google.script.run
                .withSuccessHandler(function (res) {
                    resetBtn();
                    if (res && res.success) {
                        const sentList = Array.isArray(res.sent) ? res.sent : [];
                        if (sentList.length > 0) {
                            const itemsHtml = sentList.map(item => {
                                const pLabel = item.product === 'MOBILE' ? 'MOBILE' : 'FIXED';
                                const uLabel = item.unit === 'ALL' ? 'ALL UNIT' : item.unit;
                                const idPart = item.message_id ? ` <span class="opacity-75">(ID: ${escapeTgText(item.message_id)})</span>` : '';
                                return `<div><strong>[${escapeTgText(pLabel)}]</strong> ${escapeTgText(uLabel)}${idPart}</div>`;
                            }).join('');
                            setTelegramSendAlert('success', `<div class="fw-semibold mb-1"><i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i>Laporan berhasil dikirim ke Telegram!</div>${itemsHtml}`);
                        } else {
                            setTelegramSendAlert('success', '<i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i>Laporan berhasil dikirim ke Telegram!');
                        }
                    } else {
                        const errMsg = (res && res.error) ? escapeTgText(res.error) : 'Gagal mengirim laporan ke Telegram.';
                        setTelegramSendAlert('error', `<i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>${errMsg}`);
                    }
                })
                .withFailureHandler(function (err) {
                    resetBtn();
                    const errMsg = (err && err.message) ? escapeTgText(err.message) : 'Koneksi ke server gagal.';
                    setTelegramSendAlert('error', `<i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>${errMsg}`);
                })
                .sendTelegramReport(unit, product, true);
        }


        // Menyimpan tanggal & jam persis saat login dilakukan untuk dicetak di watermark
        let userLoginSessionStamp = '';

        function getFormattedLoginTimestamp() {
            if (userLoginSessionStamp) return userLoginSessionStamp;
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const d = pad(now.getDate());
            const m = pad(now.getMonth() + 1);
            const y = now.getFullYear();
            const hh = pad(now.getHours());
            const mm = pad(now.getMinutes());
            const ss = pad(now.getSeconds());
            userLoginSessionStamp = `${d}/${m}/${y} ${hh}:${mm}:${ss} WIB`;
            return userLoginSessionStamp;
        }


        function drawWatermarkTile(ctx, tileSize, opacity, fontSize) {
            ctx.save();
            ctx.clearRect(0, 0, tileSize, tileSize);
            ctx.translate(tileSize / 2, tileSize / 2);
            ctx.rotate(-Math.PI / 6); // -30 derajat
            ctx.font = `600 ${fontSize}px 'Poppins', sans-serif`;
            ctx.fillStyle = `rgba(28, 37, 65, ${opacity})`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            const stamp = getFormattedLoginTimestamp();
            const userText = currentUsername || 'user';
            ctx.fillText(`${userText}  \u2022  ${stamp}`, 0, 0);
            ctx.restore();
        }

        function applyWatermark(username) {
            const overlay = document.getElementById('watermarkOverlay');
            if (!overlay || !username) return;
            if (!userLoginSessionStamp) {
                getFormattedLoginTimestamp();
            }

            const tile = 380;
            const canvas = document.createElement('canvas');
            canvas.width = tile;
            canvas.height = tile;
            drawWatermarkTile(canvas.getContext('2d'), tile, 0.08, 15);

            overlay.style.backgroundImage = `url(${canvas.toDataURL('image/png')})`;
            overlay.style.display = 'block';
        }

        // Menerakan watermark langsung ke canvas hasil download (PNG tabel/grafik).
        function stampWatermarkOnCanvas(targetCtx, width, height) {
            if (!currentUsername) return;
            const tile = 380;
            const tileCanvas = document.createElement('canvas');
            tileCanvas.width = tile;
            tileCanvas.height = tile;
            drawWatermarkTile(tileCanvas.getContext('2d'), tile, 0.13, 15);

            const pattern = targetCtx.createPattern(tileCanvas, 'repeat');
            targetCtx.save();
            targetCtx.fillStyle = pattern;
            targetCtx.fillRect(0, 0, width, height);
            targetCtx.restore();
        }

        function hideWatermark() {
            userLoginSessionStamp = '';
            const overlay = document.getElementById('watermarkOverlay');
            if (overlay) {
                overlay.style.display = 'none';
                overlay.style.backgroundImage = 'none';
            }
        }

        // Jam & tanggal realtime di top header bar (desktop)
        const HARI_INDO_DASHBOARD = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
        const BULAN_INDO_DASHBOARD = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        function updateTopHeaderClock() {
            const el = document.getElementById('topHeaderDateTime');
            if (!el) return;
            const now = new Date();
            const dateStr = `${HARI_INDO_DASHBOARD[now.getDay()]}, ${now.getDate()} ${BULAN_INDO_DASHBOARD[now.getMonth()]} ${now.getFullYear()}`;
            const timeStr = [now.getHours(), now.getMinutes(), now.getSeconds()].map(n => String(n).padStart(2, '0')).join(':');
            el.textContent = `${dateStr}, ${timeStr} WIB`;
        }
        updateTopHeaderClock();
        setInterval(updateTopHeaderClock, 1000);

        // Animasi "hitung naik" pada angka KPI, dari 0 ke nilai akhir -- memberi kesan hidup
        // setiap kali data difilter ulang. Durasi disesuaikan otomatis (angka besar => lebih cepat per step).
        function animateCountUp(el, targetValue) {
            const target = parseInt(targetValue, 10) || 0;
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReduced) {
                el.innerText = target.toLocaleString('id-ID');
                return;
            }
            const duration = 260;
            const startTime = performance.now();
            function step(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.innerText = Math.round(target * eased).toLocaleString('id-ID');
                if (progress < 1) requestAnimationFrame(step);
                else el.innerText = target.toLocaleString('id-ID');
            }
            requestAnimationFrame(step);
        }

        // Menampilkan loading persentase setiap kali tombol Cari diklik, lalu menampilkan detail section
        function handleCariClick() {
            const loader = document.getElementById('loader');
            if (loader) loader.style.display = 'flex';
            runFakeLoader(function () {
                if (loader) loader.style.display = 'none';
                const detailSec = document.getElementById('dashboardDetailSection');
                if (detailSec) detailSec.style.display = 'block';
                filterAndRender();
                setTimeout(function () {
                    if (typeof activeCharts === 'object' && activeCharts) {
                        Object.values(activeCharts).forEach(function (c) {
                            if (c && typeof c.resize === 'function') c.resize();
                        });
                    }
                }, 100);
            });
        }
        let hasSearchedBreakdown = false;

        function handleCariBreakdown() {
            const btn = document.getElementById('btnCariBreakdown');
            const originalHtml = btn ? btn.innerHTML : '<span>Terapkan filter</span>';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span>Memuat...</span>';
            }
            if (typeof setTeamInsightsSkeleton === 'function') setTeamInsightsSkeleton(true);
            setTimeout(function () {
                try {
                    hasSearchedBreakdown = true;
                    filterBreakdownAgent();
                    const emptyState = document.getElementById('breakdownEmptyState');
                    const resultContainer = document.getElementById('breakdownResultContainer');
                    if (emptyState) emptyState.style.display = 'none';
                    if (resultContainer) resultContainer.style.display = 'block';
                } catch (err) {
                    console.error('Error executing filterBreakdownAgent:', err);
                } finally {
                    if (typeof setTeamInsightsSkeleton === 'function') setTeamInsightsSkeleton(false);
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                    }
                }
            }, 25);
        }

        // Catatan: fungsi handleLogin() dan runFakeLoader() sekarang ada di Login.html
        // dan memanggil loadDataFromBackend() di bawah ini setelah login server-side berhasil.

        // Buka/tutup sidebar khusus tampilan mobile (di bawah 992px)
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        // Perkecil / Perbesar sidebar desktop (collapse / expand mode)
        function toggleSidebarMinimize() {
            const wrap = document.getElementById('dashboard-wrapper');
            if (!wrap) return;
            wrap.classList.toggle('sidebar-minimized');
            const isMin = wrap.classList.contains('sidebar-minimized');
            try {
                localStorage.setItem('mata_sidebar_minimized', isMin ? 'true' : 'false');
            } catch (e) { }

            // Memicu Chart.js resize setelah transisi CSS sidebar selesai (300ms)
            setTimeout(function () {
                try {
                    if (typeof activeCharts === 'object' && activeCharts) {
                        Object.values(activeCharts).forEach(function (c) {
                            if (c && typeof c.resize === 'function') c.resize();
                        });
                    }
                } catch (err) { }
            }, 300);
        }

        function restoreSidebarPreference() {
            try {
                if (localStorage.getItem('mata_sidebar_minimized') === 'true') {
                    const wrap = document.getElementById('dashboard-wrapper');
                    if (wrap) wrap.classList.add('sidebar-minimized');
                }
            } catch (e) { }
        }

        // ===================== SISTEM AUTO-LOGOUT SAAT IDLE 15 MENIT ===================== //
        const IDLE_TIMEOUT_MS = 15 * 60 * 1000; // 15 menit = 900.000 ms
        let idleTimer = null;
        let idleIntervalChecker = null;
        let lastUserActivityTime = Date.now();
        let isIdleListenerAttached = false;

        function resetIdleTimer() {
            if (!currentUsername) return;
            lastUserActivityTime = Date.now();
            if (idleTimer) clearTimeout(idleTimer);
            idleTimer = setTimeout(triggerIdleLogout, IDLE_TIMEOUT_MS);
        }

        function triggerIdleLogout() {
            if (!currentUsername) return;
            console.warn('[Security] Tidak ada aktivitas selama 15 menit. Auto-logout dipicu.');
            handleLogout('idle');
        }

        function startIdleTimer() {
            stopIdleTimer();
            lastUserActivityTime = Date.now();
            idleTimer = setTimeout(triggerIdleLogout, IDLE_TIMEOUT_MS);

            // Interval cadangan untuk mendeteksi sleep mode atau tab background browser
            idleIntervalChecker = setInterval(function () {
                if (currentUsername && (Date.now() - lastUserActivityTime >= IDLE_TIMEOUT_MS)) {
                    triggerIdleLogout();
                }
            }, 15000); // periksa setiap 15 detik

            if (!isIdleListenerAttached) {
                const events = ['mousemove', 'mousedown', 'keydown', 'touchstart', 'scroll', 'click'];
                let throttleTimeout = null;

                const throttledActivity = function () {
                    if (!throttleTimeout) {
                        throttleTimeout = setTimeout(function () {
                            throttleTimeout = null;
                            resetIdleTimer();
                        }, 1000); // Throttle 1 detik agar hemat CPU
                    }
                };

                events.forEach(function (evt) {
                    window.addEventListener(evt, throttledActivity, { passive: true });
                });

                isIdleListenerAttached = true;
            }
        }

        function stopIdleTimer() {
            if (idleTimer) {
                clearTimeout(idleTimer);
                idleTimer = null;
            }
            if (idleIntervalChecker) {
                clearInterval(idleIntervalChecker);
                idleIntervalChecker = null;
            }
        }

        function handleLogout(reason) {
            stopIdleTimer();

            const isIdleLogout = (reason === 'idle');
            const logMsg = isIdleLogout ? 'Logout Otomatis (Idle 15 Menit)' : 'Logout';

            if (currentUsername && String(currentUsername).trim().toLowerCase() !== 'superadmin') {
                google.script.run.logActivity(currentUsername, currentUserRole, logMsg);
            }
            hideWatermark();

            // Terminasi Sesi Server
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch('/mata-api/rpc', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ action: 'logout' })
                }).catch(function () { });
            } catch (e) { }

            // Tutup modal apapun yang sedang terbuka
            try {
                const openModals = document.querySelectorAll('.modal.show');
                openModals.forEach(m => {
                    const inst = bootstrap.Modal.getInstance(m);
                    if (inst) inst.hide();
                });
            } catch (e) { }

            const dash = document.getElementById('dashboard-wrapper');
            const loginEl = document.getElementById('login-container');

            // Fade-out halaman Dashboard secara halus
            dash.classList.remove('visible');

            setTimeout(function () {
                dash.style.display = 'none';

                if (window.LoginComponents && window.LoginComponents.FormLogin) {
                    window.LoginComponents.FormLogin.resetFormState({ clearBanner: !isIdleLogout });
                } else {
                    document.getElementById('loginUser').value = '';
                    document.getElementById('loginPass').value = '';
                }

                if (window.LoginComponents && window.LoginComponents.StatusBanner) {
                    if (isIdleLogout) {
                        window.LoginComponents.StatusBanner.showInfo('Sesi Anda berakhir karena tidak ada aktivitas. Silakan masuk kembali.');
                    } else if (!window.LoginComponents.FormLogin || !window.LoginComponents.FormLogin.isLocked()) {
                        window.LoginComponents.StatusBanner.clear();
                    }
                }
                if (window.LoginComponents && window.LoginComponents.LoginCard) {
                    window.LoginComponents.LoginCard.syncThemeButton();
                }

                // Fade-in halaman Login kembali
                loginEl.style.display = 'flex';
                loginEl.classList.remove('fade-out');
                void loginEl.offsetWidth;
            }, 400);

            // Reset state aplikasi
            allRecords = [];
            allDatasets = {
                fixed: { records: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } },
                mobile: { records: [], filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] } }
            };
            currentFilteredRecords = [];
            hasSearched = false;
            Object.keys(activeCharts).forEach(key => destroyChart(key));
            activeCharts = {};

            // Reset akun & UI khusus superadmin, serta kembalikan ke halaman Dashboard untuk sesi berikutnya
            currentUsername = '';
            currentUserRole = '';
            currentUserCanSendTelegram = false;
            const navUserMgmt = document.getElementById('navUserMgmt');
            if (navUserMgmt) navUserMgmt.style.display = 'none';
            const sidebarAdminGroup = document.getElementById('sidebarAdminGroup');
            if (sidebarAdminGroup) sidebarAdminGroup.style.display = 'none';
            const navActivityLog = document.getElementById('navActivityLog');
            if (navActivityLog) navActivityLog.style.display = 'none';
            const btnTopSendTelegram = document.getElementById('btnTopSendTelegram');
            if (btnTopSendTelegram) btnTopSendTelegram.style.display = 'none';
            const navSendTelegram = document.getElementById('navSendTelegram');
            if (navSendTelegram) navSendTelegram.style.display = 'none';
            const pendingBadge = document.getElementById('pendingBadge');
            if (pendingBadge) pendingBadge.style.display = 'none';
            const userBadge = document.getElementById('topHeaderUserBadge');
            if (userBadge) userBadge.style.display = 'none';
            showPage('dashboard');
        }

        // Mengunduh grafik Chart.js sebagai PNG.
        // FIX: canvas Chart.js dibuat dengan background transparan. Saat diekspor langsung
        // via toBase64Image, area transparan itu sering tampil HITAM PEKAT ketika file PNG
        // dibuka di aplikasi/viewer yang tidak merender transparansi (WhatsApp, sebagian
        // image viewer, dsb). Solusinya: gambar ulang ke canvas sementara dengan latar putih
        // solid dahulu, baru diekspor.
        function downloadChartPng(chartKey, filename) {
            const chart = activeCharts[chartKey];
            if (!chart && chartKey === 'monthly') {
                const monthlySection = document.getElementById('monthlySection');
                const unitGrid = document.getElementById('monthlyUnitGrid');
                if (monthlySection && unitGrid && !unitGrid.classList.contains('d-none')) {
                    ensureHtml2Canvas(function () {
                        html2canvas(monthlySection, {
                            backgroundColor: getMataTokens().surface || '#ffffff',
                            scale: 2,
                            useCORS: true,
                            allowTaint: true,
                            logging: false
                        }).then(canvas => {
                            stampWatermarkOnCanvas(canvas.getContext('2d'), canvas.width, canvas.height);
                            const link = document.createElement('a');
                            link.download = filename + '.png';
                            link.href = canvas.toDataURL('image/png', 1);
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        }).catch(() => {
                            alert('Gagal membuat gambar grafik. Coba lagi.');
                        });
                    });
                    return;
                }
            }
            if (!chart) {
                alert('Grafik belum tersedia. Silakan klik tombol Cari terlebih dahulu.');
                return;
            }

            const sourceCanvas = chart.canvas;
            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = sourceCanvas.width;
            tempCanvas.height = sourceCanvas.height;
            const ctx = tempCanvas.getContext('2d');

            // Isi latar putih solid dahulu supaya tidak menjadi hitam saat dibuka
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
            ctx.drawImage(sourceCanvas, 0, 0);


            stampWatermarkOnCanvas(ctx, tempCanvas.width, tempCanvas.height);

            const link = document.createElement('a');
            link.href = tempCanvas.toDataURL('image/png', 1);
            link.download = filename + '.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Lazy-load html2canvas: library ini (~190KB) hanya dimuat saat dibutuhkan pertama kali
        // (klik tombol "Unduh PNG"), bukan di awal load halaman -- mempercepat waktu load awal
        // tanpa mengubah fungsi tombol download sama sekali.
        function ensureHtml2Canvas(callback) {
            if (typeof html2canvas !== 'undefined') { callback(); return; }
            const existing = document.getElementById('html2canvas-lazy-script');
            if (existing) { existing.addEventListener('load', callback, { once: true }); return; }
            const s = document.createElement('script');
            s.id = 'html2canvas-lazy-script';
            s.src = '/js/app-canvas-export.js';
            s.onload = callback;
            s.onerror = function () { alert('Gagal memuat modul unduh gambar. Periksa koneksi internet Anda.'); };
            document.head.appendChild(s);
        }

        // Mengunduh tabel "Data Keseluruhan Agent" sebagai PNG via html2canvas.
        function downloadTableAsPng() {
            ensureHtml2Canvas(function () {
                const el = document.getElementById('topAgentTable').closest('.mata-stage, .dash-section, .card-custom');
                html2canvas(el, {
                    backgroundColor: getMataTokens().surface || '#ffffff',
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    logging: false
                }).then(canvas => {

                    stampWatermarkOnCanvas(canvas.getContext('2d'), canvas.width, canvas.height);

                    const link = document.createElement('a');
                    link.download = 'Data_Keseluruhan_Bad_Tiket_Agent.png';
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                }).catch(() => {
                    alert('Gagal membuat gambar tabel. Coba lagi.');
                });
            });
        }

        // Lazy-load SheetJS (xlsx.js): dipakai untuk fitur "Unduh Excel" pada tabel Data
        // Keseluruhan Agent. Hanya dimuat saat tombol Excel benar-benar diklik pertama kali.
        function ensureXLSXLibrary(callback) {
            if (typeof XLSX !== 'undefined') { callback(); return; }
            const existing = document.getElementById('xlsx-lazy-script');
            if (existing) { existing.addEventListener('load', callback, { once: true }); return; }
            const s = document.createElement('script');
            s.id = 'xlsx-lazy-script';
            s.src = '/js/app-sheet-export.js';
            s.onload = callback;
            s.onerror = function () { alert('Gagal memuat modul Excel. Periksa koneksi internet Anda.'); };
            document.head.appendChild(s);
        }

        // Mengunduh detail tiket (dari data yang sedang tampil di tabel Data Keseluruhan Agent,
        // mengikuti filter/pencarian Nama Agent & Kategori L yang aktif) sebagai file .xlsx,
        // dengan urutan kolom yang sama seperti modal "Detail Temuan Bad Ticket".
        function downloadDetailExcel() {
            if (!currentFilteredRecords || currentFilteredRecords.length === 0) {
                alert('Tidak ada data untuk diunduh. Silakan sesuaikan filter/pencarian terlebih dahulu.');
                return;
            }

            ensureXLSXLibrary(function () {
                const headers = [
                    'Tanggal Input Solver (D)', 'SIAD Agent (F)', 'Nama Agent (G)', 'Nama TL (H)',
                    'Nama SPV (I)', 'Unit Name (J)', 'No Tiket (E)', 'KIP (K)',
                    'Kategori Bad Ticket (L)', 'Detil Bad Ticket (M)', 'Notes by Solver (N)',
                    'Final Status (O)', 'Source by (P)'
                ];

                const rows = currentFilteredRecords.map(row => [
                    row[3] || '', row[5] || '', row[6] || '', row[7] || '', row[8] || '',
                    row[9] || '', row[4] || '', row[10] || '', row[11] || '', row[12] || '',
                    maskNotesKolomN(row[13]) || '', row[14] || '', row[15] || ''
                ]);

                const worksheet = XLSX.utils.aoa_to_sheet([headers, ...rows]);
                // Lebar kolom disesuaikan supaya enak dibaca saat file dibuka di Excel
                worksheet['!cols'] = [
                    { wch: 18 }, { wch: 14 }, { wch: 22 }, { wch: 18 }, { wch: 18 },
                    { wch: 16 }, { wch: 14 }, { wch: 28 }, { wch: 26 }, { wch: 34 },
                    { wch: 34 }, { wch: 16 }, { wch: 14 }
                ];

                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Detail Bad Ticket');

                const tz = new Date();
                const stamp = `${tz.getFullYear()}${String(tz.getMonth() + 1).padStart(2, '0')}${String(tz.getDate()).padStart(2, '0')}_${String(tz.getHours()).padStart(2, '0')}${String(tz.getMinutes()).padStart(2, '0')}`;
                XLSX.writeFile(workbook, `Detail_Bad_Ticket_${stamp}.xlsx`);
            });
        }

        function updateDomainSwitcherUI(domain) {
            const pairs = [
                ['topBtnDomainFixed', 'topBtnDomainMobile'],
                ['sideBtnDomainFixed', 'sideBtnDomainMobile'],
                ['mobBtnDomainFixed', 'mobBtnDomainMobile']
            ];
            pairs.forEach(([fixedId, mobileId]) => {
                const btnF = document.getElementById(fixedId);
                const btnM = document.getElementById(mobileId);
                if (btnF) {
                    btnF.classList.toggle('active', domain === 'fixed');
                }
                if (btnM) {
                    btnM.classList.toggle('active', domain === 'mobile');
                }
            });
        }

        function updateDomainBadges(domain) {
            const isFixed = (domain === 'fixed');
            const icon = isFixed ? 'fa-wifi' : 'fa-mobile-screen-button';
            const label = isFixed ? 'FIXED' : 'MOBILE';
            const cls = isFixed ? 'fixed' : 'mobile';

            const scopeLabelEl = document.getElementById('dashDomainScopeLabel');
            if (scopeLabelEl) scopeLabelEl.textContent = isFixed ? 'Layanan Fixed' : 'Layanan Mobile';
            const bdScopeLabelEl = document.getElementById('bdDomainScopeLabel');
            if (bdScopeLabelEl) bdScopeLabelEl.textContent = isFixed ? 'Layanan Fixed' : 'Layanan Mobile';
            const kipScopeLabelEl = document.getElementById('kipDomainScopeLabel');
            if (kipScopeLabelEl) kipScopeLabelEl.textContent = isFixed ? 'Layanan Fixed' : 'Layanan Mobile';
            const cmpScopeLabelEl = document.getElementById('cmpDomainScopeLabel');
            if (cmpScopeLabelEl) cmpScopeLabelEl.textContent = isFixed ? 'Layanan Fixed' : 'Layanan Mobile';
            if (typeof updateDatasetFreshnessBadges === 'function' && typeof allRecords !== 'undefined') {
                updateDatasetFreshnessBadges(allRecords, domain);
            }

            const badgeIds = ['teamDomainBadge', 'kipDomainBadge', 'compareDomainBadge'];
            badgeIds.forEach(id => {
                const b = document.getElementById(id);
                if (b) {
                    b.className = `badge-domain-indicator ${cls}`;
                    b.innerHTML = `<i class="fa-solid ${icon} me-1"></i> ${label}`;
                }
            });

            if (['dashboard', 'breakdown', 'breakdownKip', 'compare'].includes(activeAppPage)) {
                showPage(activeAppPage);
            }
        }

        function refreshActivePageForDomain(domain) {
            if (activeAppPage === 'dashboard') {
                resetFilters();
            } else if (activeAppPage === 'breakdown') {
                resetBreakdownFilters();
            } else if (activeAppPage === 'breakdownKip') {
                resetBreakdownKipFilters();
            } else if (activeAppPage === 'compare') {
                resetCompareRange();
            }
        }

        function switchDomain(domain, isInit) {
            if (domain !== 'fixed' && domain !== 'mobile') domain = 'fixed';
            if (!isInit && currentDomain === domain) return;

            currentDomain = domain;
            try {
                localStorage.setItem('mata_domain_pref', domain);
            } catch (e) {}

            const activeData = (allDatasets && allDatasets[domain]) ? allDatasets[domain] : { records: [], filters: {} };
            allRecords = (activeData.records || []).slice();

            // Isi ulang seluruh dropdown filter sesuai dataset domain aktif
            populateFilters(activeData.filters || {});
            populateSubFilterKolomL();
            populateSpvTlVsFilters();
            populateBreakdownTrendMonths();
            populateCompareRangeFilters();
            populateBreakdownKipFilters();

            // Sinkronkan UI Switcher dan Badge di setiap halaman
            updateDomainSwitcherUI(domain);
            updateDomainBadges(domain);

            if (isInit) {
                // Data dashboard overview otomatis digenerate saat login (hanya Card & Trend Monthly)
                initDashboardOverview();
            } else {
                refreshActivePageForDomain(domain);
                // Catat log aktivitas jika bukan superadmin
                if (currentUsername && String(currentUsername).trim().toLowerCase() !== 'superadmin' && typeof google !== 'undefined' && google.script && google.script.run) {
                    google.script.run.logActivity(currentUsername, currentUserRole, 'Beralih ke Layanan ' + (domain === 'fixed' ? 'Fixed Broadband' : 'Mobile'));
                }
            }
        }

        function loadDataFromBackend() {
            google.script.run.withSuccessHandler(function (response) {
                if (response && response.error) {
                    alert('Gagal memuat data: ' + response.error);
                    if (String(response.error).toLowerCase().includes('sesi') || String(response.error).toLowerCase().includes('unauthorized')) {
                        handleLogout();
                        return;
                    }
                }

                const processRecords = (records) => {
                    return (records || []).map(row => {
                        if (row && row[1]) {
                            row[1] = normalizeBulanIndo(row[1]);
                        }
                        if (row && row[13]) {
                            row[13] = maskNotesKolomN(row[13]);
                        }
                        return row;
                    });
                };

                const normalizeFilters = (f) => {
                    const base = f || { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] };
                    return {
                        ...base,
                        bulan: sortBulanIndo(base.bulan || [])
                    };
                };

                // Parsing Fixed Dataset (Sheet "Data")
                if (response && response.fixed) {
                    allDatasets.fixed = {
                        records: processRecords(response.fixed.rawRecords),
                        filters: normalizeFilters(response.fixed.filters)
                    };
                } else {
                    allDatasets.fixed = {
                        records: processRecords(response ? response.rawRecords : []),
                        filters: normalizeFilters(response ? response.filters : null)
                    };
                }

                // Parsing Mobile Dataset (Sheet "Data2")
                if (response && response.mobile) {
                    allDatasets.mobile = {
                        records: processRecords(response.mobile.rawRecords),
                        filters: normalizeFilters(response.mobile.filters)
                    };
                } else {
                    allDatasets.mobile = {
                        records: [],
                        filters: { tanggal: [], bulan: [], tahun: [], unit: [], sourceBy: [] }
                    };
                }

                // Ambil preferensi domain tersimpan (default 'fixed')
                let initialDomain = 'fixed';
                try {
                    const saved = localStorage.getItem('mata_domain_pref');
                    if (saved === 'mobile') initialDomain = 'mobile';
                } catch(e) {}

                // Inisialisasi domain aktif
                switchDomain(initialDomain, true);
            }).getDashboardData();
        }

        window.onload = function () {
            agentModalBootstrap = new bootstrap.Modal(document.getElementById('agentDetailModal'));
            breakdownModalBootstrap = new bootstrap.Modal(document.getElementById('breakdownDetailModal'));
            userFormBootstrap = new bootstrap.Modal(document.getElementById('userFormModal'));
            restoreSidebarPreference();

            // Elevasi z-index kartu filter secara dinamis saat dropdown dibuka/ditutup
            document.addEventListener('show.bs.dropdown', function (e) {
                const card = e.target.closest('.dash-filter-bar, .mata-stage, .filter-panel-card, .card-custom');
                if (card) {
                    card.style.zIndex = '100';
                    card.classList.add('dropdown-active');
                }
            });
            document.addEventListener('hidden.bs.dropdown', function (e) {
                const card = e.target.closest('.dash-filter-bar, .mata-stage, .filter-panel-card, .card-custom');
                if (card) {
                    card.style.zIndex = '35';
                    card.classList.remove('dropdown-active');
                }
            });

            // Jika sudah terautentikasi di sesi server, otomatis masuk ke dashboard
            if (currentUsername) {
                transitionToDashboard();
            }
        };

        // ==========================================
        // Unit Filter Dropdown Component Logic
        // ==========================================
        function populateUnitMultiSelect(id, units) {
            const container = document.getElementById('options_' + id);
            const hiddenSelect = document.getElementById(id);
            if (!container) return;

            const normUnit = typeof normalizeValidUnitName === 'function'
                ? normalizeValidUnitName
                : (u => String(u || '').trim().toUpperCase());
            const list = [...new Set((units || []).map(normUnit).filter(Boolean))].sort();
            
            let html = '';
            let selectOptionsHtml = '<option value="">Semua Unit</option>';
            list.forEach((unit, idx) => {
                const safeUnit = escapeHtml(unit);
                const safeVal = unit.replace(/"/g, '&quot;');
                html += `
                    <div class="unit-opt-item d-flex align-items-center justify-content-between py-1 px-2 rounded mb-1 selected" style="cursor:pointer;" onclick="toggleUnitRow('${id}', '${idx}', event)">
                        <div class="form-check mb-0 d-flex align-items-center gap-2" style="padding-left:0; min-height:auto;">
                            <input class="form-check-input unit-cb-${id} m-0" type="checkbox" value="${safeVal}" id="cb_${id}_${idx}" checked onchange="onUnitCheckboxChange('${id}')" style="cursor:pointer; width:1.15em; height:1.15em; accent-color:#A30030;">
                            <label class="form-check-label text-truncate mb-0" for="cb_${id}_${idx}" style="cursor:pointer; font-size:0.84rem; user-select:none;">
                                ${safeUnit}
                            </label>
                        </div>
                        <i class="fa-solid fa-check text-danger ms-2 check-indicator" style="font-size:0.8rem; display:inline-block;"></i>
                    </div>`;
                selectOptionsHtml += `<option value="${safeVal}" selected>${safeUnit}</option>`;
            });

            container.innerHTML = html;
            if (hiddenSelect) hiddenSelect.innerHTML = selectOptionsHtml;

            const checkAll = document.getElementById('checkAll_' + id);
            if (checkAll) {
                checkAll.checked = true;
                checkAll.indeterminate = false;
            }
            updateUnitMultiSelectDisplay(id);
        }

        function onUnitCheckboxChange(id) {
            const cbs = document.querySelectorAll('.unit-cb-' + id);
            const checked = Array.from(cbs).filter(cb => cb.checked);
            const checkAll = document.getElementById('checkAll_' + id);

            cbs.forEach(cb => {
                const itemRow = cb.closest('.unit-opt-item');
                if (itemRow) {
                    const checkIcon = itemRow.querySelector('.check-indicator');
                    if (cb.checked) {
                        itemRow.classList.add('selected');
                        if (checkIcon) checkIcon.style.display = 'inline-block';
                    } else {
                        itemRow.classList.remove('selected');
                        if (checkIcon) checkIcon.style.display = 'none';
                    }
                }
            });

            if (checkAll) {
                if (checked.length === cbs.length) {
                    checkAll.checked = true;
                    checkAll.indeterminate = false;
                } else if (checked.length === 0) {
                    checkAll.checked = false;
                    checkAll.indeterminate = false;
                } else {
                    checkAll.checked = false;
                    checkAll.indeterminate = true;
                }
            }

            updateUnitMultiSelectDisplay(id);

            if (id === 'filBdUnit' && typeof onBdUnitChange === 'function') {
                onBdUnitChange();
            }
        }

        function toggleUnitRow(id, idx, e) {
            if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'LABEL')) {
                return;
            }
            const cb = document.getElementById('cb_' + id + '_' + idx);
            if (cb) {
                cb.checked = !cb.checked;
                onUnitCheckboxChange(id);
            }
        }

        function toggleSelectAllUnits(id, isChecked) {
            const cbs = document.querySelectorAll('.unit-cb-' + id);
            cbs.forEach(cb => { cb.checked = isChecked; });
            const checkAll = document.getElementById('checkAll_' + id);
            if (checkAll) {
                checkAll.checked = isChecked;
                checkAll.indeterminate = false;
            }
            onUnitCheckboxChange(id);
        }

        function clearUnitMultiSelect(id) {
            toggleSelectAllUnits(id, true);
        }

        function filterUnitOptions(id, searchKeyword) {
            const term = (searchKeyword || '').toLowerCase().trim();
            const items = document.querySelectorAll('#options_' + id + ' .unit-opt-item');
            items.forEach(it => {
                const txt = it.innerText.toLowerCase();
                it.style.display = txt.includes(term) ? '' : 'none';
            });
        }

        function updateUnitMultiSelectDisplay(id) {
            const cbs = document.querySelectorAll('.unit-cb-' + id);
            const label = document.getElementById('label_' + id);
            const badge = document.getElementById('badge_' + id);
            const hiddenSelect = document.getElementById(id);

            if (!label) return;

            const checked = Array.from(cbs).filter(cb => cb.checked);
            if (checked.length === cbs.length) {
                label.innerText = 'Semua Unit';
                label.title = 'Semua Unit';
                if (badge) badge.style.display = 'none';
                if (hiddenSelect) hiddenSelect.value = '';
            } else if (checked.length === 0) {
                label.innerText = '0 Unit Dipilih';
                label.title = 'Tidak ada unit dipilih';
                if (badge) {
                    badge.innerText = '0';
                    badge.style.display = 'inline-block';
                }
                if (hiddenSelect) hiddenSelect.value = '';
            } else if (checked.length === 1) {
                label.innerText = checked[0].value;
                label.title = checked[0].value;
                if (badge) {
                    badge.innerText = '1';
                    badge.style.display = 'inline-block';
                }
                if (hiddenSelect) hiddenSelect.value = checked[0].value;
            } else if (checked.length === 2) {
                const txt = checked.map(c => c.value).join(', ');
                label.innerText = txt;
                label.title = txt;
                if (badge) {
                    badge.innerText = '2';
                    badge.style.display = 'inline-block';
                }
                if (hiddenSelect) hiddenSelect.value = txt;
            } else {
                const txt = checked.length + ' Unit Dipilih';
                label.innerText = txt;
                label.title = checked.map(c => c.value).join(', ');
                if (badge) {
                    badge.innerText = String(checked.length);
                    badge.style.display = 'inline-block';
                }
                if (hiddenSelect) hiddenSelect.value = checked.map(c => c.value).join(',');
            }
        }

        function getSelectedUnits(id) {
            const cbs = document.querySelectorAll('.unit-cb-' + id);
            if (!cbs || cbs.length === 0) {
                const el = document.getElementById(id);
                if (el && el.tagName === 'SELECT' && el.value) {
                    return [el.value.trim().toUpperCase()];
                }
                return [];
            }
            const checked = Array.from(cbs).filter(cb => cb.checked);
            if (checked.length === cbs.length) {
                return []; // Semua unit terpilih -> tidak membatasi filter (semua unit ditampilkan)
            }
            if (checked.length === 0) {
                return ['__NONE_SELECTED__']; // 0 unit terpilih -> tidak ada baris yang cocok
            }
            return checked.map(cb => cb.value.trim().toUpperCase());
        }

        function populateFilters(filters) {
            const pop = (id, arr) => {
                const select = document.getElementById(id);
                select.innerHTML = select.options[0].outerHTML;
                arr.forEach(val => {
                    if (val && val.toString().trim() !== "") {
                        select.options[select.options.length] = new Option(val, val);
                    }
                });
            };
            const bulanTerurut = sortBulanIndo(filters.bulan || []);
            bulanTerurutGlobal = bulanTerurut;

            pop('filTanggal', filters.tanggal);
            pop('filBulan', bulanTerurut);
            pop('filTahun', filters.tahun);
            populateUnitMultiSelect('filUnit', filters.unit);
            pop('filSourceBy', filters.sourceBy || []);
            const selAgentUnit = document.getElementById('filAgentUnit');
            if (selAgentUnit) {
                const prevU = selAgentUnit.value;
                selAgentUnit.innerHTML = '<option value="">Semua unit</option>';
                const normUnit = typeof normalizeValidUnitName === 'function'
                    ? normalizeValidUnitName
                    : (u => String(u || '').trim().toUpperCase());
                [...new Set((filters.unit || []).map(normUnit).filter(Boolean))].sort().forEach(u => {
                    selAgentUnit.options[selAgentUnit.options.length] = new Option(u, u);
                });
                if (prevU) selAgentUnit.value = prevU;
            }

            // Isi juga dropdown filter di halaman Breakdown Agent (sumber data sama)
            pop('filBdTanggal', filters.tanggal);
            pop('filBdBulan', bulanTerurut);
            pop('filBdTahun', filters.tahun);
            populateUnitMultiSelect('filBdUnit', filters.unit);
            pop('filBdSourceBy', filters.sourceBy || []);
            populateBreakdownFilterDropdowns();

            // Isi juga dropdown filter di halaman Breakdown KIP
            pop('filKipTanggal', filters.tanggal);
            pop('filKipBulan', bulanTerurut);
            pop('filKipTahun', filters.tahun);
            populateUnitMultiSelect('filKipUnit', filters.unit);
            pop('filKipSourceBy', filters.sourceBy || []);

            // Isi Filter Dropdown Section Baru (Vs) - terurut Januari s/d Desember
            const selBefore = document.getElementById('vsBulanBefore');
            const selAfter = document.getElementById('vsBulanAfter');
            selBefore.innerHTML = "";
            selAfter.innerHTML = "";

            bulanTerurut.forEach((val) => {
                if (val && val.toString().trim() !== "") {
                    selBefore.options[selBefore.options.length] = new Option(val, val);
                    selAfter.options[selAfter.options.length] = new Option(val, val);
                }
            });

            // Default set: pilih 2 bulan terakhir yang memiliki data (bulan sebelumnya vs bulan ini)
            const populatedMonths = sortBulanIndo([...new Set((allRecords || []).map(r => String(r[1] || '').trim()).filter(Boolean))]);
            const targetList = populatedMonths.length >= 2 ? populatedMonths : bulanTerurut;
            if (targetList.length >= 2) {
                selBefore.value = targetList[targetList.length - 2];
                selAfter.value = targetList[targetList.length - 1];
            } else if (targetList.length === 1) {
                selBefore.value = targetList[0];
                selAfter.value = targetList[0];
            }
        }

        // Mengisi semua dropdown yang bersumber dari Kolom L (index 11):
        // filter panel utama (filKategoriL), grafik Trend Daily (filGraphKolomL),
        // grafik VS (vsFilterKolomL), filter kecil di tabel agent (filAgentKategoriL),
        // dan filter di Team Insights (filBdKategoriL).
        // Membersihkan opsi lama terlebih dahulu sehingga tidak pernah terjadi duplikasi opsi saat beralih produk/domain.
        function populateSubFilterKolomL() {
            let listL = [...new Set(allRecords.map(row => row[11]).filter(x => x && String(x).trim() !== ""))].sort();
            
            const fillSelect = (id, defaultLabel) => {
                const sel = document.getElementById(id);
                if (!sel) return;
                const prevVal = sel.value;
                sel.innerHTML = '<option value="">' + defaultLabel + '</option>';
                listL.forEach(val => {
                    sel.options[sel.options.length] = new Option(val, val);
                });
                if (prevVal && listL.includes(prevVal)) {
                    sel.value = prevVal;
                }
            };

            fillSelect('filGraphKolomL', 'Semua kategori');
            fillSelect('vsFilterKolomL', 'Semua kategori');
            fillSelect('filKategoriL', 'Semua kategori');
            fillSelect('filAgentKategoriL', 'Semua kategori');
            fillSelect('filBdKategoriL', 'Semua kategori');
        }

        // =========================================================================
        // MATA Dashboard Orchestration (UI rendered by modular /js/components/*.js)
        // =========================================================================
        function formatCategoryDisplay(raw) {
            const upper = String(raw || '').trim().toUpperCase();
            const map = {
                'MANDATORY TICKET': 'Mandatory ticket',
                'KIP TIDAK SESUAI': 'KIP tidak sesuai',
                'CASE TIDAK PERLU DIESKALASI': 'Case tidak perlu dieskalasi',
                'PENGGUNAAN NOMER DUMMY': 'Penggunaan nomer dummy',
                'NOMER DUMMY': 'Penggunaan nomer dummy',
                'DOUBLE TICKET': 'Double ticket',
                'SALAH TUJUAN': 'Salah tujuan'
            };
            if (map[upper]) return map[upper];
            const clean = String(raw || '').trim();
            if (!clean) return '-';
            return clean.charAt(0).toUpperCase() + clean.slice(1).toLowerCase();
        }

        function toggleDashAdvancedCharts() {
            const body = document.getElementById('dashAdvancedChartsBody');
            const btn = document.getElementById('btnToggleDashAdvanced');
            if (!body || !btn) return;
            const willOpen = body.hasAttribute('hidden');
            if (willOpen) {
                body.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
                btn.textContent = 'Sembunyikan grafik lanjutan';
                if (typeof initAdvSectionObserver === 'function') initAdvSectionObserver();
                setTimeout(() => {
                    if (typeof activeCharts === 'object' && activeCharts) {
                        Object.values(activeCharts).forEach(c => {
                            if (c && typeof c.resize === 'function') c.resize();
                        });
                    }
                }, 40);
            } else {
                body.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
                btn.textContent = 'Tampilkan grafik lanjutan';
            }
        }

        function toggleDashFilterDrawer(forceState) {
            const drawer = document.getElementById('dashFilterDrawer');
            const btn = document.getElementById('btnToggleDashFilter');
            if (!drawer || !btn) return;
            const willOpen = (typeof forceState === 'boolean') ? forceState : drawer.hasAttribute('hidden');
            if (willOpen) {
                drawer.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                drawer.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
            }
        }

        function applyAndCloseDashFilter() {
            handleCariClick();
        }

        function removeDashFilterChip(key) {
            if (key === 'bulan') { const el = document.getElementById('filBulan'); if (el) el.value = ''; }
            else if (key === 'unit') { clearUnitMultiSelect('filUnit'); }
            else if (key === 'status') { const el = document.getElementById('filStatusSanggahan'); if (el) el.value = 'all'; }
            else if (key === 'tanggal') { const el = document.getElementById('filTanggal'); if (el) el.value = ''; }
            else if (key === 'tahun') { const el = document.getElementById('filTahun'); if (el) el.value = ''; }
            else if (key === 'kategori') { const el = document.getElementById('filKategoriL'); if (el) el.value = ''; }
            else if (key === 'sumber') { const el = document.getElementById('filSourceBy'); if (el) el.value = ''; }
            handleCariClick();
        }

        function updateDashFilterSummary() {
            const summaryEl = document.getElementById('dashFilterSummary');
            const quickResetBtn = document.getElementById('btnQuickResetFilter');
            const advCountEl = document.getElementById('btnAdvFilterCount');

            const fTgl = (document.getElementById('filTanggal')?.value || '').trim();
            const fBln = (document.getElementById('filBulan')?.value || '').trim();
            const fThn = (document.getElementById('filTahun')?.value || '').trim();
            const fUnits = getSelectedUnits('filUnit');
            const fKatL = (document.getElementById('filKategoriL')?.value || '').trim();
            const fSrc = (document.getElementById('filSourceBy')?.value || '').trim();
            const fStatus = (document.getElementById('filStatusSanggahan')?.value || 'all').trim();

            // Active advanced filters badge
            const advCount = [fTgl, fThn, fKatL, fSrc].filter(Boolean).length;
            if (advCountEl) {
                advCountEl.textContent = String(advCount);
                advCountEl.style.display = advCount > 0 ? 'inline-flex' : 'none';
            }

            // Build removable active filter chips
            const chips = [];
            if (fBln) chips.push({ key: 'bulan', label: 'Bulan', value: fBln });
            if (fUnits.length === 1 && fUnits[0] !== '__NONE_SELECTED__') {
                chips.push({ key: 'unit', label: 'Unit', value: fUnits[0] });
            } else if (fUnits.length > 1 && fUnits[0] !== '__NONE_SELECTED__') {
                chips.push({ key: 'unit', label: 'Unit', value: `${fUnits.length} unit` });
            } else if (fUnits[0] === '__NONE_SELECTED__') {
                chips.push({ key: 'unit', label: 'Unit', value: 'Kosong' });
            }
            if (fStatus !== 'all') {
                chips.push({
                    key: 'status',
                    label: 'Status',
                    value: fStatus === 'net' ? 'Bad tiket bersih' : 'Hanya sanggahan',
                    primary: true
                });
            }
            if (fTgl) chips.push({ key: 'tanggal', label: 'Tanggal s.d.', value: fTgl });
            if (fThn) chips.push({ key: 'tahun', label: 'Tahun', value: fThn });
            if (fKatL) chips.push({ key: 'kategori', label: 'Kategori', value: formatCategoryDisplay(fKatL), primary: true });
            if (fSrc) chips.push({ key: 'sumber', label: 'Sumber', value: fSrc });

            if (typeof renderActiveFilterChips === 'function') {
                renderActiveFilterChips('dashActiveFilterChips', chips, removeDashFilterChip);
            }

            if (summaryEl) {
                const statusText = fStatus === 'all'
                    ? 'semua temuan awal'
                    : (fStatus === 'only_sanggahan' ? 'hanya sanggahan diterima' : 'bad tiket bersih');
                summaryEl.innerHTML = `Menampilkan <strong>${escapeHtml(statusText)}</strong> (${chips.length === 0 ? 'semua periode & unit' : `${chips.length} filter aktif`}).`;
            }

            const hasAnyFilter = chips.length > 0;
            if (quickResetBtn) {
                quickResetBtn.style.display = hasAnyFilter ? 'inline-flex' : 'none';
            }
        }

        // Plugin garis rata-rata ringan untuk Chart.js (tanpa plugin eksternal)
        const mataAverageLinePlugin = {
            id: 'mataAverageLine',
            afterDatasetsDraw(chart) {
                const cfg = chart.options?.plugins?.mataAverageLine;
                if (!cfg || cfg.value == null || isNaN(cfg.value) || cfg.value <= 0) return;

                const { ctx, chartArea, scales } = chart;
                const isHorizontal = (chart.config.options?.indexAxis === 'y');
                const tk = getMataTokens();

                ctx.save();
                ctx.strokeStyle = cfg.color || tk.avg;
                ctx.lineWidth = 1.25;
                ctx.setLineDash([4, 4]);

                if (isHorizontal && scales.x) {
                    const xPos = scales.x.getPixelForValue(cfg.value);
                    if (xPos >= chartArea.left && xPos <= chartArea.right) {
                        ctx.beginPath();
                        ctx.moveTo(xPos, chartArea.top);
                        ctx.lineTo(xPos, chartArea.bottom);
                        ctx.stroke();

                        ctx.setLineDash([]);
                        ctx.fillStyle = cfg.color || tk.avg;
                        ctx.font = `500 11px ${tk.font}`;
                        ctx.textAlign = 'left';
                        ctx.textBaseline = 'top';
                        ctx.fillText(cfg.label || `Rata-rata ${cfg.value.toFixed(1)}`, Math.min(xPos + 6, chartArea.right - 90), chartArea.top + 2);
                    }
                } else if (scales.y) {
                    const yPos = scales.y.getPixelForValue(cfg.value);
                    if (yPos >= chartArea.top && yPos <= chartArea.bottom) {
                        ctx.beginPath();
                        ctx.moveTo(chartArea.left, yPos);
                        ctx.lineTo(chartArea.right, yPos);
                        ctx.stroke();

                        ctx.setLineDash([]);
                        ctx.fillStyle = cfg.color || tk.avg;
                        ctx.font = `500 11px ${tk.font}`;
                        ctx.textAlign = 'right';
                        ctx.textBaseline = 'bottom';
                        ctx.fillText(cfg.label || `Rata-rata ${cfg.value.toFixed(1)}`, chartArea.right - 2, Math.max(yPos - 4, chartArea.top + 12));
                    }
                }
                ctx.restore();
            }
        };

        if (typeof Chart !== 'undefined' && Chart.register) {
            try { Chart.register(mataAverageLinePlugin); } catch (e) {}
        }

        // Inisialisasi tampilan awal Dashboard: matikan skeleton & tampilkan ringkasan + grafik + daftar agen
        function initDashboardOverview() {
            if (typeof setDashboardSkeleton === 'function') setDashboardSkeleton(false);
            if (typeof updateDatasetFreshnessBadges === 'function') updateDatasetFreshnessBadges(allRecords, currentDomain);
            updateDashFilterSummary();
            const detailSec = document.getElementById('dashboardDetailSection');
            if (detailSec) detailSec.style.display = 'block';
            filterAndRender();
        }

        function resetFilters() {
            document.getElementById('filTanggal').value = "";
            document.getElementById('filBulan').value = "";
            document.getElementById('filTahun').value = "";
            clearUnitMultiSelect('filUnit');
            document.getElementById('filKategoriL').value = "";
            document.getElementById('filSourceBy').value = "";
            const selStatusSgh = document.getElementById('filStatusSanggahan');
            if (selStatusSgh) selStatusSgh.value = "all";
            document.getElementById('filGraphKolomL').value = "";
            document.getElementById('searchSIAD').value = "";
            document.getElementById('searchAgentName').value = "";
            document.getElementById('filAgentKategoriL').value = "";
            const elAgUnit = document.getElementById('filAgentUnit');
            if (elAgUnit) elAgUnit.value = "";

            initDashboardOverview();
        }

        function toggleBdFilterDrawer(forceState) {
            const drawer = document.getElementById('bdFilterDrawer');
            const btn = document.getElementById('btnToggleBdFilter');
            if (!drawer || !btn) return;
            const willOpen = (typeof forceState === 'boolean') ? forceState : drawer.hasAttribute('hidden');
            const labelEl = btn.querySelector('span');
            if (willOpen) {
                drawer.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
                if (labelEl) labelEl.textContent = 'Sembunyikan filter';
            } else {
                drawer.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
                if (labelEl) labelEl.textContent = 'Tampilkan filter';
            }
        }

        function applyAndCloseBdFilter() {
            handleCariBreakdown();
        }

        function removeBdFilterChip(key) {
            if (key === 'bulan') { const el = document.getElementById('filBdBulan'); if (el) el.value = ''; }
            else if (key === 'spv') { const el = document.getElementById('filBdSpv'); if (el) el.value = ''; onBdSpvChange(); }
            else if (key === 'status') {
                const el = document.getElementById('filBdStatusSanggahan');
                if (el) el.value = (el.value === 'all') ? 'net' : 'all';
            }
            else if (key === 'tanggal') { const el = document.getElementById('filBdTanggal'); if (el) el.value = ''; }
            else if (key === 'tahun') { const el = document.getElementById('filBdTahun'); if (el) el.value = ''; }
            else if (key === 'unit') { clearUnitMultiSelect('filBdUnit'); }
            else if (key === 'tl') { const el = document.getElementById('filBdTl'); if (el) el.value = ''; }
            else if (key === 'kategori') { const el = document.getElementById('filBdKategoriL'); if (el) el.value = ''; }
            else if (key === 'kip') { const el = document.getElementById('filBdKip'); if (el) el.value = ''; }
            else if (key === 'sumber') { const el = document.getElementById('filBdSourceBy'); if (el) el.value = ''; }
            else if (key === 'agent') { const el = document.getElementById('filBdAgentSearch'); if (el) el.value = ''; }
            filterBreakdownAgent();
        }

        function filterBreakdownByKategori(catRaw) {
            const sel = document.getElementById('filBdKategoriL');
            if (!sel) return;
            const cur = String(sel.value || '').trim().toUpperCase();
            const tgt = String(catRaw || '').trim().toUpperCase();
            if (cur === tgt) {
                sel.value = '';
            } else {
                const matchOpt = [...sel.options].find(o => String(o.value || '').trim().toUpperCase() === tgt);
                sel.value = matchOpt ? matchOpt.value : catRaw;
            }
            filterBreakdownAgent();
        }

        function updateBdFilterSummary(filters) {
            const el = document.getElementById('bdFilterSummary');
            const resetBtn = document.getElementById('btnQuickResetBdFilter');
            const advCountEl = document.getElementById('btnAdvBdFilterCount');
            const f = filters || getActiveBreakdownFilters();

            const activeExtra = [
                f.fTgl, f.fBln, f.fThn, f.fUnits.length > 0 ? 'u' : '',
                f.fSourceBy, f.fSpv, f.fTl, f.fKatL, f.fKip, f.fAgentSearch
            ].filter(Boolean).length + (f.fStatusSgh !== 'all' ? 1 : 0);

            if (advCountEl) {
                advCountEl.textContent = String(activeExtra);
                advCountEl.style.display = activeExtra > 0 ? 'inline-flex' : 'none';
            }

            const statusChipLabel = f.fStatusSgh === 'all'
                ? 'Total temuan'
                : (f.fStatusSgh === 'only_sanggahan' ? 'Sanggahan diterima' : 'Bad tiket bersih');

            const chips = [
                { key: 'status', label: 'Status', value: statusChipLabel, primary: true }
            ];
            if (f.fBln) chips.push({ key: 'bulan', label: 'Bulan', value: f.fBln });
            if (f.fTgl) chips.push({ key: 'tanggal', label: 'Tanggal s.d.', value: f.fTgl });
            if (f.fThn) chips.push({ key: 'tahun', label: 'Tahun', value: f.fThn });
            if (f.fUnits.length === 1 && f.fUnits[0] !== '__NONE_SELECTED__') {
                chips.push({ key: 'unit', label: 'Unit', value: f.fUnits[0] });
            } else if (f.fUnits.length > 1 && f.fUnits[0] !== '__NONE_SELECTED__') {
                chips.push({ key: 'unit', label: 'Unit', value: `${f.fUnits.length} unit` });
            } else if (f.fUnits[0] === '__NONE_SELECTED__') {
                chips.push({ key: 'unit', label: 'Unit', value: 'Kosong' });
            }
            if (f.fSourceBy) chips.push({ key: 'sumber', label: 'Sumber', value: f.fSourceBy });
            if (f.fSpv) chips.push({ key: 'spv', label: 'Supervisor', value: f.fSpv });
            if (f.fTl) chips.push({ key: 'tl', label: 'TL', value: f.fTl });
            if (f.fKatL) {
                const catDisp = typeof formatCategoryDisplay === 'function' ? formatCategoryDisplay(f.fKatL) : f.fKatL;
                chips.push({ key: 'kategori', label: 'Kategori', value: catDisp, primary: true });
            }
            if (f.fKip) chips.push({ key: 'kip', label: 'KIP', value: f.fKip });
            if (f.fAgentSearch) chips.push({ key: 'agent', label: 'Agent', value: f.fAgentSearch });

            if (typeof renderActiveFilterChips === 'function') {
                renderActiveFilterChips('bdActiveFilterChips', chips, removeBdFilterChip);
            }

            if (el) {
                const statusText = f.fStatusSgh === 'all'
                    ? 'Total temuan (sebelum sanggahan)'
                    : (f.fStatusSgh === 'only_sanggahan' ? 'Sanggahan diterima' : 'Bad tiket bersih');

                let periodText = 'semua periode';
                if (f.fTgl && f.fBln && f.fThn) periodText = `tanggal 1 s.d. ${f.fTgl} ${f.fBln} ${f.fThn}`;
                else if (f.fTgl && f.fBln) periodText = `tanggal 1 s.d. ${f.fTgl} ${f.fBln}`;
                else if (f.fBln && f.fThn) periodText = `bulan ${f.fBln} ${f.fThn}`;
                else if (f.fBln) periodText = `bulan ${f.fBln}`;
                else if (f.fThn) periodText = `tahun ${f.fThn}`;
                else if (f.fTgl) periodText = `tanggal 1 s.d. ${f.fTgl}`;

                let teamParts = [];
                if (f.fSpv) teamParts.push(`supervisor ${f.fSpv}`);
                if (f.fTl) teamParts.push(`team leader ${f.fTl}`);
                if (f.fUnits.length === 1 && f.fUnits[0] !== '__NONE_SELECTED__') teamParts.push(`unit ${f.fUnits[0]}`);
                else if (f.fUnits.length > 1) teamParts.push(`${f.fUnits.length} unit terpilih`);
                const teamText = teamParts.length > 0 ? teamParts.join(', ') : 'seluruh tim';

                el.textContent = `${statusText} untuk ${teamText} · ${periodText}`;
            }

            if (resetBtn) resetBtn.style.display = 'inline-flex';
        }

        function resetBreakdownFilters() {
            const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v; };
            setVal('filBdTanggal', '');
            setVal('filBdBulan', '');
            setVal('filBdTahun', '');
            clearUnitMultiSelect('filBdUnit');
            setVal('filBdSourceBy', '');
            setVal('filBdSpv', '');
            setVal('filBdTl', '');
            setVal('filBdKategoriL', '');
            setVal('filBdKip', '');
            setVal('filBdAgentSearch', '');
            setVal('searchBreakdownAgentName', '');
            setVal('searchTemuanMatrixInput', '');
            setVal('filBdStatusSanggahan', 'all');
            populateBreakdownFilterDropdowns();
            hasSearchedBreakdown = false;
            if (typeof setTeamInsightsSkeleton === 'function') setTeamInsightsSkeleton(false);

            const emptyState = document.getElementById('breakdownEmptyState');
            const resultContainer = document.getElementById('breakdownResultContainer');
            if (emptyState) emptyState.style.display = 'block';
            if (resultContainer) resultContainer.style.display = 'none';

            const elSummary = document.getElementById('bdFilterSummary');
            if (elSummary) {
                elSummary.textContent = 'Pilih filter yang diinginkan lalu tekan Terapkan filter untuk menampilkan analisis tim';
            }
            const countBadge = document.getElementById('btnAdvBdFilterCount');
            if (countBadge) countBadge.style.display = 'none';
            if (typeof renderActiveFilterChips === 'function') {
                renderActiveFilterChips('bdActiveFilterChips', [], removeBdFilterChip);
            }
        }

        function filterAndRender() {
            hasSearched = true;
            updateDashFilterSummary();
            const fTgl = document.getElementById('filTanggal').value.trim();
            const fBln = document.getElementById('filBulan').value.trim();
            const fThn = document.getElementById('filTahun').value.trim();
            const fUnits = getSelectedUnits('filUnit');
            const fKatL = document.getElementById('filKategoriL').value.trim();
            const fSourceBy = document.getElementById('filSourceBy').value.trim();
            const selStatusSgh = document.getElementById('filStatusSanggahan');
            const fStatusSgh = selStatusSgh ? selStatusSgh.value : 'all';
            const sSIAD = document.getElementById('searchSIAD').value.toLowerCase().trim();
            const sAgentName = document.getElementById('searchAgentName').value.toLowerCase().trim();
            const fAgentKatL = document.getElementById('filAgentKategoriL').value.trim();
            const fAgentUnit = (document.getElementById('filAgentUnit')?.value || '').trim().toUpperCase();

            let maxDay = 31;
            if (fTgl !== "") {
                const parsed = parseInt(fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            }

            let baseFiltered = allRecords.filter(row => {
                let rDate = parseInt(row[0], 10);
                let matchTgl = fTgl === "" || (!isNaN(rDate) && rDate >= 1 && rDate <= maxDay);
                let matchBln = fBln === "" || String(row[1]).trim() === fBln;
                let matchThn = fThn === "" || String(row[2]).trim() === fThn;
                let matchUnit = fUnits.length === 0 || fUnits.includes(String(row[9]).trim().toUpperCase());
                let matchKatL = fKatL === "" || String(row[11]).trim().toUpperCase() === fKatL.toUpperCase();
                let matchSourceBy = fSourceBy === "" || String(row[15]).trim() === fSourceBy;
                let matchSIAD = sSIAD === "" || (row[5] != null && String(row[5]).toLowerCase().includes(sSIAD));
                return matchTgl && matchBln && matchThn && matchUnit && matchKatL && matchSourceBy && matchSIAD;
            });

            let filtered = baseFiltered.filter(row => {
                if (fStatusSgh === 'net' && isSanggahanDiterima(row)) return false;
                if (fStatusSgh === 'only_sanggahan' && !isSanggahanDiterima(row)) return false;
                return true;
            });

            let filteredForAgentBase = baseFiltered.filter(row => {
                let matchKatL = fAgentKatL === "" || String(row[11]).trim().toUpperCase() === fAgentKatL.toUpperCase();
                let matchUnitAg = fAgentUnit === "" || String(row[9] || '').trim().toUpperCase() === fAgentUnit;
                let matchAgentName = sAgentName === "" || (row[6] != null && String(row[6]).toLowerCase().includes(sAgentName));
                return matchKatL && matchUnitAg && matchAgentName;
            });

            let filteredForAgentTable = filtered.filter(row => {
                let matchKatL = fAgentKatL === "" || String(row[11]).trim().toUpperCase() === fAgentKatL.toUpperCase();
                let matchUnitAg = fAgentUnit === "" || String(row[9] || '').trim().toUpperCase() === fAgentUnit;
                let matchAgentName = sAgentName === "" || (row[6] != null && String(row[6]).toLowerCase().includes(sAgentName));
                return matchKatL && matchUnitAg && matchAgentName;
            });

            currentFilteredRecords = filteredForAgentTable;

            calculateKPI(filtered, baseFiltered);
            renderCharts(filtered, baseFiltered);
            renderAllAgents(filteredForAgentTable, filteredForAgentBase);
            renderVsChart();
            renderSpvVsChart();
            renderTlVsChart();
        }

        function getCategoryTheme(catName) {
            return { icon: 'fa-tag', theme: 'kpi-theme-generic' };
        }

        function filterDashboardByKategori(catName) {
            const sel = document.getElementById('filKategoriL');
            if (sel) {
                const current = String(sel.value || '').trim().toUpperCase();
                const target = String(catName || '').trim().toUpperCase();
                sel.value = (current === target) ? '' : catName;
                handleCariClick();
            }
        }

        // Render Hero Card, 6 KPI Kategori Cards, Donut Interaktif & Daftar Kategori via dashboard-cards.js
        function calculateKPI(data, rawBaseData) {
            if (typeof renderDashboardHeroAndCategories === 'function') {
                renderDashboardHeroAndCategories(data, rawBaseData);
            }
        }

        function destroyChart(chartKey) {
            if (activeCharts[chartKey]) { activeCharts[chartKey].destroy(); }
        }

        function createDailyCategoryChart(canvasId, chartKey, data, categories, timelineSlots, isAllMonths, fBln) {
            destroyChart(chartKey);
            const tk = getMataTokens();
            const meta = typeof getCategoryAccentMeta === 'function' ? getCategoryAccentMeta(categories[0] || '', 0) : { color: tk.maroon };
            const lineColor = meta.color || tk.maroon;

            let filteredRows = data.filter(row => {
                let valL = String(row[11]).toUpperCase().trim();
                return categories.some(cat => valL.includes(cat));
            });

            let dailyCounts = {};
            timelineSlots.forEach(s => dailyCounts[s.key] = 0);
            filteredRows.forEach(row => {
                let rTgl = parseInt(row[0], 10);
                let rBln = String(row[1] || '').trim().toUpperCase();
                let key = isAllMonths ? (rBln + '_' + rTgl) : (fBln.toUpperCase() + '_' + rTgl);
                if (dailyCounts[key] !== undefined) dailyCounts[key]++;
            });

            const series = timelineSlots.map(s => dailyCounts[s.key]);
            const maxVal = Math.max(...series, 0);
            const maxIdx = series.indexOf(maxVal);
            const avgVal = series.length > 0 ? series.reduce((a, b) => a + b, 0) / series.length : 0;

            activeCharts[chartKey] = new Chart(document.getElementById(canvasId), {
                type: 'line',
                data: {
                    labels: timelineSlots.map(s => s.label),
                    datasets: [{
                        label: 'Jumlah temuan',
                        data: series,
                        borderColor: lineColor,
                        backgroundColor: (ctx) => typeof createVerticalGradient === 'function'
                            ? createVerticalGradient(ctx.chart.ctx, ctx.chart.chartArea, lineColor, 0.24, 0.01)
                            : 'transparent',
                        fill: true,
                        borderWidth: 2.2,
                        tension: 0.35,
                        pointRadius: (ctx) => ctx.dataIndex === maxIdx && maxVal > 0 ? 4.5 : 2,
                        pointHoverRadius: 5,
                        pointBackgroundColor: lineColor,
                        pointBorderColor: tk.surface,
                        pointBorderWidth: 1.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 20, right: 12 } },
                    plugins: {
                        legend: { display: false },
                        mataAverageLine: {
                            value: avgVal,
                            label: `Rata-rata ${avgVal.toFixed(1).replace('.', ',')}`,
                            color: tk.avg
                        },
                        datalabels: {
                            display: (ctx) => ctx.dataIndex === maxIdx && maxVal > 0,
                            align: 'top',
                            anchor: 'end',
                            offset: 4,
                            color: lineColor,
                            font: { family: tk.font, weight: '600', size: 11 },
                            formatter: (v) => `Puncak: ${v}`
                        },
                        tooltip: {
                            callbacks: {
                                title: function (ctx) {
                                    const idx = ctx[0].dataIndex;
                                    const s = timelineSlots[idx];
                                    return isAllMonths ? `Tanggal ${s.label}` : `Tanggal ${s.tgl} ${fBln}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: { color: tk.muted, font: { family: tk.font, size: 10 }, precision: 0 },
                            grid: { color: tk.grid, drawBorder: false },
                            border: { display: false },
                            beginAtZero: true
                        },
                        x: {
                            ticks: {
                                color: tk.muted,
                                font: { family: tk.font, size: timelineSlots.length > 40 ? 9 : 9.5 },
                                maxRotation: timelineSlots.length > 40 ? 40 : 0,
                                minRotation: 0,
                                autoSkip: timelineSlots.length > 40,
                                maxTicksLimit: timelineSlots.length > 40 ? 12 : 40
                            },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
        }

        function renderMonthlyChart(data) {
            if (typeof renderMonthlyOrUnitChart === 'function') {
                renderMonthlyOrUnitChart(data);
            }
        }

        function renderCharts(data, rawBaseData) {
            const tk = getMataTokens();
            Chart.defaults.font.family = tk.font;
            renderMonthlyChart(data);

            const fTgl = (document.getElementById('filTanggal')?.value || '').trim();
            const fBln = document.getElementById('filBulan').value.trim();
            const fStatusSgh = (document.getElementById('filStatusSanggahan')?.value || 'all').trim();

            let timelineSlots = [];
            const isAllMonths = (fBln === "");

            if (isAllMonths) {
                let mapSlots = {};
                const sourceForTimeline = (rawBaseData && rawBaseData.length > 0) ? rawBaseData : data;
                sourceForTimeline.forEach(row => {
                    let rTgl = String(row[0] || '').trim();
                    let rBln = String(row[1] || '').trim().toUpperCase();
                    if (!rTgl || !rBln) return;
                    let numTgl = parseInt(rTgl, 10);
                    if (isNaN(numTgl)) return;

                    let key = rBln + '_' + numTgl;
                    if (!mapSlots[key]) {
                        mapSlots[key] = {
                            key: key,
                            bln: rBln,
                            tgl: numTgl,
                            monthOrder: urutanBulanIndo[rBln] || 99,
                            label: `${numTgl} ${singkatanBulanIndo[rBln] || rBln}`
                        };
                    }
                });

                timelineSlots = Object.values(mapSlots).sort((a, b) => {
                    if (a.monthOrder !== b.monthOrder) return a.monthOrder - b.monthOrder;
                    return a.tgl - b.tgl;
                });

                if (timelineSlots.length === 0) {
                    timelineSlots = Array.from({ length: 31 }, (_, i) => ({
                        key: 'TGL_' + (i + 1),
                        bln: '',
                        tgl: i + 1,
                        monthOrder: 0,
                        label: String(i + 1)
                    }));
                }
            } else {
                let dates = [];
                if (fTgl !== "") {
                    const parsed = parseInt(fTgl, 10);
                    const maxD = (!isNaN(parsed) && parsed >= 1 && parsed <= 31) ? parsed : 31;
                    dates = Array.from({ length: maxD }, (_, i) => i + 1);
                } else {
                    dates = [...new Set(data.map(row => parseInt(row[0], 10)).filter(d => !isNaN(d)))].sort((a, b) => a - b);
                    if (dates.length === 0) {
                        dates = Array.from({ length: 31 }, (_, i) => i + 1);
                    }
                }
                timelineSlots = dates.map(d => ({
                    key: fBln.toUpperCase() + '_' + d,
                    bln: fBln.toUpperCase(),
                    tgl: d,
                    monthOrder: urutanBulanIndo[fBln.toUpperCase()] || 0,
                    label: String(d)
                }));
            }

            if (typeof renderDailySmoothAreaChart === 'function') {
                renderDailySmoothAreaChart(data, rawBaseData, timelineSlots, isAllMonths, fBln, fStatusSgh);
            }

            // 2. GRAFIK LINE KATEGORI AKTIF (hanya kategori berisi > 0, seragam warna maroon)
            const catSlots = [
                { canvasId: 'chartMandatory', chartKey: 'catMandatory', titleId: 'titleChartCat1', btnId: 'btnDownloadCat1', boxId: 'boxChartCat1' },
                { canvasId: 'chartKip', chartKey: 'catKip', titleId: 'titleChartCat2', btnId: 'btnDownloadCat2', boxId: 'boxChartCat2' },
                { canvasId: 'chartNoEscalate', chartKey: 'catNoEscalate', titleId: 'titleChartCat3', btnId: 'btnDownloadCat3', boxId: 'boxChartCat3' },
                { canvasId: 'chartDummy', chartKey: 'catDummy', titleId: 'titleChartCat4', btnId: 'btnDownloadCat4', boxId: 'boxChartCat4' },
                { canvasId: 'chartDouble', chartKey: 'catDouble', titleId: 'titleChartCat5', btnId: 'btnDownloadCat5', boxId: 'boxChartCat5' },
                { canvasId: 'chartSalahTujuan', chartKey: 'catSalahTujuan', titleId: 'titleChartCat6', btnId: 'btnDownloadCat6', boxId: 'boxChartCat6' }
            ];

            let activeTargetCats = [];
            if (currentDomain === 'fixed') {
                activeTargetCats = [
                    { label: 'Mandatory ticket', keys: ['MANDATORY TICKET'] },
                    { label: 'KIP tidak sesuai', keys: ['KIP TIDAK SESUAI'] },
                    { label: 'Case tidak perlu dieskalasi', keys: ['CASE TIDAK PERLU DIESKALASI'] },
                    { label: 'Penggunaan nomer dummy', keys: ['PENGGUNAAN NOMER DUMMY', 'NOMER DUMMY'] },
                    { label: 'Double ticket', keys: ['DOUBLE TICKET'] },
                    { label: 'Salah tujuan', keys: ['SALAH TUJUAN'] }
                ];
            } else {
                const mobFreq = {};
                allRecords.forEach(r => {
                    const kt = String(r[11] || '').trim();
                    if (kt) mobFreq[kt] = (mobFreq[kt] || 0) + 1;
                });
                const sortedMob = Object.keys(mobFreq).sort((a, b) => mobFreq[b] - mobFreq[a]);
                activeTargetCats = sortedMob.slice(0, 6).map(cName => ({
                    label: formatCategoryDisplay(cName),
                    keys: [cName.toUpperCase()]
                }));
            }

            // Saring hanya kategori yang punya bentuk bermakna (>= 5 temuan) agar grafik tidak datar/kosong
            const populatedCats = activeTargetCats.filter(target => {
                let count = 0;
                data.forEach(row => {
                    let valL = String(row[11] || '').toUpperCase().trim();
                    if (target.keys.some(k => valL.includes(k))) count++;
                });
                return count >= 5;
            });

            const catSec = document.getElementById('categoryTrendSection');
            if (catSec) catSec.style.display = populatedCats.length > 0 ? 'block' : 'none';

            catSlots.forEach((slot, idx) => {
                const boxEl = document.getElementById(slot.boxId);
                const titleEl = document.getElementById(slot.titleId);
                const btnEl = document.getElementById(slot.btnId);

                if (idx < populatedCats.length) {
                    if (boxEl) boxEl.style.display = 'block';
                    const target = populatedCats[idx];
                    if (titleEl) titleEl.textContent = target.label;
                    if (btnEl) {
                        const safeSlug = target.label.replace(/[^a-zA-Z0-9]/g, '_');
                        btnEl.setAttribute('onclick', `downloadChartPng('${slot.chartKey}', 'Trend_${safeSlug}')`);
                    }
                    createDailyCategoryChart(slot.canvasId, slot.chartKey, data, target.keys, timelineSlots, isAllMonths, fBln);
                } else {
                    destroyChart(slot.chartKey);
                    if (boxEl) boxEl.style.display = 'none';
                }
            });

            // 3. Temuan per SPV (Batang horizontal, warna maroon, label langsung, garis rata-rata)
            destroyChart('spv');
            let countSPV = {};
            data.forEach(row => { if (row[8]) countSPV[row[8]] = (countSPV[row[8]] || 0) + 1; });
            let sortedSPV = Object.entries(countSPV).sort((a, b) => b[1] - a[1]).slice(0, 10);
            const spvValues = sortedSPV.map(x => x[1]);
            const avgSpv = spvValues.length > 0 ? spvValues.reduce((a, b) => a + b, 0) / spvValues.length : 0;

            activeCharts['spv'] = new Chart(document.getElementById('chartSPV'), {
                type: 'bar',
                data: {
                    labels: sortedSPV.map(x => x[0]),
                    datasets: [{
                        label: 'Temuan',
                        data: spvValues,
                        backgroundColor: tk.badSolid,
                        borderRadius: 4,
                        borderSkipped: false,
                        maxBarThickness: 22
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { right: 44, top: 20 } },
                    plugins: {
                        legend: { display: false },
                        mataAverageLine: { value: avgSpv, label: `Rata-rata ${avgSpv.toFixed(1).replace('.', ',')}`, color: tk.avg },
                        datalabels: {
                            display: true,
                            anchor: 'end',
                            align: 'right',
                            offset: 4,
                            color: tk.ink,
                            font: { family: tk.font, weight: '600', size: 11 },
                            formatter: (v) => v.toLocaleString('id-ID')
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: tk.muted, font: { family: tk.font, size: 10 }, precision: 0 },
                            grid: { color: tk.grid, drawBorder: false },
                            border: { display: false },
                            beginAtZero: true
                        },
                        y: {
                            ticks: { color: tk.ink, font: { family: tk.font, size: 11 } },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });

            // 4. Temuan per TL (Batang horizontal, warna maroon, label langsung, garis rata-rata)
            destroyChart('tl');
            let countTL = {};
            data.forEach(row => { if (row[7]) countTL[row[7]] = (countTL[row[7]] || 0) + 1; });
            let sortedTL = Object.entries(countTL).sort((a, b) => b[1] - a[1]).slice(0, 10);
            const tlValues = sortedTL.map(x => x[1]);
            const avgTl = tlValues.length > 0 ? tlValues.reduce((a, b) => a + b, 0) / tlValues.length : 0;

            activeCharts['tl'] = new Chart(document.getElementById('chartTL'), {
                type: 'bar',
                data: {
                    labels: sortedTL.map(x => x[0]),
                    datasets: [{
                        label: 'Temuan',
                        data: tlValues,
                        backgroundColor: tk.badSolid,
                        borderRadius: 4,
                        borderSkipped: false,
                        maxBarThickness: 22
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { right: 44, top: 20 } },
                    plugins: {
                        legend: { display: false },
                        mataAverageLine: { value: avgTl, label: `Rata-rata ${avgTl.toFixed(1).replace('.', ',')}`, color: tk.avg },
                        datalabels: {
                            display: true,
                            anchor: 'end',
                            align: 'right',
                            offset: 4,
                            color: tk.ink,
                            font: { family: tk.font, weight: '600', size: 11 },
                            formatter: (v) => v.toLocaleString('id-ID')
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: tk.muted, font: { family: tk.font, size: 10 }, precision: 0 },
                            grid: { color: tk.grid, drawBorder: false },
                            border: { display: false },
                            beginAtZero: true
                        },
                        y: {
                            ticks: { color: tk.ink, font: { family: tk.font, size: 11 } },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
        }

        // Helper grafik perbandingan 2 bulan (bulan sebelumnya = abu netral, bulan ini = maroon, tanpa legenda kotak)
        function renderDualMonthComparisonChart(canvasId, chartKey, dates, beforeLabel, beforeArr, afterLabel, afterArr) {
            destroyChart(chartKey);
            const tk = getMataTokens();
            const maxB = Math.max(...beforeArr, 0);
            const idxMaxB = beforeArr.indexOf(maxB);
            const maxA = Math.max(...afterArr, 0);
            const idxMaxA = afterArr.indexOf(maxA);
            const allCombined = beforeArr.concat(afterArr);
            const avgCombined = allCombined.length > 0 ? allCombined.reduce((a, b) => a + b, 0) / allCombined.length : 0;

            activeCharts[chartKey] = new Chart(document.getElementById(canvasId), {
                type: 'bar',
                data: {
                    labels: dates,
                    datasets: [
                        {
                            label: beforeLabel,
                            data: beforeArr,
                            backgroundColor: tk.compare,
                            borderRadius: { topLeft: 3, topRight: 3 },
                            borderSkipped: false,
                            maxBarThickness: 16
                        },
                        {
                            label: afterLabel,
                            data: afterArr,
                            backgroundColor: tk.maroon || tk.badSolid,
                            borderRadius: { topLeft: 3, topRight: 3 },
                            borderSkipped: false,
                            maxBarThickness: 16
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 22 } },
                    plugins: {
                        legend: { display: false },
                        mataAverageLine: {
                            value: avgCombined,
                            label: `Rata-rata ${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(avgCombined)}`,
                            color: tk.avg
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ` ${ctx.dataset.label}: ${Number(ctx.parsed.y || 0).toLocaleString('id-ID')} tiket`
                            }
                        },
                        datalabels: {
                            display: (ctx) => {
                                if (ctx.datasetIndex === 0) return ctx.dataIndex === idxMaxB && maxB > 0;
                                return ctx.dataIndex === idxMaxA && maxA > 0;
                            },
                            formatter: (v) => Number(v || 0).toLocaleString('id-ID'),
                            anchor: 'end',
                            align: 'top',
                            offset: 2,
                            color: (ctx) => ctx.datasetIndex === 1 ? tk.bad : tk.muted,
                            font: { family: tk.font, weight: '600', size: 10 }
                        }
                    },
                    scales: {
                        y: {
                            ticks: { color: tk.muted, font: { family: tk.font, size: 10 }, precision: 0 },
                            grid: { color: tk.grid, drawBorder: false },
                            border: { display: false },
                            beginAtZero: true
                        },
                        x: {
                            ticks: { color: tk.muted, font: { family: tk.font, size: 10 } },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
        }

        function renderVsChart() {
            const vsSec = document.getElementById('vsComparisonSection');
            if (vsSec) vsSec.style.display = 'block';
            const vsBefore = document.getElementById('vsBulanBefore').value.trim();
            const vsAfter = document.getElementById('vsBulanAfter').value.trim();
            const vsFilterL = document.getElementById('vsFilterKolomL').value.trim().toUpperCase();
            const activeUnits = getSelectedUnits('filUnit');
            const selStatusSgh = document.getElementById('filStatusSanggahan');
            const fStatusSgh = selStatusSgh ? selStatusSgh.value : 'all';

            const vsKeyB = document.getElementById('vsKeyBeforeLabel');
            const vsKeyA = document.getElementById('vsKeyAfterLabel');
            if (vsKeyB) vsKeyB.textContent = vsBefore || 'Bulan awal';
            if (vsKeyA) vsKeyA.textContent = vsAfter || 'Bulan pembanding';

            const fTgl = (document.getElementById('filTanggal')?.value || '').trim();
            let maxDay = 31;
            if (fTgl !== "") {
                const parsed = parseInt(fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            }

            let dates1to31 = Array.from({ length: maxDay }, (_, i) => String(i + 1));
            let countsBefore = {}, countsAfter = {};
            dates1to31.forEach(d => { countsBefore[d] = 0; countsAfter[d] = 0; });

            allRecords.forEach(row => {
                let rowBln = String(row[1]).trim();
                let rowUnit = String(row[9]).trim().toUpperCase();
                let rowL = String(row[11]).trim().toUpperCase();
                let rowTgl = String(row[0]).trim();

                let rDate = parseInt(rowTgl, 10);
                if (!isNaN(rDate) && rDate > maxDay) return;
                if (fStatusSgh === 'net' && isSanggahanDiterima(row)) return;
                if (fStatusSgh === 'only_sanggahan' && !isSanggahanDiterima(row)) return;

                let matchUnit = (activeUnits.length === 0 || activeUnits.includes(rowUnit));
                let matchL = (vsFilterL === "" || rowL === vsFilterL);

                if (matchUnit && matchL) {
                    if (rowBln === vsBefore && countsBefore[rowTgl] !== undefined) countsBefore[rowTgl]++;
                    if (rowBln === vsAfter && countsAfter[rowTgl] !== undefined) countsAfter[rowTgl]++;
                }
            });

            renderDualMonthComparisonChart(
                'chartComparisonVs',
                'comparisonVs',
                dates1to31,
                vsBefore || 'Bulan awal',
                dates1to31.map(d => countsBefore[d]),
                vsAfter || 'Bulan pembanding',
                dates1to31.map(d => countsAfter[d])
            );
        }

        function populateSpvTlVsFilters() {
            const populatedMonths = sortBulanIndo([...new Set((allRecords || []).map(r => String(r[1] || '').trim()).filter(Boolean))]);
            const targetList = populatedMonths.length >= 2 ? populatedMonths : bulanTerurutGlobal;
            const fillMonthPair = (idBefore, idAfter) => {
                const selBefore = document.getElementById(idBefore);
                const selAfter = document.getElementById(idAfter);
                selBefore.innerHTML = "";
                selAfter.innerHTML = "";
                bulanTerurutGlobal.forEach((val) => {
                    if (val && val.toString().trim() !== "") {
                        selBefore.options[selBefore.options.length] = new Option(val, val);
                        selAfter.options[selAfter.options.length] = new Option(val, val);
                    }
                });
                if (targetList.length >= 2) {
                    selBefore.value = targetList[targetList.length - 2];
                    selAfter.value = targetList[targetList.length - 1];
                } else if (targetList.length === 1) {
                    selBefore.value = targetList[0];
                    selAfter.value = targetList[0];
                }
            };
            fillMonthPair('vsSpvBulanBefore', 'vsSpvBulanAfter');
            fillMonthPair('vsTlBulanBefore', 'vsTlBulanAfter');

            const listSPV = [...new Set(allRecords.map(row => row[8]).filter(x => x && x.toString().trim() !== ""))]
                .sort((a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' }));
            const listTL = [...new Set(allRecords.map(row => row[7]).filter(x => x && x.toString().trim() !== ""))]
                .sort((a, b) => String(a).localeCompare(String(b), undefined, { numeric: true, sensitivity: 'base' }));

            const selSpvNama = document.getElementById('vsSpvNama');
            selSpvNama.innerHTML = '<option value="">Semua supervisor</option>';
            listSPV.forEach(val => { selSpvNama.options[selSpvNama.options.length] = new Option(val, val); });

            const selTlNama = document.getElementById('vsTlNama');
            selTlNama.innerHTML = '<option value="">Semua team leader</option>';
            listTL.forEach(val => { selTlNama.options[selTlNama.options.length] = new Option(val, val); });

            const listL = [...new Set(allRecords.map(row => row[11]).filter(x => x && x.toString().trim() !== ""))].sort();
            const selSpvL = document.getElementById('vsSpvKolomL');
            const selTlL = document.getElementById('vsTlKolomL');
            selSpvL.innerHTML = '<option value="">Semua kategori</option>';
            selTlL.innerHTML = '<option value="">Semua kategori</option>';
            listL.forEach(val => {
                selSpvL.options[selSpvL.options.length] = new Option(val, val);
                selTlL.options[selTlL.options.length] = new Option(val, val);
            });
        }

        function renderSpvVsChart() {
            const spvVsSec = document.getElementById('spvVsSection');
            if (spvVsSec) spvVsSec.style.display = 'block';
            const vsBefore = document.getElementById('vsSpvBulanBefore').value.trim();
            const vsAfter = document.getElementById('vsSpvBulanAfter').value.trim();
            const spvKeyB = document.getElementById('spvVsKeyBeforeLabel');
            const spvKeyA = document.getElementById('spvVsKeyAfterLabel');
            if (spvKeyB) spvKeyB.textContent = vsBefore || 'Bulan awal';
            if (spvKeyA) spvKeyA.textContent = vsAfter || 'Bulan pembanding';
            const namaSpv = document.getElementById('vsSpvNama').value.trim().toUpperCase();
            const filterL = document.getElementById('vsSpvKolomL').value.trim().toUpperCase();
            const selStatusSgh = document.getElementById('filStatusSanggahan');
            const fStatusSgh = selStatusSgh ? selStatusSgh.value : 'all';

            const fTgl = (document.getElementById('filTanggal')?.value || '').trim();
            let maxDay = 31;
            if (fTgl !== "") {
                const parsed = parseInt(fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            }

            let dates1to31 = Array.from({ length: maxDay }, (_, i) => String(i + 1));
            let countsBefore = {}, countsAfter = {};
            dates1to31.forEach(d => { countsBefore[d] = 0; countsAfter[d] = 0; });

            allRecords.forEach(row => {
                let rowBln = String(row[1]).trim();
                let rowSpv = String(row[8]).trim().toUpperCase();
                let rowL = String(row[11]).trim().toUpperCase();
                let rowTgl = String(row[0]).trim();

                let rDate = parseInt(rowTgl, 10);
                if (!isNaN(rDate) && rDate > maxDay) return;
                if (fStatusSgh === 'net' && isSanggahanDiterima(row)) return;
                if (fStatusSgh === 'only_sanggahan' && !isSanggahanDiterima(row)) return;

                let matchSpv = (namaSpv === "" || rowSpv === namaSpv);
                let matchL = (filterL === "" || rowL === filterL);
                if (matchSpv && matchL) {
                    if (rowBln === vsBefore && countsBefore[rowTgl] !== undefined) countsBefore[rowTgl]++;
                    if (rowBln === vsAfter && countsAfter[rowTgl] !== undefined) countsAfter[rowTgl]++;
                }
            });

            renderDualMonthComparisonChart(
                'chartSpvVs',
                'spvVs',
                dates1to31,
                vsBefore || 'Bulan awal',
                dates1to31.map(d => countsBefore[d]),
                vsAfter || 'Bulan pembanding',
                dates1to31.map(d => countsAfter[d])
            );
        }

        function renderTlVsChart() {
            const tlVsSec = document.getElementById('tlVsSection');
            if (tlVsSec) tlVsSec.style.display = 'block';
            const vsBefore = document.getElementById('vsTlBulanBefore').value.trim();
            const vsAfter = document.getElementById('vsTlBulanAfter').value.trim();
            const tlKeyB = document.getElementById('tlVsKeyBeforeLabel');
            const tlKeyA = document.getElementById('tlVsKeyAfterLabel');
            if (tlKeyB) tlKeyB.textContent = vsBefore || 'Bulan awal';
            if (tlKeyA) tlKeyA.textContent = vsAfter || 'Bulan pembanding';
            const namaTl = document.getElementById('vsTlNama').value.trim().toUpperCase();
            const filterL = document.getElementById('vsTlKolomL').value.trim().toUpperCase();
            const selStatusSgh = document.getElementById('filStatusSanggahan');
            const fStatusSgh = selStatusSgh ? selStatusSgh.value : 'all';

            const fTgl = (document.getElementById('filTanggal')?.value || '').trim();
            let maxDay = 31;
            if (fTgl !== "") {
                const parsed = parseInt(fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            }

            let dates1to31 = Array.from({ length: maxDay }, (_, i) => String(i + 1));
            let countsBefore = {}, countsAfter = {};
            dates1to31.forEach(d => { countsBefore[d] = 0; countsAfter[d] = 0; });

            allRecords.forEach(row => {
                let rowBln = String(row[1]).trim();
                let rowTl = String(row[7]).trim().toUpperCase();
                let rowL = String(row[11]).trim().toUpperCase();
                let rowTgl = String(row[0]).trim();

                let rDate = parseInt(rowTgl, 10);
                if (!isNaN(rDate) && rDate > maxDay) return;
                if (fStatusSgh === 'net' && isSanggahanDiterima(row)) return;
                if (fStatusSgh === 'only_sanggahan' && !isSanggahanDiterima(row)) return;

                let matchTl = (namaTl === "" || rowTl === namaTl);
                let matchL = (filterL === "" || rowL === filterL);
                if (matchTl && matchL) {
                    if (rowBln === vsBefore && countsBefore[rowTgl] !== undefined) countsBefore[rowTgl]++;
                    if (rowBln === vsAfter && countsAfter[rowTgl] !== undefined) countsAfter[rowTgl]++;
                }
            });

            renderDualMonthComparisonChart(
                'chartTlVs',
                'tlVs',
                dates1to31,
                vsBefore || 'Bulan awal',
                dates1to31.map(d => countsBefore[d]),
                vsAfter || 'Bulan pembanding',
                dates1to31.map(d => countsAfter[d])
            );
        }

        function renderAllAgents(data, rawBaseAgentData) {
            if (typeof renderPaginatedAgentTable === 'function') {
                renderPaginatedAgentTable(data, rawBaseAgentData);
            }
        }

        function showAgentPopupDetail(agentName) {
            document.getElementById('modalAgentTitle').innerText = "Detail Temuan Bad Ticket: " + agentName;

            let matchedDetails = currentFilteredRecords.filter(row => String(row[6]).trim() === agentName);
            document.getElementById('modalTotalCount').innerText = "Total: " + matchedDetails.length + " tiket";
            let tbody = document.getElementById('modalTableBody');
            tbody.innerHTML = "";

            matchedDetails.forEach(row => {
                const isSgh = isSanggahanDiterima(row);
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="tabular" style="color:var(--muted); white-space:nowrap;">${escapeHtml(row[3]) || '-'}</td>
                    <td class="tabular" style="color:var(--muted);">${escapeHtml(row[5]) || '-'}</td>
                    <td style="font-weight:500;">${escapeHtml(row[6]) || '-'}</td>
                    <td style="color:var(--muted);">${escapeHtml(row[7]) || '-'}</td>
                    <td style="color:var(--muted);">${escapeHtml(row[8]) || '-'}</td>
                    <td style="color:var(--muted);">${escapeHtml(row[9]) || '-'}</td>
                    <td class="tabular" style="font-weight:500; white-space:nowrap;">${escapeHtml(row[4]) || '-'}</td>
                    <td>${escapeHtml(row[10]) || '-'}</td>
                    <td style="color:var(--bad); font-weight:500;">${escapeHtml(formatCategoryDisplay(row[11] || '-'))}</td>
                    <td class="col-detil-m">${escapeHtml(row[12]) || '-'}</td>
                    <td class="col-notes-n" style="color:var(--muted);">${escapeHtml(maskNotesKolomN(row[13])) || '-'}</td>
                    <td>${isSgh ? '<span class="bd-status-ok">Sanggahan diterima</span>' : '<span style="color:var(--muted);">' + (escapeHtml(row[14]) || '-') + '</span>'}</td>
                    <td style="color:var(--muted);">${escapeHtml(row[15]) || '-'}</td>
                `;
                tbody.appendChild(tr);
            });

            // Terapkan dulu pakai nilai cache yang ada sekarang (supaya tidak ada "flash" kolom
            // salah sesaat), LALU segera ambil ulang nilai TERBARU langsung dari server --
            // ini menghilangkan race condition kalau loadColumnVisibilitySettings() saat login
            // belum sempat selesai ketika modal ini dibuka (mis. langsung diklik habis login).
            applyAgentDetailColumnVisibility();
            google.script.run
                .withSuccessHandler(function (res) {
                    if (res && res.success) {
                        globalHideDetilForUser = !!res.hideDetilForUser;
                        globalHideNotesForUser = !!res.hideNotesForUser;
                    }
                    applyAgentDetailColumnVisibility();
                })
                .withFailureHandler(function () {
                    // Gagal fetch -> tetap pakai nilai cache yang sudah diterapkan di atas
                })
                .getColumnVisibilitySettings(currentUsername);

            agentModalBootstrap.show();
        }

        // Menerapkan class hide-col-detil/hide-col-notes ke tabel modal, dan menyiapkan
        // toolbar toggle (khusus superadmin) sesuai nilai globalHideDetilForUser/globalHideNotesForUser
        // yang sedang berlaku saat ini.
        function applyAgentDetailColumnVisibility() {
            const table = document.getElementById('agentDetailTable');
            if (!table) return;
            const isSuperadmin = (currentUserRole === 'superadmin');
            table.classList.toggle('hide-col-detil', !isSuperadmin && globalHideDetilForUser);
            table.classList.toggle('hide-col-notes', !isSuperadmin && globalHideNotesForUser);

            const toggleBar = document.getElementById('modalColumnToggle');
            if (toggleBar) {
                toggleBar.style.display = isSuperadmin ? 'flex' : 'none';
                if (isSuperadmin) {
                    document.getElementById('toggleHideDetil').checked = globalHideDetilForUser;
                    document.getElementById('toggleHideNotes').checked = globalHideNotesForUser;
                    document.getElementById('columnToggleSaveStatus').innerText = '';
                }
            }
        }

        // Pengaturan visibilitas kolom GLOBAL (permanen, tersimpan di server via Script Properties).
        // Dimuat sekali setelah login (lihat loadColumnVisibilitySettings), lalu dipakai setiap
        // kali modal detail agent dibuka -- BUKAN preferensi pribadi/sesi, tapi kebijakan sistem

        let globalHideDetilForUser = false;
        let globalHideNotesForUser = false;

        function loadColumnVisibilitySettings() {
            google.script.run.withSuccessHandler(function (res) {
                if (res && res.success) {
                    globalHideDetilForUser = !!res.hideDetilForUser;
                    globalHideNotesForUser = !!res.hideNotesForUser;
                }
            }).getColumnVisibilitySettings(currentUsername);
        }

        // Dipanggil saat superadmin mencentang/membuka centang salah satu checkbox --

        function toggleModalColumn() {
            const hideDetil = document.getElementById('toggleHideDetil').checked;
            const hideNotes = document.getElementById('toggleHideNotes').checked;
            const statusEl = document.getElementById('columnToggleSaveStatus');
            statusEl.style.color = '#6B7280';
            statusEl.innerText = 'Menyimpan...';

            google.script.run
                .withSuccessHandler(function (res) {
                    if (res && res.success) {
                        globalHideDetilForUser = hideDetil;
                        globalHideNotesForUser = hideNotes;
                        statusEl.style.color = '#10B981';
                        statusEl.innerText = 'âœ“ Tersimpan';
                        setTimeout(() => { statusEl.innerText = ''; }, 2500);
                    } else {
                        // Gagal simpan -> kembalikan checkbox ke posisi semula
                        document.getElementById('toggleHideDetil').checked = globalHideDetilForUser;
                        document.getElementById('toggleHideNotes').checked = globalHideNotesForUser;
                        statusEl.style.color = '#A30030';
                        statusEl.innerText = (res && res.error) ? res.error : 'Gagal menyimpan';
                    }
                })
                .withFailureHandler(function (err) {
                    document.getElementById('toggleHideDetil').checked = globalHideDetilForUser;
                    document.getElementById('toggleHideNotes').checked = globalHideNotesForUser;
                    statusEl.style.color = '#A30030';
                    statusEl.innerText = 'Gagal menyimpan';
                    console.error(err);
                })
                .setColumnVisibilitySettings(currentUsername, hideDetil, hideNotes);
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        // Escape khusus untuk nilai yang disisipkan sebagai ARGUMEN JAVASCRIPT di dalam
        // atribut onclick="...('nilai')". BEDA dengan escapeHtml(): tanda kutip satu (')
        // di sini di-escape jadi \' (backslash-quote, level JS), BUKAN &#039; (entity HTML).
        //
        // Kenapa penting: browser men-decode entity HTML pada atribut SEBELUM kode JS di
        // dalamnya dieksekusi. Jadi &#039; akan berubah balik jadi ' persis sebelum JS
        // membacanya -- yang artinya nama seperti "AHMAD SAFI'I" akan merusak sintaks JS
        // (string ditutup lebih awal) dan tombol onclick jadi tidak berfungsi sama sekali.
        function escapeJsAttr(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/\\/g, '\\\\')
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/'/g, "\\'");
        }

        // ===================== KELOLA AKUN (KHUSUS SUPERADMIN) ===================== //

        // Memuat daftar permintaan akses yang masih pending, ditampilkan sebagai card
        // di halaman Kelola Akun + badge notifikasi di sidebar
        function loadPendingRequests() {
            google.script.run.withSuccessHandler(function (res) {
                const card = document.getElementById('pendingRequestsCard');
                const tbody = document.getElementById('pendingRequestsTable');
                const badge = document.getElementById('pendingBadge');

                const reqs = (res && res.success && Array.isArray(res.requests)) ? res.requests : [];
                if (reqs.length === 0) {
                    if (card) card.style.display = 'none';
                    if (badge) badge.style.display = 'none';
                    if (tbody) tbody.innerHTML = '';
                    return;
                }

                if (card) card.style.display = 'block';
                if (badge) {
                    badge.innerText = reqs.length;
                    badge.style.display = '';
                }

                tbody.innerHTML = reqs.map((r, idx) => {
                  const reqUser = String(r.username || r.csdm || r.id || '').trim();
                  const reqNama = String(r.nama || '').trim();
                  return `
          <tr>
            <td class="text-center"><span class="badge badge-solid-gray px-2 py-2">${idx + 1}</span></td>
            <td><span class="agent-name-style">${escapeHtml(reqUser)}</span></td>
            <td><span class="unit-name-style">${escapeHtml(reqNama) || '-'}</span></td>
            <td class="text-center">
              <button type="button" class="btn-download-chart me-1" style="background:#DCFCE7; border-color:#86EFAC; color:#15803D;" onclick="approveAccessRequest('${escapeJsAttr(reqUser)}')">
                <i class="fa-solid fa-check me-1"></i>Approve
              </button>
              <button type="button" class="btn-download-chart" style="background:#FEE2E2; border-color:#FCA5A5; color:#BE123C;" onclick="rejectAccessRequest('${escapeJsAttr(reqUser)}')">
                <i class="fa-solid fa-xmark me-1"></i>Decline
              </button>
            </td>
          </tr>
        `;
                }).join('');
            }).getPendingRequests(currentUsername);
        }

        function approveAccessRequest(username) {
            if (!confirm('Setujui (Approve) permintaan akses dari "' + username + '"?')) return;
            google.script.run.withSuccessHandler(function (res) {
                if (res && res.success) {
                    showAdminToast(`Permintaan akses "${username}" berhasil disetujui!`);
                    loadPendingRequests();
                    loadUserManagementTable();
                } else {
                    alert((res && res.error) ? res.error : 'Gagal menyetujui permintaan.');
                }
            }).withFailureHandler(function (err) {
                alert('Terjadi kesalahan sistem, coba lagi.');
                console.error(err);
            }).approveUser(currentUsername, username);
        }

        // Menyetujui SEMUA permintaan akses yang masih pending sekaligus, dalam satu klik
        function approveAllAccessRequests() {
            if (!confirm('Setujui SEMUA permintaan akses yang menunggu? Tindakan ini tidak bisa dibatalkan.')) return;
            google.script.run.withSuccessHandler(function (res) {
                if (res && res.success) {
                    showAdminToast('Semua permintaan akses yang menunggu berhasil disetujui!');
                    loadPendingRequests();
                    loadUserManagementTable();
                } else {
                    alert((res && res.error) ? res.error : 'Gagal menyetujui semua permintaan.');
                }
            }).withFailureHandler(function (err) {
                alert('Terjadi kesalahan sistem, coba lagi.');
                console.error(err);
            }).approveAllPendingUsers(currentUsername);
        }

        function rejectAccessRequest(username) {
            if (!confirm('Tolak (Decline) permintaan akses dari "' + username + '"? Permintaan akan dihapus.')) return;
            google.script.run.withSuccessHandler(function (res) {
                if (res && res.success) {
                    showAdminToast(`Permintaan akses "${username}" ditolak dan dihapus.`);
                    loadPendingRequests();
                    loadUserManagementTable();
                } else {
                    alert((res && res.error) ? res.error : 'Gagal menolak permintaan.');
                }
            }).withFailureHandler(function (err) {
                alert('Terjadi kesalahan sistem, coba lagi.');
                console.error(err);
            }).rejectUser(currentUsername, username);
        }


        function toggleUserPasswordVisibility(btn) {
            const span = btn.previousElementSibling;
            const icon = btn.querySelector('i');
            const isMasked = span.innerText.includes('\u2022') || span.innerText.includes('â€¢') || span.innerText.includes('•');
            if (isMasked) {
                span.innerText = span.getAttribute('data-pass');
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                span.innerText = '\u2022\u2022\u2022\u2022\u2022\u2022\u2022\u2022';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }


        function showAdminToast(msg, type = 'success') {
            let toast = document.getElementById('adminToastNotification');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'adminToastNotification';
                toast.className = 'admin-toast-notification';
                document.body.appendChild(toast);
            }
            const icon = type === 'success'
                ? '<i class="fa-solid fa-circle-check text-success"></i>'
                : '<i class="fa-solid fa-circle-exclamation text-warning"></i>';
            toast.innerHTML = `${icon} <span>${escapeHtml(msg)}</span>`;
            toast.classList.add('show');
            clearTimeout(window.adminToastTimeout);
            window.adminToastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 3200);
        }

        // Helper format waktu & tanggal log aktivitas
        function formatLogTimestamp(ts) {
            if (!ts) return '-';
            if (typeof ts === 'string' && ts.includes('/') && ts.includes('WIB')) return ts;
            const d = new Date(ts);
            if (isNaN(d.getTime())) return ts;
            const pad = n => String(n).padStart(2, '0');
            const dStr = `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()}`;
            const tStr = `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())} WIB`;
            return `${dStr}  \u2022  ${tStr}`;
        }

        // Penampung data log aktivitas untuk filtering cepat tanpa reload backend
        let allActivityLogs = [];
        let currentFilteredActivityLogs = [];

        // Memuat riwayat aktivitas (login, logout, buka halaman) untuk ditampilkan superadmin
        function loadActivityLogs() {
            const tbody = document.getElementById('activityLogTable');
            tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-muted"><i class="fa-solid fa-circle-notch fa-spin me-2 text-glow-red"></i>Memuat riwayat log aktivitas...</td></tr>`;

            const refreshBtn = document.getElementById('btnRefreshActivityLog');
            const iconRefresh = document.getElementById('iconRefreshLog');
            if (refreshBtn) refreshBtn.disabled = true;
            if (iconRefresh) iconRefresh.classList.add('fa-spin');

            google.script.run.withSuccessHandler(function (res) {
                if (refreshBtn) refreshBtn.disabled = false;
                if (iconRefresh) iconRefresh.classList.remove('fa-spin');

                if (!res || !res.success) {
                    allActivityLogs = [];
                    tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-muted">${escapeHtml((res && res.error) || 'Gagal memuat log aktivitas.')}</td></tr>`;
                    return;
                }
                allActivityLogs = (res.logs || []).filter(log => String(log.username || '').trim().toLowerCase() !== 'superadmin');
                filterActivityLogsTable();
            }).withFailureHandler(function (err) {
                if (refreshBtn) refreshBtn.disabled = false;
                if (iconRefresh) iconRefresh.classList.remove('fa-spin');
                tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-danger">Gagal menghubungi server untuk memuat log.</td></tr>`;
                console.error(err);
            }).getActivityLogs(currentUsername);
        }

        // Filter log aktivitas secara live (berdasarkan kata kunci & dropdown tipe aktivitas)
        function filterActivityLogsTable() {
            const searchEl = document.getElementById('searchActivityLog');
            const typeEl = document.getElementById('filterActivityTypeSelect');
            const term = searchEl ? searchEl.value.toLowerCase().trim() : '';
            const filterType = typeEl ? typeEl.value : 'all';

            const filtered = allActivityLogs.filter(log => {
                const u = String(log.username || '').toLowerCase();
                const n = String(log.nama || '').toLowerCase();
                const a = String(log.activity || '').toLowerCase();
                const t = String(log.timestamp || '').toLowerCase();
                const matchSearch = term === '' || u.includes(term) || n.includes(term) || a.includes(term) || t.includes(term);

                if (!matchSearch) return false;
                if (filterType === 'all') return true;
                if (filterType === 'login') return a === 'login';
                if (filterType === 'logout') return a === 'logout';
                if (filterType === 'page') return a.startsWith('membuka halaman');
                return true;
            });

            currentFilteredActivityLogs = filtered;
            renderActivityLogsRows(filtered);

            const countBadge = document.getElementById('activityLogCountBadge');
            if (countBadge) countBadge.innerText = `${filtered.length} Aktivitas`;
            const countText = document.getElementById('activityFilteredCountText');
            if (countText) countText.innerText = `Menampilkan ${filtered.length} dari ${allActivityLogs.length} entri`;
        }

        function renderActivityLogsRows(list) {
            const tbody = document.getElementById('activityLogTable');
            if (!tbody) return;
            if (list.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-muted"><i class="fa-regular fa-folder-open me-2"></i>Tidak ada aktivitas yang sesuai filter.</td></tr>`;
                return;
            }

            tbody.innerHTML = list.map((log, idx) => {
                const act = String(log.activity || '').trim();
                const actLower = act.toLowerCase();
                let chipHtml = '';

                if (actLower === 'login') {
                    chipHtml = `<span class="badge-log-chip chip-login"><i class="fa-solid fa-arrow-right-to-bracket"></i> Login</span>`;
                } else if (actLower === 'logout') {
                    chipHtml = `<span class="badge-log-chip chip-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</span>`;
                } else if (actLower.startsWith('membuka halaman')) {
                    const pageTitle = act.replace(/^membuka halaman\s*/i, '');
                    chipHtml = `<span class="badge-log-chip chip-page"><i class="fa-regular fa-folder-open"></i> Buka ${escapeHtml(pageTitle)}</span>`;
                } else {
                    chipHtml = `<span class="badge-log-chip chip-other"><i class="fa-solid fa-circle-dot"></i> ${escapeHtml(act)}</span>`;
                }

                const roleBadge = log.role === 'superadmin'
                    ? `<span class="badge-role-superadmin"><i class="fa-solid fa-shield-halved"></i> Superadmin</span>`
                    : `<span class="badge-role-view"><i class="fa-regular fa-user"></i> View</span>`;

                return `
          <tr>
            <td class="text-center"><span class="badge badge-solid-gray px-2 py-1.5">${idx + 1}</span></td>
            <td>
              <div class="fw-bold text-navy">${escapeHtml(log.username)}</div>
              <div class="text-muted small" style="font-size:0.75rem;">${escapeHtml(log.nama) || '-'}</div>
            </td>
            <td>${roleBadge}</td>
            <td>${chipHtml}</td>
            <td><span class="timestamp-badge"><i class="fa-regular fa-clock text-muted"></i> ${formatLogTimestamp(log.timestamp)}</span></td>
          </tr>
        `;
            }).join('');
        }

        function downloadActivityLogsExcel() {
            const listToExport = (currentFilteredActivityLogs && currentFilteredActivityLogs.length > 0)
                ? currentFilteredActivityLogs
                : allActivityLogs;

            if (!listToExport || listToExport.length === 0) {
                alert('Tidak ada data log aktivitas untuk diunduh.');
                return;
            }

            ensureXLSXLibrary(function () {
                const headers = [
                    'No',
                    'Username',
                    'Nama Pengguna',
                    'Role',
                    'Aktivitas',
                    'Waktu & Tanggal'
                ];

                const rows = listToExport.map((log, idx) => [
                    idx + 1,
                    log.username || '',
                    log.nama || '',
                    (String(log.role || '').toLowerCase() === 'superadmin') ? 'Superadmin' : 'View',
                    log.activity || '',
                    log.timestamp || ''
                ]);

                const worksheet = XLSX.utils.aoa_to_sheet([headers, ...rows]);
                worksheet['!cols'] = [
                    { wch: 6 },
                    { wch: 18 },
                    { wch: 25 },
                    { wch: 16 },
                    { wch: 35 },
                    { wch: 26 }
                ];

                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Log Aktivitas');

                const tz = new Date();
                const stamp = `${tz.getFullYear()}${String(tz.getMonth() + 1).padStart(2, '0')}${String(tz.getDate()).padStart(2, '0')}_${String(tz.getHours()).padStart(2, '0')}${String(tz.getMinutes()).padStart(2, '0')}`;
                XLSX.writeFile(workbook, `Log_Aktivitas_${stamp}.xlsx`);
            });
        }

        let allUsersManagementList = [];

        function loadUserManagementTable() {
            const tbody = document.getElementById('userManagementTable');
            tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted"><i class="fa-solid fa-circle-notch fa-spin me-2 text-glow-red"></i>Memuat data akun pengguna...</td></tr>`;

            google.script.run.withSuccessHandler(function (res) {
                if (!res || !res.success) {
                    allUsersManagementList = [];
                    tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted">${escapeHtml((res && res.error) || 'Gagal memuat data akun.')}</td></tr>`;
                    return;
                }
                allUsersManagementList = res.users || [];
                filterUserManagementTable();
            }).getAllUsers(currentUsername);
        }

        // Menyaring tabel Kelola Akun berdasarkan kata kunci & role
        function filterUserManagementTable() {
            const searchEl = document.getElementById('searchUserManagement');
            const roleFilterEl = document.getElementById('filterUserRoleSelect');
            const term = searchEl ? searchEl.value.toLowerCase().trim() : '';
            const roleFilter = roleFilterEl ? roleFilterEl.value : 'all';

            const filtered = allUsersManagementList.filter(u => {
                const uName = String(u.username || '').toLowerCase();
                const nama = String(u.nama || '').toLowerCase();
                const matchSearch = term === '' || uName.includes(term) || nama.includes(term);
                if (!matchSearch) return false;
                if (roleFilter === 'all') return true;
                if (roleFilter === 'superadmin') return u.role === 'superadmin';
                if (roleFilter === 'user') return u.role !== 'superadmin';
                if (roleFilter === 'telegram') return u.role === 'superadmin' || Boolean(u.canSendTelegram);
                return true;
            });

            renderUserManagementRows(filtered);

            const userBadge = document.getElementById('userCountBadge');
            if (userBadge) userBadge.innerText = `Total: ${allUsersManagementList.length} Pengguna`;
            const filteredText = document.getElementById('userFilteredCountText');
            if (filteredText) filteredText.innerText = `Menampilkan ${filtered.length} dari ${allUsersManagementList.length} pengguna`;
        }

        function toggleUserTelegramAccess(username, allowed, checkboxEl) {
            if (currentUserRole !== 'superadmin') return;
            const prev = !allowed;
            if (checkboxEl) checkboxEl.disabled = true;
            const wrap = checkboxEl ? checkboxEl.closest('.tg-access-toggle-wrap') : null;
            const statusEl = wrap ? wrap.querySelector('.tg-access-status') : null;

            google.script.run.withSuccessHandler(function (res) {
                if (checkboxEl) checkboxEl.disabled = false;
                if (res && res.success) {
                    const finalState = Boolean(res.canSendTelegram);
                    const targetObj = allUsersManagementList.find(u => String(u.username).toLowerCase() === String(username).toLowerCase());
                    if (targetObj) targetObj.canSendTelegram = finalState;
                    if (checkboxEl) checkboxEl.checked = finalState;
                    if (statusEl) {
                        statusEl.textContent = finalState ? 'Aktif' : 'Nonaktif';
                        statusEl.classList.toggle('is-on', finalState);
                        statusEl.classList.toggle('is-off', !finalState);
                    }
                    showAdminToast(finalState
                        ? `Akun "${username}" kini diizinkan mengirim laporan Telegram.`
                        : `Izin kirim Telegram untuk akun "${username}" dicabut.`);
                    const roleFilterEl = document.getElementById('filterUserRoleSelect');
                    if (roleFilterEl && roleFilterEl.value === 'telegram') {
                        filterUserManagementTable();
                    }
                } else {
                    if (checkboxEl) checkboxEl.checked = prev;
                    alert((res && res.error) || 'Gagal mengubah izin kirim Telegram.');
                }
            }).withFailureHandler(function (err) {
                if (checkboxEl) {
                    checkboxEl.disabled = false;
                    checkboxEl.checked = prev;
                }
                alert('Terjadi kesalahan sistem saat mengubah izin Telegram.');
                console.error(err);
            }).setUserTelegramAccess(currentUsername, username, allowed);
        }

        // Mengubah role akun secara cepat langsung dari baris tabel Daftar Akun
        function changeUserRoleInline(username, newRole, nama) {
            const userObj = allUsersManagementList.find(u => u.username === username);
            const currentRole = userObj ? userObj.role : 'user';

            if (currentRole === newRole) return;

            // Cegah mengubah superadmin terakhir
            if (currentRole === 'superadmin' && newRole !== 'superadmin') {
                const totalSuperadmin = allUsersManagementList.filter(u => u.role === 'superadmin').length;
                if (totalSuperadmin <= 1) {
                    alert('Tidak bisa mengubah role Superadmin terakhir yang tersisa.');
                    filterUserManagementTable();
                    return;
                }
            }

            const roleLabel = (newRole === 'superadmin') ? 'Superadmin' : 'View (User)';
            const msg = `Ubah role akun "${username}" menjadi "${roleLabel}"?`;

            if (!confirm(msg)) {
                filterUserManagementTable();
                return;
            }

            google.script.run.withSuccessHandler(function (res) {
                if (res && res.success) {
                    showAdminToast(`Role akun "${username}" berhasil diubah menjadi ${roleLabel}!`);
                    loadUserManagementTable();
                } else {
                    alert((res && res.error) || 'Gagal mengubah role pengguna.');
                    filterUserManagementTable();
                }
            }).withFailureHandler(function (err) {
                alert('Terjadi kesalahan sistem saat mengubah role.');
                console.error(err);
                filterUserManagementTable();
            }).updateUser(currentUsername, username, '', newRole, nama || '');
        }

        function renderUserManagementRows(list) {
            const tbody = document.getElementById('userManagementTable');
            if (!tbody) return;
            if (list.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted"><i class="fa-regular fa-user me-2"></i>Tidak ada akun yang sesuai kriteria.</td></tr>`;
                return;
            }

            tbody.innerHTML = list.map((u, idx) => {
                const isSuperadmin = (u.role === 'superadmin');
                const canSendTg = isSuperadmin || Boolean(u.canSendTelegram);
                const roleSelectClass = isSuperadmin ? 'role-superadmin-select' : 'role-user-select';
                const tgCellHtml = isSuperadmin
                    ? `<div class="tg-access-toggle-wrap justify-content-center" title="Superadmin selalu dapat mengirim laporan Telegram">
                         <div class="form-check form-switch m-0">
                           <input class="form-check-input tg-access-switch" type="checkbox" role="switch" checked disabled aria-label="Akses kirim Telegram selalu aktif untuk superadmin">
                         </div>
                         <span class="tg-access-auto-badge">Selalu aktif</span>
                       </div>`
                    : `<div class="tg-access-toggle-wrap justify-content-center">
                         <div class="form-check form-switch m-0">
                           <input class="form-check-input tg-access-switch" type="checkbox" role="switch" ${canSendTg ? 'checked' : ''}
                                  onchange="toggleUserTelegramAccess('${escapeJsAttr(u.username)}', this.checked, this)"
                                  aria-label="Izinkan ${escapeHtml(u.username)} mengirim laporan Telegram">
                         </div>
                         <span class="tg-access-status ${canSendTg ? 'is-on' : 'is-off'}">${canSendTg ? 'Aktif' : 'Nonaktif'}</span>
                       </div>`;

                return `
          <tr>
            <td class="text-center"><span class="badge badge-solid-gray px-2 py-1.5">${idx + 1}</span></td>
            <td>
              <span class="agent-name-style">${escapeHtml(u.username)}</span>
            </td>
            <td>
              <span class="unit-name-style">${escapeHtml(u.nama) || '-'}</span>
            </td>
            <td>
              <span class="d-flex align-items-center gap-2">
                ${u.isHashed 
                  ? `<span class="badge bg-light text-success border px-2 py-1" title="Password di-hash dengan SHA-256 + Salt"><i class="fa-solid fa-shield-halved me-1"></i>Terenkripsi SHA-256</span>`
                  : `<span class="user-pass-mask" data-pass="${escapeHtml(u.password)}" style="font-family:monospace; letter-spacing:2px;">\u2022\u2022\u2022\u2022\u2022\u2022\u2022\u2022</span>
                     <button type="button" class="toggle-password-btn" style="color:#9CA3AF; font-size:0.85rem;" onclick="toggleUserPasswordVisibility(this)" title="Lihat/sembunyikan password">
                       <i class="fa-solid fa-eye"></i>
                     </button>
                     <span class="badge bg-light text-warning border px-1.5 py-0.5" style="font-size:0.68rem;" title="Password masih plain text, akan terenkripsi otomatis saat user login">Legacy</span>`
                }
              </span>
            </td>
            <td>
              <div class="d-inline-flex align-items-center gap-2">
                <select class="form-select form-select-sm role-badge-select ${roleSelectClass}"
                        onchange="changeUserRoleInline('${escapeJsAttr(u.username)}', this.value, '${escapeJsAttr(u.nama)}')"
                        title="Klik untuk mengubah role akun">
                  <option value="user" ${!isSuperadmin ? 'selected' : ''}>View (User)</option>
                  <option value="superadmin" ${isSuperadmin ? 'selected' : ''}>Superadmin</option>
                </select>
              </div>
            </td>
            <td class="text-center">
              ${tgCellHtml}
            </td>
            <td class="text-center">
              <button class="btn-download-chart me-1" onclick="openUserModal('edit', '${escapeJsAttr(u.username)}', '${escapeJsAttr(u.role)}', '${escapeJsAttr(u.nama)}', ${canSendTg ? 'true' : 'false'})" title="Edit Akun">
                <i class="fa-solid fa-pen"></i>
              </button>
              <button class="btn-download-chart" style="background:#FEE2E2; border-color:#FCA5A5; color:#A30030;" onclick="deleteUserAccount('${escapeJsAttr(u.username)}')" title="Hapus Akun">
                <i class="fa-solid fa-trash"></i>
              </button>
            </td>
          </tr>
        `;
            }).join('');
        }

        let userFormPrevTelegramState = false;

        function syncUserFormTelegramToggle() {
            const roleSel = document.getElementById('userFormRole');
            const tgCheck = document.getElementById('userFormCanSendTelegram');
            const tgHelp = document.getElementById('userFormTelegramHelp');
            if (!roleSel || !tgCheck) return;
            const isSuper = roleSel.value === 'superadmin';
            if (isSuper) {
                if (!tgCheck.disabled) userFormPrevTelegramState = tgCheck.checked;
                tgCheck.checked = true;
                tgCheck.disabled = true;
                if (tgHelp) tgHelp.textContent = 'Superadmin selalu memiliki akses preview dan kirim laporan Telegram.';
            } else {
                tgCheck.disabled = false;
                tgCheck.checked = Boolean(userFormPrevTelegramState);
                if (tgHelp) tgHelp.textContent = 'Pengguna ini dapat melihat preview, menyalin, dan mengirim laporan Fixed & Mobile ke Telegram dari dashboard.';
            }
        }

        function openUserModal(mode, username, role, nama, canSendTelegram) {
            userFormMode = mode;
            userFormEditingUsername = username || '';

            document.getElementById('userFormAlert').classList.add('d-none');
            document.getElementById('userFormUsername').value = username || '';
            document.getElementById('userFormUsername').disabled = (mode === 'edit');
            document.getElementById('userFormNama').value = nama || '';
            document.getElementById('userFormPassword').value = '';
            document.getElementById('userFormPasswordLabel').innerText =
                (mode === 'edit') ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password';
            const finalRole = role || 'user';
            document.getElementById('userFormRole').value = finalRole;
            userFormPrevTelegramState = (finalRole === 'superadmin') || Boolean(canSendTelegram);
            const tgCheck = document.getElementById('userFormCanSendTelegram');
            if (tgCheck) {
                tgCheck.disabled = false;
                tgCheck.checked = userFormPrevTelegramState;
            }
            syncUserFormTelegramToggle();
            document.getElementById('userFormModalTitle').innerHTML = (mode === 'edit')
                ? '<i class="fa-solid fa-user-pen me-2"></i>Edit Akun'
                : '<i class="fa-solid fa-user-plus me-2"></i>Tambah Akun';

            const saveBtn = document.getElementById('userFormSaveBtn');
            saveBtn.disabled = false;
            saveBtn.innerText = 'Simpan';

            userFormBootstrap.show();
        }

        function saveUserForm() {
            const uName = document.getElementById('userFormUsername').value.trim();
            const uNama = document.getElementById('userFormNama').value.trim();
            const uPass = document.getElementById('userFormPassword').value.trim();
            const uRole = document.getElementById('userFormRole').value;
            const tgCheck = document.getElementById('userFormCanSendTelegram');
            const uCanTg = (uRole === 'superadmin') || (tgCheck ? Boolean(tgCheck.checked) : false);
            const alertBox = document.getElementById('userFormAlert');
            alertBox.classList.add('d-none');

            if (!uName) {
                alertBox.innerText = 'Username wajib diisi.';
                alertBox.classList.remove('d-none');
                return;
            }
            if (userFormMode === 'add' && !uPass) {
                alertBox.innerText = 'Password wajib diisi untuk akun baru.';
                alertBox.classList.remove('d-none');
                return;
            }

            const saveBtn = document.getElementById('userFormSaveBtn');
            saveBtn.disabled = true;
            saveBtn.innerText = 'Menyimpan...';

            const handleResult = function (res) {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Simpan';
                if (res && res.success) {
                    userFormBootstrap.hide();
                    showAdminToast(userFormMode === 'add' ? 'Akun baru berhasil ditambahkan!' : 'Perubahan akun berhasil disimpan!');
                    loadUserManagementTable();
                } else {
                    alertBox.innerText = (res && res.error) ? res.error : 'Gagal menyimpan akun.';
                    alertBox.classList.remove('d-none');
                }
            };
            const handleFailure = function (err) {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Simpan';
                alertBox.innerText = 'Terjadi kesalahan sistem, coba lagi.';
                alertBox.classList.remove('d-none');
                console.error(err);
            };

            if (userFormMode === 'add') {
                google.script.run.withSuccessHandler(handleResult).withFailureHandler(handleFailure)
                    .addUser(currentUsername, uName, uPass, uRole, uNama, uCanTg);
            } else {
                google.script.run.withSuccessHandler(handleResult).withFailureHandler(handleFailure)
                    .updateUser(currentUsername, userFormEditingUsername, uPass, uRole, uNama, uCanTg);
            }
        }

        function deleteUserAccount(username) {
            if (!confirm('Yakin ingin menghapus akun "' + username + '"? Tindakan ini tidak bisa dibatalkan.')) return;

            google.script.run.withSuccessHandler(function (res) {
                if (res && res.success) {
                    showAdminToast(`Akun "${username}" berhasil dihapus.`);
                    loadUserManagementTable();
                } else {
                    alert((res && res.error) ? res.error : 'Gagal menghapus akun.');
                }
            }).withFailureHandler(function (err) {
                alert('Terjadi kesalahan sistem, coba lagi.');
                console.error(err);
            }).deleteUser(currentUsername, username);
        }

        // State variabel Team Insights 2.0
        let currentBdRawTemuanList = [];


        

        
        // Cetak atau simpan Period Comparison ke PDF dengan format optimal
        function printPeriodComparison() {
            if (!cmpLastFilteredData) {
                alert('Pilih periode dan tekan Bandingkan periode terlebih dahulu sebelum mencetak.');
                return;
            }

            const originalTitle = document.title;
            try {
                const blnA = document.getElementById('cmpBulanA') ? (document.getElementById('cmpBulanA').value || 'BulanA') : 'BulanA';
                const blnB = document.getElementById('cmpBulanB') ? (document.getElementById('cmpBulanB').value || 'BulanB') : 'BulanB';
                const tglA = document.getElementById('cmpTglAwal') ? (document.getElementById('cmpTglAwal').value || '1') : '1';
                const tglB = document.getElementById('cmpTglAkhir') ? (document.getElementById('cmpTglAkhir').value || '31') : '31';
                const prod = (currentDomain === 'fixed') ? 'Fixed' : 'Mobile';

                // Atur judul dokumen agar saat Save as PDF nama filenya langsung deskriptif & rapi
                document.title = `Period_Comparison_${prod}_${blnA}_vs_${blnB}_Tgl_${tglA}-${tglB}_MATA`;

                // Perbarui teks banner cetak jika elemennya ada
                const metaEl = document.getElementById('printCmpPeriodMeta');
                if (metaEl) {
                    metaEl.textContent = `${blnA} vs ${blnB} (Tgl ${tglA}-${tglB})`;
                }
                const domainTextEl = document.getElementById('printCmpDomainText');
                if (domainTextEl) {
                    domainTextEl.textContent = (currentDomain === 'fixed') ? 'Fixed Broadband' : 'Mobile Broadband';
                }

                // Tandai body dengan class printing-compare
                document.body.classList.add('printing-compare');
                showPage('compare');

                // Beri jeda 150ms agar browser merender seluruh elemen grafik & tabel secara optimal
                setTimeout(() => {
                    window.print();
                    // Kembalikan judul halaman dan hapus class pencetakan
                    setTimeout(() => {
                        document.title = originalTitle;
                        document.body.classList.remove('printing-compare');
                    }, 1500);
                }, 150);
            } catch (err) {
                console.warn('Fallback printPeriodComparison error:', err);
                window.print();
                document.title = originalTitle;
                document.body.classList.remove('printing-compare');
            }
        }

        function printUserGuide() {
            const originalTitle = document.title;
            try {
                document.title = 'Panduan_Penggunaan_MATA';
                document.body.classList.add('printing-userguide');
                showPage('userguide');
                if (typeof renderUserGuideContent === 'function') {
                    renderUserGuideContent('');
                }
                setTimeout(() => {
                    window.print();
                    setTimeout(() => {
                        document.title = originalTitle;
                        document.body.classList.remove('printing-userguide');
                    }, 800);
                }, 120);
            } catch (err) {
                console.warn('Fallback print error:', err);
                window.print();
                document.title = originalTitle;
                document.body.classList.remove('printing-userguide');
            }
        }

        let isUserGuideInitialized = false;
        let currentGuideSearchQuery = '';

        function renderUserGuideContent(query) {
            currentGuideSearchQuery = String(query || '').trim();
            if (!window.GuideData || !window.GuideComponents) return;
            const allTopics = window.GuideData.topics || [];
            const matchedTopics = window.GuideData.filterTopics(allTopics, currentGuideSearchQuery);

            window.GuideComponents.DaftarTopik.render(allTopics, matchedTopics[0] ? matchedTopics[0].id : '');
            window.GuideComponents.KartuTopik.renderAll(matchedTopics, allTopics.length, currentGuideSearchQuery);
            window.GuideComponents.DaftarTopik.initScrollSpy();
        }

        function initUserGuidePage() {
            if (!isUserGuideInitialized) {
                isUserGuideInitialized = true;
                const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (!reduced && typeof setGuideSkeleton === 'function') {
                    setGuideSkeleton(true);
                    setTimeout(() => {
                        renderUserGuideContent('');
                        setGuideSkeleton(false);
                    }, 90);
                } else {
                    renderUserGuideContent('');
                }
                if (window.GuideComponents && window.GuideComponents.HeroPanduan) {
                    window.GuideComponents.HeroPanduan.init((q) => renderUserGuideContent(q));
                }
            } else {
                renderUserGuideContent(currentGuideSearchQuery);
            }
        }

        function clearGuideSearch() {
            if (window.GuideComponents && window.GuideComponents.HeroPanduan) {
                window.GuideComponents.HeroPanduan.clearSearch((q) => renderUserGuideContent(q));
            } else {
                renderUserGuideContent('');
            }
        }

        function toggleGuideFaqItem(btnEl) {
            if (window.GuideComponents && window.GuideComponents.Accordion) {
                window.GuideComponents.Accordion.toggle(btnEl);
            }
        }

        function scrollToGuideTop() {
            const heroEl = document.getElementById('guideHeroBanner') || document.getElementById('page-user-guide');
            if (!heroEl) return;
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            heroEl.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
        }

        function scrollToGuideSection(sectionId, btnEl) {
            const el = document.getElementById(sectionId);
            if (!el) return;
            if (window.GuideComponents && window.GuideComponents.DaftarTopik) {
                window.GuideComponents.DaftarTopik.setActive(sectionId);
            }
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            el.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
            el.classList.add('guide-section-highlight');
            setTimeout(() => {
                el.classList.remove('guide-section-highlight');
            }, 1100);
        }

        let bdTemuanViewMode = 'pertiket'; // 'pertiket' (default seluruh tiket fisik) | 'agregasi' (ringkas pola temuan)

        function setBdTemuanViewMode() {
            bdTemuanViewMode = 'pertiket';
            renderBreakdownTemuanTable();
        }

        function scrollToBreakdownTemuan(preferredMode) {
            if (preferredMode) setBdTemuanViewMode(preferredMode);
            const el = document.getElementById('bdTemuanStage') || document.getElementById('sectionBreakdownTemuan');
            if (el) {
                const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                el.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
            }
        }

        function onBdBulanChange() {
            const bVal = document.getElementById('filBdBulan') ? document.getElementById('filBdBulan').value.trim() : '';
            if (bVal) {
                const selB = document.getElementById('bdTrendBulanB');
                const selA = document.getElementById('bdTrendBulanA');
                if (selB && [...selB.options].some(o => o.value === bVal)) {
                    selB.value = bVal;
                    // Pilihkan bulan sebelumnya untuk Bulan A
                    if (typeof bulanTerurutGlobal !== 'undefined' && Array.isArray(bulanTerurutGlobal)) {
                        const idx = bulanTerurutGlobal.indexOf(bVal);
                        if (idx > 0 && selA) {
                            selA.value = bulanTerurutGlobal[idx - 1];
                        }
                    }
                }
            }
        }

        function populateBreakdownFilterDropdowns() {
            if (!allRecords || allRecords.length === 0) return;

            // 1. SPV (Kolom I, index 8)
            const selSpv = document.getElementById('filBdSpv');
            if (selSpv) {
                const currentSpv = selSpv.value;
                selSpv.innerHTML = '<option value="">Semua SPV</option>';
                const listSpv = [...new Set(allRecords.map(r => r[8]).filter(x => x && String(x).trim() !== ""))].sort();
                listSpv.forEach(v => selSpv.options[selSpv.options.length] = new Option(v, v));
                if (listSpv.includes(currentSpv)) selSpv.value = currentSpv;
            }

            // 2. TL (Kolom H, index 7)
            populateBreakdownTlOptions();

            // 3. KIP (Kolom K, index 10)
            const selKip = document.getElementById('filBdKip');
            if (selKip) {
                const currentKip = selKip.value;
                selKip.innerHTML = '<option value="">Semua KIP</option>';
                const listKip = [...new Set(allRecords.map(r => r[10]).filter(x => x && String(x).trim() !== ""))].sort();
                listKip.forEach(v => selKip.options[selKip.options.length] = new Option(v, v));
                if (listKip.includes(currentKip)) selKip.value = currentKip;
            }

            // 4. Kategori Bad Tiket (Kolom L, index 11)
            const selKatL = document.getElementById('filBdKategoriL');
            if (selKatL) {
                const currentKat = selKatL.value;
                selKatL.innerHTML = '<option value="">Semua Kategori</option>';
                const listL = [...new Set(allRecords.map(row => row[11]).filter(x => x && String(x).trim() !== ""))].sort();
                listL.forEach(v => selKatL.options[selKatL.options.length] = new Option(v, v));
                if (listL.includes(currentKat)) selKatL.value = currentKat;
            }
        }

        function populateBreakdownTlOptions(selectedSpv) {
            const selTl = document.getElementById('filBdTl');
            if (!selTl) return;
            const currentTl = selTl.value;
            selTl.innerHTML = '<option value="">Semua TL</option>';

            let source = allRecords;
            const spvVal = selectedSpv !== undefined ? selectedSpv : (document.getElementById('filBdSpv') ? document.getElementById('filBdSpv').value.trim() : '');
            if (spvVal) {
                source = allRecords.filter(r => String(r[8]).trim() === spvVal);
            }
            const listTl = [...new Set(source.map(r => r[7]).filter(x => x && String(x).trim() !== ""))].sort();
            listTl.forEach(v => selTl.options[selTl.options.length] = new Option(v, v));
            if (listTl.includes(currentTl)) selTl.value = currentTl;
        }

        function onBdUnitChange() {
            // Disinkronkan melalui tombol Cari Data
        }

        function onBdSpvChange() {
            const spvVal = document.getElementById('filBdSpv') ? document.getElementById('filBdSpv').value.trim() : '';
            populateBreakdownTlOptions(spvVal);
        }

        function onBdTlChange() {
            // SPV sengaja dibiarkan independen (tidak otomatis terkunci) karena seorang TL
            // dapat mengalami perubahan/rotasi SPV antar waktu atau lintas unit.
            // Dengan tetap pada "Semua SPV", seluruh tiket TL akan tampil lengkap tanpa terpotong.
        }

        function getActiveBreakdownFilters() {
            const getVal = id => { const el = document.getElementById(id); return el ? el.value.trim() : ''; };
            const bdUnits = getSelectedUnits('filBdUnit');
            return {
                fTgl: getVal('filBdTanggal'),
                fBln: getVal('filBdBulan'),
                fThn: getVal('filBdTahun'),
                fUnits: bdUnits,
                fUnit: bdUnits.length > 0 ? bdUnits.join(', ') : '',
                fSourceBy: getVal('filBdSourceBy'),
                fSpv: getVal('filBdSpv'),
                fTl: getVal('filBdTl'),
                fKatL: getVal('filBdKategoriL'),
                fKip: getVal('filBdKip'),
                fStatusSgh: getVal('filBdStatusSanggahan') || 'all',
                fAgentSearch: getVal('filBdAgentSearch').toLowerCase()
            };
        }

        function filterBreakdownAgent() {
            const filters = getActiveBreakdownFilters();
            updateBdFilterSummary(filters);
            if (typeof setTeamInsightsSkeleton === 'function') setTeamInsightsSkeleton(false);
            let maxDay = 31;
            if (filters.fTgl !== "") {
                const parsed = parseInt(filters.fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            }

            let baseFiltered = allRecords.filter(row => {
                let agentName = row[6] != null ? String(row[6]).trim() : '';
                if (!agentName || agentName === '-' || agentName.toLowerCase() === 'undefined') return false;

                let rDate = parseInt(row[0], 10);
                let matchTgl = filters.fTgl === "" || (!isNaN(rDate) && rDate >= 1 && rDate <= maxDay);
                let matchBln = filters.fBln === "" || String(row[1]).trim() === filters.fBln;
                let matchThn = filters.fThn === "" || String(row[2]).trim() === filters.fThn;
                let matchUnit = filters.fUnits.length === 0 || filters.fUnits.includes(String(row[9]).trim().toUpperCase());
                let matchKatL = filters.fKatL === "" || String(row[11]).trim().toUpperCase() === filters.fKatL.trim().toUpperCase();
                let matchSourceBy = filters.fSourceBy === "" || String(row[15]).trim() === filters.fSourceBy;
                let matchSpv = filters.fSpv === "" || String(row[8]).trim() === filters.fSpv;
                let matchTl = filters.fTl === "" || String(row[7]).trim() === filters.fTl;
                let matchKip = filters.fKip === "" || String(row[10]).trim() === filters.fKip;
                let matchAgent = filters.fAgentSearch === "" || agentName.toLowerCase().includes(filters.fAgentSearch);
                return matchTgl && matchBln && matchThn && matchUnit && matchKatL && matchSourceBy && matchSpv && matchTl && matchKip && matchAgent;
            });

            let filtered = baseFiltered.filter(row => {
                if (filters.fStatusSgh === 'net' && isSanggahanDiterima(row)) return false;
                if (filters.fStatusSgh === 'only_sanggahan' && !isSanggahanDiterima(row)) return false;
                return true;
            });

            currentBreakdownFiltered = filtered;
            window.currentBreakdownBaseFiltered = baseFiltered;
            window.currentBdStatusSgh = filters.fStatusSgh;

            renderBreakdownExecutiveSummary(filtered, baseFiltered, filters);
            renderBreakdownTopBottom(filtered, baseFiltered, filters.fStatusSgh);
            renderBreakdownTemuanMatrix(filtered, baseFiltered, filters.fStatusSgh, filters);
            renderBreakdownTable(filtered);
        }

        function renderBreakdownExecutiveSummary(filtered, baseFiltered, filters) {
            const totalBad = filtered.length;

            let rosterSource = allRecords.filter(r => {
                let mUnit = filters.fUnits.length === 0 || filters.fUnits.includes(String(r[9]).trim().toUpperCase());
                let mThn = filters.fThn === "" || String(r[2]).trim() === filters.fThn;
                let mSpv = filters.fSpv === "" || String(r[8]).trim() === filters.fSpv;
                let mTl = filters.fTl === "" || String(r[7]).trim() === filters.fTl;
                return mUnit && mThn && mSpv && mTl;
            });

            const rosterSet = new Set(rosterSource.map(r => String(r[6]).trim()).filter(Boolean));
            const totalPopulasi = rosterSet.size;

            const badAgentMap = {};
            const kipFreq = {};

            filtered.forEach(r => {
                const ag = String(r[6] || '').trim();
                const kp = String(r[10] || '').trim();
                if (ag) badAgentMap[ag] = (badAgentMap[ag] || 0) + 1;
                if (kp) kipFreq[kp] = (kipFreq[kp] || 0) + 1;
            });

            const countKenaBad = Object.keys(badAgentMap).length;
            const pctKenaBad = totalPopulasi > 0 ? ((countKenaBad / totalPopulasi) * 100).toFixed(1).replace('.', ',') : '0,0';

            const sortedKip = Object.entries(kipFreq).sort((a, b) => b[1] - a[1]);
            const topKip = sortedKip.length > 0 ? sortedKip[0] : null;
            const sortedBadAgents = Object.entries(badAgentMap).sort((a, b) => b[1] - a[1]);
            const topAgent = sortedBadAgents.length > 0 ? sortedBadAgents[0] : null;

            const kickerEl = document.getElementById('bdHeroKicker');
            const elTotalBad = document.getElementById('bdKpiTotalBad');
            if (kickerEl) {
                kickerEl.textContent = filters.fStatusSgh === 'only_sanggahan'
                    ? 'Sanggahan diterima tim'
                    : (filters.fStatusSgh === 'net' ? 'Bad tiket bersih tim' : 'Total temuan tim');
            }
            if (elTotalBad) {
                elTotalBad.classList.toggle('is-ok', filters.fStatusSgh === 'only_sanggahan' && totalBad > 0);
                elTotalBad.classList.toggle('is-zero', totalBad === 0);
                if (typeof animateCountUp === 'function') animateCountUp(elTotalBad, totalBad);
                else elTotalBad.textContent = totalBad.toLocaleString('id-ID');
            }

            let scopeAll = 0, scopeSgh = 0, scopeNet = 0;
            (baseFiltered || []).forEach(r => {
                scopeAll++;
                if (isSanggahanDiterima(r)) scopeSgh++;
                else scopeNet++;
            });

            const badgeRow = document.getElementById('bdHeroBadgeRow');
            if (badgeRow) {
                badgeRow.innerHTML = `
                    <span class="hero-stat-pill">
                        Total temuan ${scopeAll.toLocaleString('id-ID')}
                    </span>
                    <span class="hero-stat-pill is-ok">
                        Sanggahan diterima -${scopeSgh.toLocaleString('id-ID')}
                    </span>
                `;
            }

            const pillsBd = document.getElementById('bdKpiSanggahanPills');
            if (pillsBd) {
                pillsBd.innerHTML = `<strong>${scopeAll.toLocaleString('id-ID')}</strong> total temuan dikurangi <strong>${scopeSgh.toLocaleString('id-ID')}</strong> sanggahan diterima sama dengan <strong>${scopeNet.toLocaleString('id-ID')}</strong> bad tiket bersih.`;
            }

            const elKenaBad = document.getElementById('bdKpiAgentKenaBad');
            if (elKenaBad) {
                elKenaBad.innerHTML = `
                    <div>${countKenaBad.toLocaleString('id-ID')} dari ${totalPopulasi.toLocaleString('id-ID')} (${pctKenaBad}%)</div>
                    <button type="button" class="bd-hero-pill-btn" onclick="scrollToBreakdownTemuan('pertiket')">Lihat rincian</button>
                `;
            }

            const elNarrative = document.getElementById('bdExecutiveNarrative');
            const elActionBox = document.getElementById('bdCoachingActionBox');
            if (elNarrative) {
                if (totalBad === 0) {
                    elNarrative.innerHTML = `<p class="hero-finding">Tidak ada temuan bad tiket pada lingkup tim dan periode yang dipilih.</p>`;
                } else {
                    const kipName = topKip ? topKip[0] : '-';
                    const kipCnt = topKip ? topKip[1].toLocaleString('id-ID') : '0';
                    elNarrative.innerHTML = `<p class="hero-finding">Konsentrasi tertinggi pada KIP <strong>${escapeHtml(kipName)}</strong> (${kipCnt} temuan).</p>`;
                }
            }

            if (elActionBox) {
                if (totalBad === 0) {
                    elActionBox.innerHTML = '<p class="text-muted small mb-0">Tidak ada tindakan coaching mendesak karena temuan nihil pada lingkup aktif.</p>';
                } else {
                    const topKipText = topKip ? `<strong>${escapeHtml(topKip[0])}</strong> (${topKip[1].toLocaleString('id-ID')} temuan)` : '-';
                    const topAgentText = topAgent ? `<strong>${escapeHtml(topAgent[0])}</strong> (${topAgent[1].toLocaleString('id-ID')} tiket)` : '-';
                    elActionBox.innerHTML = `
                        <ol class="bd-step-list">
                            <li class="bd-step-item">
                                <span class="bd-step-num" aria-hidden="true">1</span>
                                <span>Selenggarakan penyegaran SOP terkait KIP ${topKipText} bersama tim.</span>
                            </li>
                            <li class="bd-step-item">
                                <span class="bd-step-num" aria-hidden="true">2</span>
                                <span>Jadwalkan coaching 1-on-1 bersama ${topAgentText} sebagai pemilik temuan terbanyak untuk menelusuri kendala operasional.</span>
                            </li>
                        </ol>
                    `;
                }
            }
        }

        function renderBreakdownTopBottom(data, baseData, fStatusSgh) {
            const activeStatus = fStatusSgh || window.currentBdStatusSgh || 'all';
            const agentBaseMap = {};
            (baseData || window.currentBreakdownBaseFiltered || []).forEach(row => {
                const ag = row[6];
                if (!ag) return;
                if (!agentBaseMap[ag]) agentBaseMap[ag] = { all: 0, sgh: 0, net: 0 };
                agentBaseMap[ag].all++;
                if (isSanggahanDiterima(row)) agentBaseMap[ag].sgh++;
                else agentBaseMap[ag].net++;
            });

            let agentMap = {};
            data.forEach(row => {
                let agent = row[6];
                let unit = row[9];
                let tl = row[7];
                let spv = row[8];
                let kip = row[10];
                if (!agent) return;
                if (!agentMap[agent]) {
                    agentMap[agent] = { unit: unit, tl: tl, spv: spv, total: 0, kips: {} };
                }
                agentMap[agent].total++;
                if (kip) agentMap[agent].kips[kip] = (agentMap[agent].kips[kip] || 0) + 1;
            });

            let entries = Object.entries(agentMap);
            let highest = [...entries].sort((a, b) => b[1].total - a[1].total).slice(0, 10);
            let lowest = [...entries].sort((a, b) => a[1].total - b[1].total).slice(0, 10);

            const buildRows = (list, isHighest) => {
                if (list.length === 0) {
                    return '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data untuk filter yang dipilih</td></tr>';
                }
                return list.map(([agentName, info], idx) => {
                    const sortedKips = Object.entries(info.kips).sort((a, b) => b[1] - a[1]);
                    const topKipCell = sortedKips.length > 0
                        ? `<span class="d-inline-block" style="max-width:190px; line-height:1.3;" title="${escapeHtml(sortedKipText(sortedKips[0]))}">${escapeHtml(sortedKipText(sortedKips[0]))}</span>`
                        : '-';

                    const rankCircleCls = isHighest ? 'is-top' : 'is-low';
                    const totalMarkup = isHighest
                        ? `<span class="bd-total-pill is-maroon">${info.total.toLocaleString('id-ID')}</span>`
                        : `<span class="tabular" style="font-weight:700; color:var(--ink);">${info.total.toLocaleString('id-ID')}</span>`;

                    const bInfo = agentBaseMap[agentName] || { all: info.total, sgh: 0, net: info.total };
                    let sghSub = '';
                    if (bInfo.sgh > 0) {
                        if (activeStatus === 'net') {
                            sghSub = `<div class="cmp-cat-sub">Awal: ${bInfo.all.toLocaleString('id-ID')} · <span class="cmp-sub-ok">Sgh: -${bInfo.sgh.toLocaleString('id-ID')}</span></div>`;
                        } else if (activeStatus === 'all') {
                            sghSub = `<div class="cmp-cat-sub">Bersih: ${bInfo.net.toLocaleString('id-ID')} · <span class="cmp-sub-ok">Sgh: -${bInfo.sgh.toLocaleString('id-ID')}</span></div>`;
                        } else {
                            sghSub = `<div class="cmp-cat-sub">Dari ${bInfo.all.toLocaleString('id-ID')} total temuan</div>`;
                        }
                    }

                    return `
                        <tr>
                            <td class="text-center"><span class="bd-rank-circle ${rankCircleCls}">${idx + 1}</span></td>
                            <td style="font-weight:700;">${escapeHtml(agentName)}</td>
                            <td><span class="mata-badge-unit">${escapeHtml(info.unit || '-')}</span></td>
                            <td style="color:var(--muted);">${escapeHtml(info.tl || '-')}</td>
                            <td style="color:var(--muted);">${escapeHtml(info.spv || '-')}</td>
                            <td>${topKipCell}</td>
                            <td class="text-end tabular">
                                ${totalMarkup}
                                ${sghSub}
                            </td>
                        </tr>
                    `;
                }).join('');
            };

            function sortedKipText(entry) {
                return `${entry[0]} (${entry[1].toLocaleString('id-ID')}x)`;
            }

            const elHigh = document.getElementById('breakdownTopHighestTable');
            const elLow = document.getElementById('breakdownTopLowestTable');
            if (elHigh) elHigh.innerHTML = buildRows(highest, true);
            if (elLow) elLow.innerHTML = buildRows(lowest, false);
        }

        function renderBreakdownTemuanMatrix(filtered, baseData, fStatusSgh, filters) {
            currentBdRawTemuanList = filtered;
            const activeStatus = fStatusSgh || window.currentBdStatusSgh || 'all';
            const activeKatFilter = String((filters && filters.fKatL) || document.getElementById('filBdKategoriL')?.value || '').trim().toUpperCase();

            const kipBase = {};
            const katBase = {};
            (baseData || window.currentBreakdownBaseFiltered || []).forEach(r => {
                const kp = String(r[10] || '').trim();
                const kt = String(r[11] || '').trim();
                const sgh = isSanggahanDiterima(r);
                if (kp) {
                    if (!kipBase[kp]) kipBase[kp] = { all: 0, sgh: 0, net: 0 };
                    kipBase[kp].all++;
                    if (sgh) kipBase[kp].sgh++; else kipBase[kp].net++;
                }
                if (kt) {
                    if (!katBase[kt]) katBase[kt] = { all: 0, sgh: 0, net: 0 };
                    katBase[kt].all++;
                    if (sgh) katBase[kt].sgh++; else katBase[kt].net++;
                }
            });

            const buildRankSub = (bObj) => {
                if (!bObj) return '';
                if (activeStatus === 'net') return `<span class="cmp-cat-sub">Awal: ${bObj.all.toLocaleString('id-ID')} · <span class="cmp-sub-ok">Sanggahan: -${bObj.sgh.toLocaleString('id-ID')}</span></span>`;
                if (activeStatus === 'all') return `<span class="cmp-cat-sub">Bersih: ${bObj.net.toLocaleString('id-ID')} · <span class="cmp-sub-ok">Sanggahan: -${bObj.sgh.toLocaleString('id-ID')}</span></span>`;
                return `<span class="cmp-cat-sub">Dari ${bObj.all.toLocaleString('id-ID')} total temuan</span>`;
            };

            const kipFreq = {};
            const katFreq = {};

            filtered.forEach(r => {
                const kp = String(r[10] || '').trim();
                const kt = String(r[11] || '').trim();
                if (kp) kipFreq[kp] = (kipFreq[kp] || 0) + 1;
                if (kt) katFreq[kt] = (katFreq[kt] || 0) + 1;
            });

            const sortedKip = Object.entries(kipFreq).sort((a, b) => b[1] - a[1]).slice(0, 5);
            const totalBad = filtered.length;
            const maxKip = sortedKip.length > 0 ? Math.max(...sortedKip.map(x => x[1]), 1) : 1;

            const containerKip = document.getElementById('bdTopKipBars');
            if (containerKip) {
                if (sortedKip.length === 0) {
                    containerKip.innerHTML = '<span class="text-muted small">Tidak ada temuan KIP</span>';
                } else {
                    containerKip.innerHTML = sortedKip.map(([kipName, cnt]) => {
                        const pctOfTotal = totalBad > 0 ? ((cnt / totalBad) * 100).toFixed(1).replace('.', ',') : '0,0';
                        const barWidth = Math.max((cnt / maxKip) * 100, 1.5);
                        return `
                            <div class="cat-rank-row is-static">
                                <span class="cat-rank-dot" aria-hidden="true"></span>
                                <span class="cat-rank-label-col">
                                    <span class="cat-rank-name" title="${escapeHtml(kipName)}">${escapeHtml(kipName)}</span>
                                    ${buildRankSub(kipBase[kipName])}
                                </span>
                                <span class="cat-rank-bar-wrap" aria-hidden="true">
                                    <span class="cat-rank-bar-fill" style="width:${barWidth.toFixed(1)}%;"></span>
                                </span>
                                <span class="cat-rank-metrics">
                                    <span class="cat-rank-count">${cnt.toLocaleString('id-ID')}</span>
                                    <span class="cat-rank-pct">${pctOfTotal}%</span>
                                </span>
                            </div>
                        `;
                    }).join('');
                }
            }

            const sortedKat = Object.entries(katFreq).sort((a, b) => b[1] - a[1]);
            const containerKat = document.getElementById('bdCategoryChips');
            if (containerKat) {
                const maxKat = sortedKat.length > 0 ? Math.max(...sortedKat.map(x => x[1]), 1) : 1;
                if (sortedKat.length === 0) {
                    containerKat.innerHTML = '<span class="text-muted small">Tidak ada temuan kategori</span>';
                } else {
                    containerKat.innerHTML = sortedKat.map(([katName, cnt], idx) => {
                        const pctOfTotal = totalBad > 0 ? ((cnt / totalBad) * 100).toFixed(1).replace('.', ',') : '0,0';
                        const barWidth = Math.max((cnt / maxKat) * 100, 1.5);
                        const label = typeof formatCategoryDisplay === 'function' ? formatCategoryDisplay(katName) : katName;
                        const isActive = activeKatFilter !== '' && katName.toUpperCase() === activeKatFilter;
                        const meta = typeof getCategoryAccentMeta === 'function'
                            ? getCategoryAccentMeta(katName, idx)
                            : { color: 'var(--maroon)', tint: 'var(--bad-tint)' };
                        return `
                            <button type="button"
                                class="cat-rank-row${isActive ? ' is-active' : ''}"
                                style="--cat-accent:${meta.color}; --cat-tint:${meta.tint};"
                                onclick="filterBreakdownByKategori('${escapeJsAttr(katName)}')"
                                aria-pressed="${isActive ? 'true' : 'false'}">
                                <span class="cat-rank-dot" aria-hidden="true"></span>
                                <span class="cat-rank-label-col">
                                    <span class="cat-rank-name" title="${escapeHtml(label)}">${escapeHtml(label)}</span>
                                    ${buildRankSub(katBase[katName])}
                                </span>
                                <span class="cat-rank-bar-wrap" aria-hidden="true">
                                    <span class="cat-rank-bar-fill" style="width:${barWidth.toFixed(1)}%;"></span>
                                </span>
                                <span class="cat-rank-metrics">
                                    <span class="cat-rank-count">${cnt.toLocaleString('id-ID')}</span>
                                    <span class="cat-rank-pct">${pctOfTotal}%</span>
                                </span>
                            </button>
                        `;
                    }).join('');
                }
            }

            renderBreakdownTemuanTable();
        }

        function renderBreakdownTemuanTable() {
            const tbody = document.getElementById('bdTemuanTable');
            const thead = document.getElementById('bdTemuanTableThead');
            if (!tbody) return;

            const searchInput = document.getElementById('searchTemuanMatrixInput');
            const searchVal = searchInput ? searchInput.value.toLowerCase().trim() : '';

            let list = currentBdRawTemuanList || [];
            if (searchVal) {
                list = list.filter(r => {
                    const rowText = [r[3], r[4], r[6], r[7], r[8], r[10], r[11], r[12], r[13], r[15]].join(' ').toLowerCase();
                    return rowText.includes(searchVal);
                });
            }

            const totalPhysicalTickets = list.length;
            const summaryTextEl = document.getElementById('bdTemuanTableSummaryText');
            const badgeCount = document.getElementById('bdTemuanCountBadge');
            const hintTextEl = document.getElementById('bdTemuanTableHintText');

            if (thead) {
                thead.innerHTML = `
                    <tr>
                        <th width="4%">No</th>
                        <th>Tanggal input</th>
                        <th>No tiket</th>
                        <th>Nama agent</th>
                        <th>Team leader</th>
                        <th>Supervisor</th>
                        <th>KIP</th>
                        <th>Kategori</th>
                        <th>Detail temuan</th>
                        <th>Catatan solver</th>
                        <th>Sumber</th>
                    </tr>
                `;
            }

            if (badgeCount) badgeCount.textContent = `${totalPhysicalTickets.toLocaleString('id-ID')} tiket`;
            if (summaryTextEl) summaryTextEl.textContent = `Menampilkan ${totalPhysicalTickets.toLocaleString('id-ID')} lembar tiket sesuai filter aktif`;
            if (hintTextEl) hintTextEl.textContent = 'Setiap baris mewakili satu tiket';

            if (list.length === 0) {
                tbody.innerHTML = '<tr><td colspan="11" class="text-center py-4 text-muted">Tidak ada data temuan tiket</td></tr>';
                return;
            }

            tbody.innerHTML = list.map((r, idx) => {
                const tglInput = r[3] || '-';
                const noTiket = r[4] || '-';
                const agent = r[6] || '-';
                const tl = r[7] || '-';
                const spv = r[8] || '-';
                const kip = r[10] || '-';
                const katRaw = r[11] || '-';
                const kat = typeof formatCategoryDisplay === 'function' ? formatCategoryDisplay(katRaw) : katRaw;
                const meta = typeof getCategoryAccentMeta === 'function'
                    ? getCategoryAccentMeta(katRaw, idx)
                    : { color: 'var(--maroon)', tint: 'var(--bad-tint)' };
                const detil = r[12] || '-';
                const notes = maskNotesKolomN(r[13]) || '-';
                const source = r[15] || '-';

                return `
                    <tr>
                        <td class="tabular" style="color:var(--muted); font-weight:600;">${idx + 1}</td>
                        <td class="tabular" style="color:var(--muted); white-space:nowrap;">${escapeHtml(tglInput)}</td>
                        <td class="tabular" style="font-weight:600; white-space:nowrap;">${escapeHtml(noTiket)}</td>
                        <td style="font-weight:700;">${escapeHtml(agent)}</td>
                        <td style="color:var(--muted);">${escapeHtml(tl)}</td>
                        <td style="color:var(--muted);">${escapeHtml(spv)}</td>
                        <td>${escapeHtml(kip)}</td>
                        <td>
                            <span class="agent-cat-pill" style="--cat-accent:${meta.color}; --cat-tint:${meta.tint};">
                                <span class="agent-cat-dot" aria-hidden="true"></span>
                                <span>${escapeHtml(kat)}</span>
                            </span>
                        </td>
                        <td><span class="text-truncate d-inline-block" style="max-width:220px;" title="${escapeHtml(detil)}">${escapeHtml(detil)}</span></td>
                        <td><span class="text-truncate d-inline-block" style="max-width:200px; color:var(--muted);" title="${escapeHtml(notes)}">${escapeHtml(notes)}</span></td>
                        <td><span class="mata-badge-unit">${escapeHtml(source)}</span></td>
                    </tr>
                `;
            }).join('');
        }

        function getInitials(name) {
            if (!name) return 'AG';
            const clean = String(name).trim().replace(/[^a-zA-Z0-9\s]/g, '');
            const parts = clean.split(/\s+/).filter(Boolean);
            if (parts.length === 0) return 'AG';
            if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
            return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
        }

        // Sparkline SVG maroon seragam dengan area fill translucent
        function buildSparklineSVG(values) {
            const tk = getMataTokens();
            const w = 120, h = 30, pad = 4;
            if (!values || values.length === 0) {
                return '<span style="color:var(--muted);">-</span>';
            }
            if (values.length === 1) {
                return `<span class="tabular" style="font-size:0.8125rem; color:var(--muted);">${values[0].toLocaleString('id-ID')} tiket</span>`;
            }

            const max = Math.max(...values, 1);
            const min = Math.min(...values);
            const stepX = (w - pad * 2) / (values.length - 1);

            const coords = values.map((v, i) => {
                const x = pad + i * stepX;
                const y = h - pad - (v / max) * (h - pad * 2);
                return { x: Number(x.toFixed(1)), y: Number(y.toFixed(1)), val: v };
            });

            const polyPoints = coords.map(c => `${c.x},${c.y}`).join(' ');
            const areaPoints = `${coords[0].x},${h - pad} ${polyPoints} ${coords[coords.length - 1].x},${h - pad}`;
            const first = values[0], last = values[values.length - 1];

            const strokeColor = tk.maroon;
            const fillColor = typeof hexToRgba === 'function' ? hexToRgba(strokeColor, 0.16) : 'rgba(139,26,58,0.12)';
            const lastCoord = coords[coords.length - 1];

            return `<svg width="${w}" height="${h}" viewBox="0 0 ${w} ${h}" style="display:inline-block; vertical-align:middle; overflow:visible;">
                <title>Tren harian: awal ${first.toLocaleString('id-ID')}, akhir ${last.toLocaleString('id-ID')} (min ${min.toLocaleString('id-ID')}, maks ${max.toLocaleString('id-ID')})</title>
                <polygon points="${areaPoints}" fill="${fillColor}"></polygon>
                <polyline points="${polyPoints}" fill="none" stroke="${strokeColor}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="${lastCoord.x}" cy="${lastCoord.y}" r="2.75" fill="${strokeColor}" />
            </svg>`;
        }

        function populateBreakdownTrendMonths() {
            const selA = document.getElementById('bdTrendBulanA');
            const selB = document.getElementById('bdTrendBulanB');
            if (!selA || !selB) return;
            selA.innerHTML = "";
            selB.innerHTML = "";
            bulanTerurutGlobal.forEach((val) => {
                if (val && val.toString().trim() !== "") {
                    selA.options[selA.options.length] = new Option(val, val);
                    selB.options[selB.options.length] = new Option(val, val);
                }
            });
            const populatedMonths = sortBulanIndo([...new Set((allRecords || []).map(r => String(r[1] || '').trim()).filter(Boolean))]);
            const targetList = populatedMonths.length >= 2 ? populatedMonths : bulanTerurutGlobal;
            if (targetList.length >= 2) {
                selA.value = targetList[targetList.length - 2];
                selB.value = targetList[targetList.length - 1];
            } else if (targetList.length === 1) {
                selA.value = targetList[0];
                selB.value = targetList[0];
            }
        }

        // ===================== BANDINGKAN PERIODE (RANGE TANGGAL ANTAR BULAN) ===================== //
        function getCompareInputsState() {
            return {
                tglAwal: (document.getElementById('cmpTglAwal')?.value || '').trim(),
                tglAkhir: (document.getElementById('cmpTglAkhir')?.value || '').trim(),
                bulanA: (document.getElementById('cmpBulanA')?.value || '').trim(),
                bulanB: (document.getElementById('cmpBulanB')?.value || '').trim(),
                cmpUnits: typeof getSelectedUnits === 'function' ? getSelectedUnits('cmpUnit') : [],
                fKatL: (document.getElementById('cmpKategoriL')?.value || '').trim(),
                fSourceBy: (document.getElementById('cmpSourceBy')?.value || '').trim(),
                fStatusSgh: (document.getElementById('cmpStatusSanggahan')?.value || 'all').trim(),
                dayStart: cmpLastFilteredData ? cmpLastFilteredData.dayStart : null,
                dayEnd: cmpLastFilteredData ? cmpLastFilteredData.dayEnd : null
            };
        }

        function refreshCompareFilterUi() {
            const inputs = getCompareInputsState();
            if (window.CompareComponents && window.CompareComponents.FilterPerbandingan) {
                return window.CompareComponents.FilterPerbandingan.updateFilterVisualState(inputs, Boolean(cmpLastFilteredData));
            }
            return null;
        }

        function onCompareFilterInputChange() {
            refreshCompareFilterUi();
        }

        function onCompareStatusChange() {
            const validation = refreshCompareFilterUi();
            if (cmpLastFilteredData && validation && validation.valid) {
                filterCompareRange(true);
            }
        }

        function toggleCmpFilterDrawer() {
            const drawer = document.getElementById('cmpFilterDrawer');
            const btn = document.getElementById('btnToggleCmpFilter');
            if (!drawer || !btn) return;
            const isHidden = drawer.hasAttribute('hidden');
            if (isHidden) {
                drawer.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
                btn.textContent = 'Sembunyikan filter';
            } else {
                drawer.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
                btn.textContent = 'Tampilkan filter';
            }
        }

        function applyAndCloseCompareFilter() {
            handleCariCompareRange();
        }

        function applyCompareShortcut(mode) {
            const selTglAwal = document.getElementById('cmpTglAwal');
            const selTglAkhir = document.getElementById('cmpTglAkhir');
            const selBulanA = document.getElementById('cmpBulanA');
            const selBulanB = document.getElementById('cmpBulanB');
            if (!selTglAwal || !selTglAkhir || !selBulanA || !selBulanB) return;

            const monthOpts = Array.from(selBulanB.options).map(o => o.value).filter(Boolean);
            if (monthOpts.length >= 2) {
                selBulanA.value = monthOpts[monthOpts.length - 2];
                selBulanB.value = monthOpts[monthOpts.length - 1];
            } else if (monthOpts.length === 1) {
                selBulanB.value = monthOpts[0];
            }

            const targetB = selBulanB.value;
            const maxDaysB = window.CompareUtils ? window.CompareUtils.getMaxDaysInMonth(targetB) : 31;
            selTglAwal.value = '1';

            if (mode === 'mtd') {
                const daysInB = (allRecords || [])
                    .filter(r => String(r[1] || '').trim().toUpperCase() === String(targetB || '').trim().toUpperCase())
                    .map(r => parseInt(r[0], 10))
                    .filter(n => !isNaN(n) && n >= 1 && n <= 31);
                const todayDay = Math.min(new Date().getDate(), maxDaysB);
                const mtdEnd = daysInB.length > 0 ? Math.max(...daysInB) : todayDay;
                selTglAkhir.value = String(mtdEnd);
            } else {
                selTglAkhir.value = String(maxDaysB);
            }
            refreshCompareFilterUi();
        }

        function populateCompareRangeFilters() {
            const selTglAwal = document.getElementById('cmpTglAwal');
            const selTglAkhir = document.getElementById('cmpTglAkhir');
            const selBulanA = document.getElementById('cmpBulanA');
            const selBulanB = document.getElementById('cmpBulanB');
            if (!selTglAwal || !selTglAkhir || !selBulanA || !selBulanB) return;

            selTglAwal.innerHTML = '<option value="">Pilih tanggal awal</option>';
            selTglAkhir.innerHTML = '<option value="">Pilih tanggal akhir</option>';
            for (let d = 1; d <= 31; d++) {
                selTglAwal.options[selTglAwal.options.length] = new Option(d, String(d));
                selTglAkhir.options[selTglAkhir.options.length] = new Option(d, String(d));
            }

            selBulanA.innerHTML = '<option value="">Pilih bulan acuan</option>';
            selBulanB.innerHTML = '<option value="">Pilih bulan pembanding</option>';
            const populatedMonths = sortBulanIndo([...new Set((allRecords || []).map(r => String(r[1] || '').trim()).filter(Boolean))]);
            const monthOptions = populatedMonths.length > 0 ? populatedMonths : bulanTerurutGlobal;
            monthOptions.forEach((val) => {
                if (val && val.toString().trim() !== '') {
                    selBulanA.options[selBulanA.options.length] = new Option(val, val);
                    selBulanB.options[selBulanB.options.length] = new Option(val, val);
                }
            });

            // Kondisi awal KOSONG tanpa nilai default periode
            selTglAwal.value = '';
            selTglAkhir.value = '';
            selBulanA.value = '';
            selBulanB.value = '';

            const selKategoriL = document.getElementById('cmpKategoriL');
            const selSourceBy = document.getElementById('cmpSourceBy');
            if (selKategoriL) {
                selKategoriL.innerHTML = '<option value="">Semua kategori</option>';
                const listL = [...new Set((allRecords || []).map(row => row[11]).filter(x => x && x.toString().trim() !== ''))].sort();
                listL.forEach(val => { selKategoriL.options[selKategoriL.options.length] = new Option(formatCategoryDisplay(val), val); });
            }
            if (selSourceBy) {
                selSourceBy.innerHTML = '<option value="">Semua sumber</option>';
                const listSourceBy = [...new Set((allRecords || []).map(row => row[15]).filter(x => x && x.toString().trim() !== ''))].sort();
                listSourceBy.forEach(val => { selSourceBy.options[selSourceBy.options.length] = new Option(val, val); });
            }

            const listUnit = [...new Set((allRecords || []).map(row => row[9]).filter(x => x && x.toString().trim() !== ''))].sort();
            populateUnitMultiSelect('cmpUnit', listUnit);

            const selStatusSgh = document.getElementById('cmpStatusSanggahan');
            if (selStatusSgh) selStatusSgh.value = 'all';

            cmpLastFilteredData = null;
            if (window.CompareComponents && window.CompareComponents.EmptyState) {
                window.CompareComponents.EmptyState.render(true);
            }
            ['compareOverviewStage', 'compareSanggahanSection', 'compareChartRow', 'compareCategoryRow'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
            refreshCompareFilterUi();
        }

        function isSanggahanDiterima(row) {
            if (!row || row.length <= 14 || row[14] === undefined || row[14] === null) return false;
            const st = String(row[14]).trim().toUpperCase();
            return st === 'SANGGAHAN DITERIMA' || st.includes('SANGGAHAN DITERIMA') || st === 'SANGGAHAN DISETUJUI';
        }

        let cmpLastFilteredData = null;
        let cmpCurrentChartMetric = 'all';
        let cmpChartViewMode = 'dual';

        function setCmpChartViewMode(mode) {
            cmpChartViewMode = mode;
            const btnDual = document.getElementById('btnCmpViewDual');
            const btnComb = document.getElementById('btnCmpViewCombined');
            const boxDual = document.getElementById('cmpDualChartContainer');
            const boxComb = document.getElementById('cmpCombinedChartContainer');

            if (btnDual) btnDual.classList.toggle('is-active', mode === 'dual');
            if (btnComb) btnComb.classList.toggle('is-active', mode === 'combined');

            if (boxDual) boxDual.style.display = (mode === 'dual') ? 'grid' : 'none';
            if (boxComb) boxComb.style.display = (mode === 'combined') ? 'block' : 'none';

            renderCompareRangeChart();
        }

        function setCmpChartMetric(metric) {
            cmpCurrentChartMetric = metric;
            const btnNet = document.getElementById('btnCmpChartNet');
            const btnAll = document.getElementById('btnCmpChartAll');
            const btnSgh = document.getElementById('btnCmpChartSanggahan');

            if (btnNet) btnNet.classList.toggle('is-active', metric === 'net');
            if (btnAll) btnAll.classList.toggle('is-active', metric === 'all');
            if (btnSgh) btnSgh.classList.toggle('is-active', metric === 'sanggahan');
            renderCompareRangeChart();
        }

        function renderCompareRangeChart() {
            if (!cmpLastFilteredData) return;
            if (window.CompareComponents && window.CompareComponents.GrafikHarianBandingkan) {
                window.CompareComponents.GrafikHarianBandingkan.render({
                    data: cmpLastFilteredData,
                    cmpCurrentChartMetric,
                    activeCharts,
                    destroyChart,
                    getMataTokens
                });
            }
        }

        function resetCompareRange() {
            cmpLastFilteredData = null;
            destroyChart('compareRange');
            destroyChart('compareRangeA');
            destroyChart('compareRangeB');
            if (typeof setCompareSkeleton === 'function') setCompareSkeleton(false);
            clearUnitMultiSelect('cmpUnit');
            populateCompareRangeFilters();
        }

        function handleCariCompareRange() {
            filterCompareRange(false);
        }

        function filterCompareRange(skipSkeleton) {
            const inputs = getCompareInputsState();
            const validation = window.CompareUtils ? window.CompareUtils.validateCompareInputs({
                tglAwal: inputs.tglAwal,
                tglAkhir: inputs.tglAkhir,
                bulanA: inputs.bulanA,
                bulanB: inputs.bulanB
            }) : null;

            if (!validation || !validation.valid) {
                refreshCompareFilterUi();
                return;
            }

            const runCalc = () => {
                const CU = window.CompareUtils;
                const { dayStart, dayEnd, effEndA, effEndB } = validation;
                const { bulanA, bulanB, cmpUnits, fKatL, fSourceBy, fStatusSgh } = inputs;

                const agg = CU.aggregateComparePeriod(allRecords, {
                    dayStart,
                    dayEnd,
                    effEndA,
                    effEndB,
                    bulanA,
                    bulanB,
                    cmpUnits,
                    fKatL,
                    fSourceBy,
                    isSanggahanFn: isSanggahanDiterima,
                    warnIfMismatch: true
                });

                let totalA = agg.totalA_All;
                let totalB = agg.totalB_All;
                if (fStatusSgh === 'net') {
                    totalA = agg.totalA_Net;
                    totalB = agg.totalB_Net;
                } else if (fStatusSgh === 'only_sanggahan') {
                    totalA = agg.totalA_Sanggahan;
                    totalB = agg.totalB_Sanggahan;
                }

                const deltaStats = CU.computeDeltaAndPct(totalA, totalB);
                const netTickets = deltaStats.delta;
                const growthPct = deltaStats.pct;
                const statusKey = deltaStats.status;

                const numDaysA = Math.max(1, (effEndA - dayStart) + 1);
                const numDaysB = Math.max(1, (effEndB - dayStart) + 1);
                const dailyAvgA = CU.fmtIdDecimal1(totalA / numDaysA);
                const dailyAvgB = CU.fmtIdDecimal1(totalB / numDaysB);

                let catDefs = [];
                if (currentDomain === 'fixed') {
                    catDefs = [
                        { label: 'Mandatory ticket', keys: ['MANDATORY TICKET'] },
                        { label: 'KIP tidak sesuai', keys: ['KIP TIDAK SESUAI'] },
                        { label: 'Case tidak perlu dieskalasi', keys: ['CASE TIDAK PERLU DIESKALASI'] },
                        { label: 'Penggunaan nomer dummy', keys: ['PENGGUNAAN NOMER DUMMY', 'NOMER DUMMY'] },
                        { label: 'Double ticket', keys: ['DOUBLE TICKET'] },
                        { label: 'Salah tujuan', keys: ['SALAH TUJUAN'] }
                    ];
                } else {
                    const mobCats = [...new Set((allRecords || []).map(r => r[11]).filter(x => x && String(x).trim() !== ''))].sort();
                    catDefs = mobCats.map(c => ({ label: formatCategoryDisplay(c), keys: [c.toUpperCase()] }));
                }

                const upperA = bulanA.toUpperCase();
                const upperB = bulanB.toUpperCase();

                const catResults = catDefs.map(def => {
                    let a_all = 0, b_all = 0;
                    let a_sgh = 0, b_sgh = 0;
                    (allRecords || []).forEach(row => {
                        const rowDayNum = parseInt(row[0], 10);
                        if (isNaN(rowDayNum) || rowDayNum < dayStart || rowDayNum > dayEnd) return;
                        const rowBlnUpper = String(row[1] || '').trim().toUpperCase();
                        const rowUnitUpper = String(row[9] || '').trim().toUpperCase();
                        const rowLUpper = String(row[11] || '').trim().toUpperCase();
                        const rowSourceBy = String(row[15] || '').trim();

                        if (cmpUnits.length > 0 && !cmpUnits.includes(rowUnitUpper)) return;
                        if (fKatL !== '' && String(row[11]).trim() !== fKatL) return;
                        if (fSourceBy !== '' && rowSourceBy !== fSourceBy) return;
                        if (!def.keys.some(k => rowLUpper.includes(k))) return;

                        const isSgh = isSanggahanDiterima(row);
                        if (rowBlnUpper === upperA && rowDayNum <= effEndA) {
                            a_all++;
                            if (isSgh) a_sgh++;
                        }
                        if (rowBlnUpper === upperB && rowDayNum <= effEndB) {
                            b_all++;
                            if (isSgh) b_sgh++;
                        }
                    });

                    const a_net = a_all - a_sgh;
                    const b_net = b_all - b_sgh;
                    let a = a_all, b = b_all;
                    if (fStatusSgh === 'net') { a = a_net; b = b_net; }
                    else if (fStatusSgh === 'only_sanggahan') { a = a_sgh; b = b_sgh; }

                    const catDelta = CU.computeDeltaAndPct(a, b);
                    return { label: def.label, a, b, a_all, b_all, a_sgh, b_sgh, a_net, b_net, status: catDelta.status, pct: catDelta.pct };
                });

                const naikList = catResults.filter(c => c.status === 'naik').sort((x, y) => (y.b - y.a) - (x.b - x.a) || y.pct - x.pct);
                const turunList = catResults.filter(c => c.status === 'turun').sort((x, y) => (y.a - y.b) - (x.a - x.b) || Math.abs(y.pct) - Math.abs(x.pct));

                cmpLastFilteredData = {
                    ...agg,
                    bulanA,
                    bulanB,
                    dayStart,
                    dayEnd,
                    statusSgh: fStatusSgh
                };

                if (fStatusSgh === 'net') cmpCurrentChartMetric = 'net';
                else if (fStatusSgh === 'only_sanggahan') cmpCurrentChartMetric = 'sanggahan';
                else cmpCurrentChartMetric = 'all';

                ['Net', 'All', 'Sanggahan'].forEach(m => {
                    const btn = document.getElementById('btnCmpChart' + m);
                    if (btn) btn.classList.toggle('is-active', m.toLowerCase() === cmpCurrentChartMetric.toLowerCase());
                });

                if (window.CompareComponents) {
                    window.CompareComponents.EmptyState.render(false);
                    window.CompareComponents.FilterPerbandingan.updateFilterVisualState({ ...inputs, dayStart, dayEnd }, true);
                    window.CompareComponents.HeroSelisih.render({
                        statusSgh: fStatusSgh,
                        dayStart,
                        dayEnd,
                        bulanA,
                        bulanB,
                        totalA,
                        totalB,
                        totalA_All: agg.totalA_All,
                        totalB_All: agg.totalB_All,
                        totalA_Sanggahan: agg.totalA_Sanggahan,
                        totalB_Sanggahan: agg.totalB_Sanggahan,
                        totalA_Net: agg.totalA_Net,
                        totalB_Net: agg.totalB_Net,
                        netTickets,
                        growthPct,
                        statusKey,
                        dailyAvgA,
                        dailyAvgB,
                        catResults
                    });
                    window.CompareComponents.InsightCard.render({
                        statusSgh: fStatusSgh,
                        dayStart,
                        dayEnd,
                        bulanA,
                        bulanB,
                        totalA,
                        totalB,
                        netTickets,
                        growthPct,
                        statusKey,
                        naikList,
                        turunList
                    });
                    window.CompareComponents.TindakanKorektif.render({
                        bulanB,
                        naikList,
                        turunList,
                        catResults
                    });
                    window.CompareComponents.PengaruhSanggahan.render({
                        statusSgh: fStatusSgh,
                        bulanA,
                        bulanB,
                        totalA_All: agg.totalA_All,
                        totalA_Sanggahan: agg.totalA_Sanggahan,
                        totalA_Net: agg.totalA_Net,
                        totalB_All: agg.totalB_All,
                        totalB_Sanggahan: agg.totalB_Sanggahan,
                        totalB_Net: agg.totalB_Net
                    });
                    renderCompareRangeChart();
                    window.CompareComponents.TabelKategori.render({
                        catResults,
                        statusSgh: fStatusSgh,
                        bulanA,
                        bulanB,
                        dayStart,
                        dayEnd
                    });
                }

                const ovStage = document.getElementById('compareOverviewStage');
                const sghStage = document.getElementById('compareSanggahanSection');
                const chartStage = document.getElementById('compareChartRow');
                const catStage = document.getElementById('compareCategoryRow');
                if (ovStage) ovStage.style.display = 'block';
                if (sghStage) sghStage.style.display = 'block';
                if (chartStage) chartStage.style.display = 'block';
                if (catStage) catStage.style.display = 'block';
                if (typeof setCompareSkeleton === 'function') setCompareSkeleton(false);
            };

            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!skipSkeleton && !reducedMotion && typeof setCompareSkeleton === 'function') {
                if (window.CompareComponents && window.CompareComponents.EmptyState) {
                    window.CompareComponents.EmptyState.render(false);
                }
                setCompareSkeleton(true);
                setTimeout(runCalc, 110);
            } else {
                runCalc();
            }
        }

        function renderBreakdownTable(data) {
            const bulanA = document.getElementById('bdTrendBulanA') ? document.getElementById('bdTrendBulanA').value.trim() : '';
            const bulanB = document.getElementById('bdTrendBulanB') ? document.getElementById('bdTrendBulanB').value.trim() : '';
            const fTgl = document.getElementById('filBdTanggal') ? document.getElementById('filBdTanggal').value.trim() : '';
            const fThn = document.getElementById('filBdTahun') ? document.getElementById('filBdTahun').value.trim() : '';
            const bdUnits = getSelectedUnits('filBdUnit');
            const fKatL = document.getElementById('filBdKategoriL') ? document.getElementById('filBdKategoriL').value.trim() : '';
            const fSourceBy = document.getElementById('filBdSourceBy') ? document.getElementById('filBdSourceBy').value.trim() : '';
            const fSpv = document.getElementById('filBdSpv') ? document.getElementById('filBdSpv').value.trim() : '';
            const fTl = document.getElementById('filBdTl') ? document.getElementById('filBdTl').value.trim() : '';
            const fKip = document.getElementById('filBdKip') ? document.getElementById('filBdKip').value.trim() : '';
            const sAgentName = document.getElementById('searchBreakdownAgentName') ? document.getElementById('searchBreakdownAgentName').value.toLowerCase().trim() : '';
            const sAgentSearchPanel = document.getElementById('filBdAgentSearch') ? document.getElementById('filBdAgentSearch').value.toLowerCase().trim() : '';

            const MONTH_SEQ = [
                'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI',
                'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'
            ];
            let maxDay = 31;
            if (fTgl !== "") {
                const parsed = parseInt(fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            } else if (bulanB !== "") {
                let maxObserved = 0;
                const bulanBUpper = bulanB.toUpperCase();
                allRecords.forEach(r => {
                    if (fThn !== "" && String(r[2]).trim() !== fThn) return;
                    if (String(r[1] || '').trim().toUpperCase() !== bulanBUpper) return;
                    const d = parseInt(r[0], 10);
                    if (!isNaN(d) && d > maxObserved) maxObserved = d;
                });
                if (maxObserved > 0) maxDay = maxObserved;
            }

            const thA = document.getElementById('thBdBulanA');
            const thB = document.getElementById('thBdBulanB');
            if (thA) thA.innerText = bulanA || 'Bulan awal';
            if (thB) thB.innerText = bulanB || 'Bulan ini';

            const bulanAUpper = bulanA.toUpperCase();
            const idxA = MONTH_SEQ.indexOf(bulanAUpper);
            const hasPrevMonthData = Boolean(
                bulanA && allRecords.some(r =>
                    String(r[1] || '').trim().toUpperCase() === bulanAUpper &&
                    (fThn === "" || String(r[2]).trim() === fThn)
                )
            );
            const hasHistoryBeforeA = {};
            if (idxA > 0) {
                allRecords.forEach(r => {
                    const ag = String(r[6] || '').trim();
                    if (!ag) return;
                    if (fThn !== "" && String(r[2]).trim() !== fThn) return;
                    const mIdx = MONTH_SEQ.indexOf(String(r[1] || '').trim().toUpperCase());
                    if (mIdx !== -1 && mIdx < idxA) {
                        hasHistoryBeforeA[ag] = true;
                    }
                });
            }

            let compareSource = allRecords.filter(row => {
                let matchUnit = bdUnits.length === 0 || bdUnits.includes(String(row[9]).trim().toUpperCase());
                let matchKatL = fKatL === "" || String(row[11]).trim().toUpperCase() === fKatL.trim().toUpperCase();
                let matchSourceBy = fSourceBy === "" || String(row[15]).trim() === fSourceBy;
                let matchSpv = fSpv === "" || String(row[8]).trim() === fSpv;
                let matchTl = fTl === "" || String(row[7]).trim() === fTl;
                let matchKip = fKip === "" || String(row[10]).trim() === fKip;
                let rowAgent = (row[6] != null) ? String(row[6]).toLowerCase() : '';
                let matchAgentName = (sAgentName === "" || rowAgent.includes(sAgentName)) &&
                                     (sAgentSearchPanel === "" || rowAgent.includes(sAgentSearchPanel));
                let matchThn = fThn === "" || String(row[2]).trim() === fThn;
                let rDate = parseInt(row[0], 10);
                let matchTgl = !isNaN(rDate) && rDate >= 1 && rDate <= maxDay;
                return matchUnit && matchKatL && matchSourceBy && matchSpv && matchTl && matchKip && matchAgentName && matchThn && matchTgl;
            });

            const fStatusSgh = document.getElementById('filBdStatusSanggahan') ? document.getElementById('filBdStatusSanggahan').value : 'all';

            let agentMap = {};
            compareSource.forEach(row => {
                let agent = row[6];
                let unit = row[9];
                let tl = row[7];
                let spv = row[8];
                let bln = String(row[1]).trim();
                if (!agent) return;
                if (bln !== bulanA && bln !== bulanB) return;
                if (!agentMap[agent]) {
                    agentMap[agent] = {
                        unit: unit, tl: tl, spv: spv,
                        a_all: 0, a_sgh: 0, a_net: 0,
                        b_all: 0, b_sgh: 0, b_net: 0,
                        countA: 0, countB: 0
                    };
                }
                const isSgh = isSanggahanDiterima(row);
                if (bln === bulanA) {
                    agentMap[agent].a_all++;
                    if (isSgh) agentMap[agent].a_sgh++;
                    else agentMap[agent].a_net++;
                }
                if (bln === bulanB) {
                    agentMap[agent].b_all++;
                    if (isSgh) agentMap[agent].b_sgh++;
                    else agentMap[agent].b_net++;
                }
            });

            Object.values(agentMap).forEach(info => {
                if (fStatusSgh === 'net') {
                    info.countA = info.a_net;
                    info.countB = info.b_net;
                } else if (fStatusSgh === 'only_sanggahan') {
                    info.countA = info.a_sgh;
                    info.countB = info.b_sgh;
                } else {
                    info.countA = info.a_all;
                    info.countB = info.b_all;
                }
            });

            data.forEach(row => {
                let agent = row[6];
                let unit = row[9];
                let tl = row[7];
                let spv = row[8];
                if (!agent) return;
                if (!agentMap[agent]) {
                    agentMap[agent] = {
                        unit: unit, tl: tl, spv: spv,
                        a_all: 0, a_sgh: 0, a_net: 0,
                        b_all: 0, b_sgh: 0, b_net: 0,
                        countA: 0, countB: 0
                    };
                }
            });

            let dailyMap = {};
            data.forEach(row => {
                let agent = row[6];
                if (!agent) return;
                let tgl = String(row[0]).trim();
                if (!dailyMap[agent]) dailyMap[agent] = {};
                dailyMap[agent][tgl] = (dailyMap[agent][tgl] || 0) + 1;
            });

            let cntTurun = 0, cntNaik = 0, cntStabil = 0, cntNoData = 0;
            let agentList = Object.entries(agentMap).map(([agentName, info]) => {
                const { countA, countB } = info;
                const hadPriorHistory = Boolean(hasHistoryBeforeA[agentName]);
                const hasComparablePrev = hasPrevMonthData && (
                    countA > 0 || (hadPriorHistory && countB > 0)
                );

                let statusKey = 'no_data';
                let pct = 0;
                if (!hasComparablePrev) {
                    statusKey = 'no_data';
                    cntNoData++;
                } else if (countA !== countB) {
                    if (countB > countA) {
                        statusKey = 'naik';
                        pct = countA === 0 ? 100 : Math.round(((countB - countA) / countA) * 100);
                        cntNaik++;
                    } else {
                        statusKey = 'turun';
                        pct = countA === 0 ? -100 : Math.round(((countB - countA) / countA) * 100);
                        cntTurun++;
                    }
                } else {
                    statusKey = 'stabil';
                    cntStabil++;
                }
                let dailyForAgent = dailyMap[agentName] || {};
                let dateKeys = Object.keys(dailyForAgent).sort((a, b) => Number(a) - Number(b));
                let values = dateKeys.map(d => dailyForAgent[d]);
                return { agentName, info, values, statusKey, pct, hasComparablePrev };
            });

            const footNoteEl = document.getElementById('bdTrendFootNote');
            if (footNoteEl) {
                const rangeLabel = `1–${maxDay} ${bulanA || 'Bulan awal'} vs 1–${maxDay} ${bulanB || 'Bulan ini'}`;
                footNoteEl.textContent = `Rentang pembanding: ${rangeLabel} · ${cntTurun.toLocaleString('id-ID')} Turun, ${cntNaik.toLocaleString('id-ID')} Naik, ${cntStabil.toLocaleString('id-ID')} Stabil, ${cntNoData.toLocaleString('id-ID')} Belum ada data. Basis angka mengikuti filter Status sanggahan.`;
            }

            const sortMode = document.getElementById('bdSortMode') ? document.getElementById('bdSortMode').value : 'total_desc';
            if (sortMode === 'total_asc') {
                agentList.sort((a, b) => (a.info.countA + a.info.countB) - (b.info.countA + b.info.countB));
            } else if (sortMode === 'naik' || sortMode === 'turun' || sortMode === 'stabil' || sortMode === 'belum_ada_data') {
                const targetKey = sortMode === 'belum_ada_data' ? 'no_data' : sortMode;
                agentList.sort((a, b) => {
                    const aMatch = a.statusKey === targetKey ? 0 : 1;
                    const bMatch = b.statusKey === targetKey ? 0 : 1;
                    if (aMatch !== bMatch) return aMatch - bMatch;
                    return (b.info.countA + b.info.countB) - (a.info.countA + a.info.countB);
                });
            } else {
                agentList.sort((a, b) => (b.info.countA + b.info.countB) - (a.info.countA + a.info.countB));
            }

            let tbody = document.getElementById('breakdownAgentTable');
            if (!tbody) return;
            tbody.innerHTML = "";

            if (agentList.length === 0) {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada data untuk filter yang dipilih</td></tr>';
                return;
            }

            const buildMonthSub = (valAll, valSgh, valNet) => {
                if (fStatusSgh === 'net') {
                    return valSgh > 0
                        ? `Awal: ${valAll.toLocaleString('id-ID')} · <span class="cmp-sub-ok">Sgh: -${valSgh.toLocaleString('id-ID')}</span>`
                        : `Awal: ${valAll.toLocaleString('id-ID')}`;
                }
                if (fStatusSgh === 'all') {
                    return valSgh > 0
                        ? `Bersih: ${valNet.toLocaleString('id-ID')} · <span class="cmp-sub-ok">Sgh: -${valSgh.toLocaleString('id-ID')}</span>`
                        : `Bersih: ${valNet.toLocaleString('id-ID')}`;
                }
                return `Dari ${valAll.toLocaleString('id-ID')} total temuan`;
            };

            let rowsHtml = agentList.map((item, index) => {
                const { agentName, info, values, statusKey, pct, hasComparablePrev } = item;
                const diff = info.countB - info.countA;

                let growthCell;
                if (statusKey === 'no_data') {
                    growthCell = '<span class="agent-status-pill is-nodata">Belum ada data</span>';
                } else if (statusKey === 'naik') {
                    growthCell = `<span class="agent-status-pill is-not-improve"><i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i> Naik ${Math.abs(pct).toLocaleString('id-ID')}% (+${diff.toLocaleString('id-ID')})</span>`;
                } else if (statusKey === 'turun') {
                    growthCell = `<span class="agent-status-pill is-improve"><i class="fa-solid fa-arrow-trend-down" aria-hidden="true"></i> Turun ${Math.abs(pct).toLocaleString('id-ID')}% (-${Math.abs(diff).toLocaleString('id-ID')})</span>`;
                } else {
                    growthCell = '<span class="agent-status-pill is-nodata"><i class="fa-solid fa-minus" aria-hidden="true"></i> Stabil (0)</span>';
                }

                const colAContent = hasComparablePrev
                    ? `<div class="cmp-cat-main">${info.countA.toLocaleString('id-ID')}</div><div class="cmp-cat-sub">${buildMonthSub(info.a_all, info.a_sgh, info.a_net)}</div>`
                    : `<div class="cmp-cat-main" style="color:var(--muted);" title="Belum ada riwayat temuan pada atau sebelum bulan pembanding">&mdash;</div>`;
                const subB = buildMonthSub(info.b_all, info.b_sgh, info.b_net);

                return `
                    <tr>
                        <td class="tabular" style="color:var(--muted); font-weight:600;">${index + 1}</td>
                        <td style="font-weight:700;">${escapeHtml(agentName)}</td>
                        <td><span class="mata-badge-unit">${escapeHtml(info.unit || '-')}</span></td>
                        <td style="color:var(--muted);">${escapeHtml(info.tl || '-')}</td>
                        <td style="color:var(--muted);">${escapeHtml(info.spv || '-')}</td>
                        <td class="text-center">${colAContent}</td>
                        <td class="text-center">
                            <div class="cmp-cat-main">${info.countB.toLocaleString('id-ID')}</div>
                            <div class="cmp-cat-sub">${subB}</div>
                        </td>
                        <td class="text-center">${growthCell}</td>
                        <td>${buildSparklineSVG(values)}</td>
                        <td class="text-end">
                            <button type="button" class="mata-table-link" onclick="showBreakdownDetail('${escapeJsAttr(agentName)}')">Lihat grafik</button>
                        </td>
                    </tr>
                `;
            }).join('');
            tbody.innerHTML = rowsHtml;
        }

        function downloadBreakdownTemuanExcel() {
            const list = currentBdRawTemuanList && currentBdRawTemuanList.length > 0
                ? currentBdRawTemuanList
                : (currentBreakdownFiltered && currentBreakdownFiltered.length > 0 ? currentBreakdownFiltered : []);

            if (list.length === 0) {
                alert('Tidak ada data temuan untuk diunduh. Silakan sesuaikan filter terlebih dahulu.');
                return;
            }

            ensureXLSXLibrary(function () {
                const headers = [
                    'No', 'Tanggal Input Solver (D)', 'SIAD Agent (F)', 'Nama Agent (G)',
                    'Nama TL (H)', 'Nama SPV (I)', 'Unit Name (J)', 'No Tiket (E)',
                    'KIP (K)', 'Kategori Bad Tiket (L)', 'Detil Bad Tiket (M)',
                    'Notes by Solver (N)', 'Final Status (O)', 'Source by (P)'
                ];

                const rows = list.map((row, idx) => [
                    idx + 1, row[3] || '', row[5] || '', row[6] || '',
                    row[7] || '', row[8] || '', row[9] || '', row[4] || '',
                    row[10] || '', row[11] || '', row[12] || '',
                    maskNotesKolomN(row[13]) || '', row[14] || '', row[15] || ''
                ]);

                const worksheet = XLSX.utils.aoa_to_sheet([headers, ...rows]);
                worksheet['!cols'] = [
                    { wch: 6 }, { wch: 18 }, { wch: 14 }, { wch: 22 },
                    { wch: 18 }, { wch: 18 }, { wch: 16 }, { wch: 14 },
                    { wch: 28 }, { wch: 26 }, { wch: 34 }, { wch: 34 },
                    { wch: 16 }, { wch: 14 }
                ];

                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Temuan Team Insights');

                const tz = new Date();
                const stamp = `${tz.getFullYear()}${String(tz.getMonth() + 1).padStart(2, '0')}${String(tz.getDate()).padStart(2, '0')}_${String(tz.getHours()).padStart(2, '0')}${String(tz.getMinutes()).padStart(2, '0')}`;
                XLSX.writeFile(workbook, `Temuan_Team_Insights_${stamp}.xlsx`);
            });
        }

        function downloadBreakdownTableAsPng() {
            ensureHtml2Canvas(function () {
                const tbl = document.getElementById('breakdownAgentTable');
                const el = tbl ? (tbl.closest('.mata-stage, .dash-section, .card-custom') || tbl) : null;
                if (!el) return;
                const tk = getMataTokens();
                html2canvas(el, {
                    backgroundColor: tk.surface,
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    logging: false
                }).then(canvas => {
                    stampWatermarkOnCanvas(canvas.getContext('2d'), canvas.width, canvas.height);
                    const link = document.createElement('a');
                    link.download = 'Breakdown_Agent.png';
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                }).catch(() => {
                    alert('Gagal membuat gambar tabel. Coba lagi.');
                });
            });
        }

        function fillBreakdownVsMonthSelectors() {
            const selBefore = document.getElementById('bdVsBulanBefore');
            const selAfter = document.getElementById('bdVsBulanAfter');
            if (!selBefore || !selAfter) return;
            selBefore.innerHTML = "";
            selAfter.innerHTML = "";
            bulanTerurutGlobal.forEach((val) => {
                if (val && val.toString().trim() !== "") {
                    selBefore.options[selBefore.options.length] = new Option(val, val);
                    selAfter.options[selAfter.options.length] = new Option(val, val);
                }
            });

            const mainBlnA = document.getElementById('bdTrendBulanA') ? document.getElementById('bdTrendBulanA').value.trim() : '';
            const mainBlnB = document.getElementById('bdTrendBulanB') ? document.getElementById('bdTrendBulanB').value.trim() : '';

            if (mainBlnA && [...selBefore.options].some(o => o.value === mainBlnA)) {
                selBefore.value = mainBlnA;
            } else if (selBefore.options.length >= 2) {
                selBefore.selectedIndex = selBefore.options.length - 2;
            } else if (selBefore.options.length > 0) {
                selBefore.selectedIndex = 0;
            }

            if (mainBlnB && [...selAfter.options].some(o => o.value === mainBlnB)) {
                selAfter.value = mainBlnB;
            } else if (selAfter.options.length > 0) {
                selAfter.selectedIndex = selAfter.options.length - 1;
            }
        }

        function renderBreakdownVsChart(agentName) {
            if (!agentName) return;

            const vsBefore = document.getElementById('bdVsBulanBefore') ? document.getElementById('bdVsBulanBefore').value.trim() : '';
            const vsAfter = document.getElementById('bdVsBulanAfter') ? document.getElementById('bdVsBulanAfter').value.trim() : '';
            const fTgl = document.getElementById('filBdTanggal') ? document.getElementById('filBdTanggal').value.trim() : '';
            const fThn = document.getElementById('filBdTahun') ? document.getElementById('filBdTahun').value.trim() : '';
            const bdUnits = getSelectedUnits('filBdUnit');
            const fKatL = document.getElementById('filBdKategoriL') ? document.getElementById('filBdKategoriL').value.trim().toUpperCase() : '';
            const fSourceBy = document.getElementById('filBdSourceBy') ? document.getElementById('filBdSourceBy').value.trim().toUpperCase() : '';
            const fStatusSgh = document.getElementById('filBdStatusSanggahan') ? document.getElementById('filBdStatusSanggahan').value : 'all';

            const keyB = document.getElementById('bdModalKeyBefore');
            const keyA = document.getElementById('bdModalKeyAfter');
            if (keyB) keyB.textContent = vsBefore || 'Bulan sebelumnya';
            if (keyA) keyA.textContent = vsAfter || 'Bulan ini';

            let maxDay = 31;
            if (fTgl !== "") {
                const parsed = parseInt(fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            }

            let targetDates = Array.from({ length: maxDay }, (_, i) => String(i + 1));

            const infoEl = document.getElementById('modalBreakdownFilterInfo');
            if (infoEl) {
                const rangeText = fTgl !== "" ? `Periode tanggal 1 sampai ${maxDay}` : 'Semua tanggal (1 sampai 31)';
                infoEl.textContent = fThn ? `${rangeText}, tahun ${fThn}` : rangeText;
            }

            let countsBefore = {}, countsAfter = {};
            targetDates.forEach(d => { countsBefore[d] = 0; countsAfter[d] = 0; });
            let sumBefore = 0, sumAfter = 0;

            allRecords.forEach(row => {
                let rowAgent = String(row[6]).trim();
                if (rowAgent !== agentName) return;
                if (fStatusSgh === 'net' && isSanggahanDiterima(row)) return;
                if (fStatusSgh === 'only_sanggahan' && !isSanggahanDiterima(row)) return;

                let rowTgl = String(row[0]).trim();
                let rowBln = String(row[1]).trim();
                let rowThn = String(row[2]).trim();
                let rowUnit = String(row[9]).trim().toUpperCase();
                let rowL = String(row[11]).trim().toUpperCase();
                let rowSourceBy = String(row[15]).trim().toUpperCase();

                let rDate = parseInt(rowTgl, 10);
                let matchTgl = (fTgl === "" || (!isNaN(rDate) && rDate >= 1 && rDate <= maxDay));
                let matchThn = (fThn === "" || rowThn === fThn);
                let matchUnit = (bdUnits.length === 0 || bdUnits.includes(rowUnit));
                let matchL = (fKatL === "" || rowL === fKatL);
                let matchSourceBy = (fSourceBy === "" || rowSourceBy === fSourceBy);

                if (matchTgl && matchThn && matchUnit && matchL && matchSourceBy) {
                    if (rowBln === vsBefore && countsBefore[rowTgl] !== undefined) {
                        countsBefore[rowTgl]++;
                        sumBefore++;
                    }
                    if (rowBln === vsAfter && countsAfter[rowTgl] !== undefined) {
                        countsAfter[rowTgl]++;
                        sumAfter++;
                    }
                }
            });

            const totalCountEl = document.getElementById('modalBreakdownTotalCount');
            if (totalCountEl) {
                totalCountEl.innerHTML = `${escapeHtml(vsBefore || 'Bulan awal')}: <strong>${sumBefore.toLocaleString('id-ID')}</strong> tiket, ${escapeHtml(vsAfter || 'Bulan ini')}: <strong style="color:var(--bad);">${sumAfter.toLocaleString('id-ID')}</strong> tiket`;
            }

            renderDualMonthComparisonChart(
                'chartBreakdownVs',
                'breakdownVs',
                targetDates,
                vsBefore || 'Bulan sebelumnya',
                targetDates.map(d => countsBefore[d]),
                vsAfter || 'Bulan ini',
                targetDates.map(d => countsAfter[d])
            );
        }

        function showBreakdownDetail(agentName) {
            currentBreakdownAgentName = agentName;

            const titleEl = document.getElementById('modalBreakdownTitle');
            if (titleEl) titleEl.innerText = 'Perbandingan bulanan: ' + agentName;
            const subEl = document.getElementById('modalBreakdownSubtitle');
            if (subEl) subEl.innerText = 'Perbandingan jumlah temuan antar dua bulan pada tanggal yang sama';

            fillBreakdownVsMonthSelectors();
            renderBreakdownVsChart(agentName);

            breakdownModalBootstrap.show();
        }

        // ===================== BREAKDOWN KIP LOGIC & SUMMARIZE ENGINE =====================
        let isBreakdownKipInitialized = false;
        let kipCurrentFilteredRecords = [];
        let kipAggregatedData = [];
        let kipDisplayedData = [];
        let kipCurrentPage = 1;
        let kipPageSize = 25;
        let lastKipExecutiveSummaryText = '';
        let hasSearchedKip = false;

        function initBreakdownKip() {
            isBreakdownKipInitialized = true;
            populateBreakdownKipFilters();
        }

        function toggleKipFilterDrawer(forceState) {
            const drawer = document.getElementById('kipFilterDrawer');
            const btn = document.getElementById('btnToggleKipFilter');
            if (!drawer || !btn) return;
            const willOpen = (typeof forceState === 'boolean') ? forceState : drawer.hasAttribute('hidden');
            if (willOpen) {
                drawer.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
                btn.textContent = 'Sembunyikan filter';
            } else {
                drawer.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
                btn.textContent = 'Tampilkan filter';
            }
        }

        function applyAndCloseKipFilter() {
            handleCariBreakdownKip();
        }

        function removeKipFilterChip(key) {
            if (key === 'tanggal') { const el = document.getElementById('filKipTanggal'); if (el) el.value = ''; }
            else if (key === 'bulan') { const el = document.getElementById('filKipBulan'); if (el) el.value = ''; }
            else if (key === 'tahun') { const el = document.getElementById('filKipTahun'); if (el) el.value = ''; }
            else if (key === 'unit') { clearUnitMultiSelect('filKipUnit'); }
            else if (key === 'sumber') { const el = document.getElementById('filKipSourceBy'); if (el) el.value = ''; }
            else if (key === 'kategori') { const el = document.getElementById('filKipKategoriL'); if (el) el.value = ''; }
            else if (key === 'kip') { const el = document.getElementById('filKipNama'); if (el) el.value = ''; }
            else if (key === 'keyword') { const el = document.getElementById('searchKipInput'); if (el) el.value = ''; }
            filterAndRenderBreakdownKip();
        }

        function populateBreakdownKipFilters() {
            if (!allRecords || allRecords.length === 0) return;

            const listL = [...new Set(allRecords.map(r => r[11]).filter(x => x && String(x).trim() !== ""))].sort();
            const selKatL = document.getElementById('filKipKategoriL');
            if (selKatL) {
                const curVal = selKatL.value;
                selKatL.innerHTML = '<option value="">Semua kategori</option>';
                listL.forEach(val => {
                    selKatL.options[selKatL.options.length] = new Option(formatCategoryDisplay(val), val);
                });
                if (curVal) selKatL.value = curVal;
            }

            const listKip = [...new Set(allRecords.map(r => r[10]).filter(x => x && String(x).trim() !== ""))].sort();
            const selKip = document.getElementById('filKipNama');
            if (selKip) {
                const curVal = selKip.value;
                selKip.innerHTML = '<option value="">Semua KIP</option>';
                listKip.forEach(val => {
                    selKip.options[selKip.options.length] = new Option(val, val);
                });
                if (curVal) selKip.value = curVal;
            }
        }

        function handleCariBreakdownKip() {
            const btn = document.getElementById('btnCariBreakdownKip');
            const originalText = btn ? btn.textContent : 'Terapkan filter';
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Memuat...';
            }
            if (typeof setKipInsightsSkeleton === 'function') setKipInsightsSkeleton(true);

            setTimeout(function () {
                try {
                    hasSearchedKip = true;
                    filterAndRenderBreakdownKip();
                    const emptyState = document.getElementById('kipEmptyState');
                    const resultContainer = document.getElementById('kipResultContainer');
                    if (emptyState) emptyState.style.display = 'none';
                    if (resultContainer) resultContainer.style.display = 'block';
                } catch (err) {
                    console.error('Error executing filterAndRenderBreakdownKip:', err);
                } finally {
                    if (typeof setKipInsightsSkeleton === 'function') setKipInsightsSkeleton(false);
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                }
            }, 25);
        }

        function resetBreakdownKipFilters() {
            const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v; };
            setVal('filKipTanggal', '');
            setVal('filKipBulan', '');
            setVal('filKipTahun', '');
            clearUnitMultiSelect('filKipUnit');
            setVal('filKipSourceBy', '');
            setVal('filKipKategoriL', '');
            setVal('filKipNama', '');
            setVal('filKipStatusSanggahan', 'all');
            setVal('searchKipInput', '');
            setVal('searchKipTable', '');
            kipCurrentPage = 1;
            kipCurrentFilteredRecords = [];
            kipAggregatedData = [];
            kipDisplayedData = [];
            lastKipExecutiveSummaryText = '';
            hasSearchedKip = false;
            populateBreakdownKipFilters();
            if (typeof setKipInsightsSkeleton === 'function') setKipInsightsSkeleton(false);

            const emptyState = document.getElementById('kipEmptyState');
            const resultContainer = document.getElementById('kipResultContainer');
            if (emptyState) emptyState.style.display = 'block';
            if (resultContainer) resultContainer.style.display = 'none';

            const btnCopy = document.getElementById('btnCopyKipSummary');
            const btnExport = document.getElementById('btnExportKipExcel');
            if (btnCopy) btnCopy.disabled = true;
            if (btnExport) btnExport.disabled = true;

            const headerSubEl = document.getElementById('kipHeaderSubtitle');
            if (headerSubEl) headerSubEl.textContent = 'Pilih filter dan tekan Terapkan filter untuk menampilkan analisis KIP';

            const summaryEl = document.getElementById('kipFilterSummary');
            if (summaryEl) summaryEl.innerHTML = 'Belum ada analisis KIP ditampilkan. Atur filter di bawah lalu tekan <strong>Terapkan filter</strong>.';

            const basisEl = document.getElementById('kipBasisBadge');
            if (basisEl) basisEl.textContent = 'Basis: Temuan awal';

            const chipsWrap = document.getElementById('kipActiveFilterChipsWrap');
            if (chipsWrap) chipsWrap.style.display = 'none';
            if (typeof renderActiveFilterChips === 'function') {
                renderActiveFilterChips('kipActiveFilterChips', [], removeKipFilterChip);
            }
        }

        function toggleKipRankFilter(kipName) {
            const selKip = document.getElementById('filKipNama');
            if (!selKip) return;
            selKip.value = (selKip.value === kipName) ? '' : kipName;
            filterAndRenderBreakdownKip();
            const tblSec = document.getElementById('sectionKipTable');
            if (tblSec && selKip.value) {
                const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                tblSec.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'nearest' });
            }
        }

        function summarizeKipEntries(textArray, maxItems) {
            if (!textArray || textArray.length === 0) return { items: [], remaining: 0 };
            const freq = {};
            const labelVariants = {};

            textArray.forEach(txt => {
                if (!txt) return;
                let clean = String(txt).trim();
                if (!clean || clean === '-' || clean.toLowerCase() === 'null') return;
                clean = clean.replace(/\s+/g, ' ').replace(/[.,;:!?]+$/, '').trim();
                if (!clean) return;

                const normKey = clean.toLowerCase();
                freq[normKey] = (freq[normKey] || 0) + 1;
                if (!labelVariants[normKey]) labelVariants[normKey] = {};
                labelVariants[normKey][clean] = (labelVariants[normKey][clean] || 0) + 1;
            });

            const sorted = Object.entries(freq).sort((a, b) => b[1] - a[1]);
            if (sorted.length === 0) return { items: [], remaining: 0 };

            const limit = maxItems || 2;
            const items = sorted.slice(0, limit).map(([normKey, totalCount]) => {
                const variants = labelVariants[normKey] || {};
                const bestPhrase = Object.entries(variants).sort((a, b) => b[1] - a[1])[0][0];
                return { phrase: bestPhrase, count: totalCount };
            });

            return { items, remaining: Math.max(0, sorted.length - limit) };
        }

        function summarizeKipTexts(textArray, maxItems) {
            const res = summarizeKipEntries(textArray, maxItems);
            if (res.items.length === 0) return ['-'];
            const out = res.items.map(it => it.count > 1 ? `${it.phrase} (${it.count.toLocaleString('id-ID')}x)` : it.phrase);
            if (res.remaining > 0) out.push(`+${res.remaining.toLocaleString('id-ID')} pola lainnya`);
            return out;
        }

        function filterAndRenderBreakdownKip() {
            if (!allRecords || allRecords.length === 0) return;
            if (typeof setKipInsightsSkeleton === 'function') setKipInsightsSkeleton(false);

            const fTgl = (document.getElementById('filKipTanggal')?.value || '').trim();
            const fBlnRaw = (document.getElementById('filKipBulan')?.value || '').trim();
            const fBln = fBlnRaw.toUpperCase();
            const fThn = (document.getElementById('filKipTahun')?.value || '').trim();
            const kipUnits = getSelectedUnits('filKipUnit');
            const fSrc = (document.getElementById('filKipSourceBy')?.value || '').trim();
            const fKatL = (document.getElementById('filKipKategoriL')?.value || '').trim();
            const fKip = (document.getElementById('filKipNama')?.value || '').trim();
            const fStatusSgh = (document.getElementById('filKipStatusSanggahan')?.value || 'all').trim();
            const fSearch = (document.getElementById('searchKipInput')?.value || '').trim().toLowerCase();

            const activeFiltersObj = {
                fTgl, fBln: fBlnRaw, fThn, kipUnits, fSrc, fKatL, fKip, fStatusSgh, fSearch
            };

            if (window.KipComponents && window.KipComponents.FilterPanel) {
                window.KipComponents.FilterPanel.render(activeFiltersObj, removeKipFilterChip);
            }

            let maxDay = 31;
            if (fTgl !== "") {
                const parsed = parseInt(fTgl, 10);
                if (!isNaN(parsed) && parsed >= 1 && parsed <= 31) maxDay = parsed;
            }

            const kipBaseFiltered = allRecords.filter(row => {
                let rDate = parseInt(row[0], 10);
                let matchTgl = fTgl === "" || (!isNaN(rDate) && rDate >= 1 && rDate <= maxDay);
                if (!matchTgl) return false;
                if (fBln && String(row[1]).trim().toUpperCase() !== fBln) return false;
                if (fThn && String(row[2]).trim() !== fThn) return false;
                if (kipUnits.length > 0 && !kipUnits.includes(String(row[9]).trim().toUpperCase())) return false;
                if (fSrc && String(row[15]).trim() !== fSrc) return false;
                if (fKatL && String(row[11]).trim() !== fKatL) return false;
                if (fKip && String(row[10]).trim() !== fKip) return false;

                if (fSearch) {
                    const kipText = String(row[10] || '').toLowerCase();
                    const katText = String(row[11] || '').toLowerCase();
                    const detilText = String(row[12] || '').toLowerCase();
                    const notesText = String(row[13] || '').toLowerCase();
                    if (!kipText.includes(fSearch) && !katText.includes(fSearch) && !detilText.includes(fSearch) && !notesText.includes(fSearch)) {
                        return false;
                    }
                }
                return true;
            });

            kipCurrentFilteredRecords = kipBaseFiltered.filter(row => {
                if (fStatusSgh === 'net' && isSanggahanDiterima(row)) return false;
                if (fStatusSgh === 'only_sanggahan' && !isSanggahanDiterima(row)) return false;
                return true;
            });

            window.kipCurrentStatusSgh = fStatusSgh;
            const groupBaseStats = {};
            const kipBaseStats = {};
            const catBaseStats = {};
            let scopeAll = 0, scopeSgh = 0, scopeNet = 0;

            kipBaseFiltered.forEach(row => {
                const kip = (row[10] && String(row[10]).trim() !== '') ? String(row[10]).trim() : '(Tanpa KIP)';
                const katL = (row[11] && String(row[11]).trim() !== '') ? String(row[11]).trim() : '(Tanpa kategori)';
                const key = kip + '____' + katL;
                const isSgh = isSanggahanDiterima(row);

                scopeAll++;
                if (isSgh) scopeSgh++; else scopeNet++;

                if (!groupBaseStats[key]) groupBaseStats[key] = { all: 0, sgh: 0, net: 0 };
                groupBaseStats[key].all++;
                if (isSgh) groupBaseStats[key].sgh++; else groupBaseStats[key].net++;

                if (!kipBaseStats[kip]) kipBaseStats[kip] = { all: 0, sgh: 0, net: 0 };
                kipBaseStats[kip].all++;
                if (isSgh) kipBaseStats[kip].sgh++; else kipBaseStats[kip].net++;

                if (!catBaseStats[katL]) catBaseStats[katL] = { all: 0, sgh: 0, net: 0 };
                catBaseStats[katL].all++;
                if (isSgh) catBaseStats[katL].sgh++; else catBaseStats[katL].net++;
            });

            window.kipBaseRankStats = { kipBaseStats, catBaseStats };

            const mapGroup = {};
            const kipTotalMap = {};
            const categoryTotalMap = {};

            kipCurrentFilteredRecords.forEach(row => {
                const kip = (row[10] && String(row[10]).trim() !== '') ? String(row[10]).trim() : '(Tanpa KIP)';
                const katL = (row[11] && String(row[11]).trim() !== '') ? String(row[11]).trim() : '(Tanpa kategori)';
                const detilM = row[12] ? String(row[12]).trim() : '';
                const notesN = row[13] ? maskNotesKolomN(String(row[13]).trim()) : '';

                const key = kip + '____' + katL;
                if (!mapGroup[key]) {
                    const bs = groupBaseStats[key] || { all: 0, sgh: 0, net: 0 };
                    mapGroup[key] = {
                        key: key,
                        kip: kip,
                        kategoriL: katL,
                        count: 0,
                        countAll: bs.all,
                        countSgh: bs.sgh,
                        countNet: bs.net,
                        details: [],
                        notes: [],
                        matchedRows: []
                    };
                }
                mapGroup[key].count++;
                if (detilM && detilM !== '-') mapGroup[key].details.push(detilM);
                if (notesN && notesN !== '-') mapGroup[key].notes.push(notesN);
                mapGroup[key].matchedRows.push(row);

                kipTotalMap[kip] = (kipTotalMap[kip] || 0) + 1;
                categoryTotalMap[katL] = (categoryTotalMap[katL] || 0) + 1;
            });

            kipAggregatedData = Object.values(mapGroup).sort((a, b) => b.count - a.count);

            const execFilterLabelEl = document.getElementById('kipExecFilterLabel');
            if (execFilterLabelEl) {
                const summaryEl = document.getElementById('kipFilterSummary');
                execFilterLabelEl.innerText = summaryEl ? summaryEl.textContent : 'Semua data';
            }

            const totalTickets = kipCurrentFilteredRecords.length;
            const sortedKips = window.KipFormat.sortEntriesDesc(kipTotalMap);
            const totalUniqueKips = sortedKips.length;
            const topKipEntry = sortedKips[0] || ['-', 0];

            const baseCategories = (typeof BAD_TICKET_CATEGORIES !== 'undefined')
                ? BAD_TICKET_CATEGORIES
                : Object.keys(categoryTotalMap);
            const sortedCategories = [...new Set([...baseCategories, ...Object.keys(categoryTotalMap)])]
                .map(k => [k, categoryTotalMap[k] || 0])
                .sort((a, b) => b[1] - a[1]);
            const topKatEntry = sortedCategories[0] || ['-', 0];
            const topKatDisplay = formatCategoryDisplay(topKatEntry[0]);
            const topKatPctText = window.KipFormat.fmtIdPct(topKatEntry[1], totalTickets);

            const allDetails = [];
            const allNotes = [];
            kipCurrentFilteredRecords.forEach(r => {
                if (r[12] && r[12] !== '-') allDetails.push(r[12]);
                if (r[13] && r[13] !== '-') allNotes.push(maskNotesKolomN(r[13]));
            });
            const detailSummary = summarizeKipEntries(allDetails, 3);
            const notesSummary = summarizeKipEntries(allNotes, 3);

            if (window.KipComponents) {
                window.KipComponents.HeroKip.render({
                    statusSgh: fStatusSgh,
                    totalTickets,
                    scopeAll,
                    scopeSgh,
                    scopeNet,
                    totalUniqueKips,
                    topKipEntry,
                    topKatEntry,
                    sortedCategories
                });

                window.KipComponents.RingkasanAkarMasalah.render({
                    statusSgh: fStatusSgh,
                    totalTickets,
                    scopeAll,
                    scopeSgh,
                    scopeNet,
                    totalUniqueKips,
                    sortedKips,
                    topKatDisplay,
                    topKatPctText,
                    detailSummary,
                    notesSummary
                });

                window.KipComponents.TindakanKorektif.render({
                    totalTickets,
                    topKipName: topKipEntry[0],
                    topKatDisplay
                });

                window.KipComponents.DaftarBarKip.render({
                    kipTotalMap,
                    kipBaseStats,
                    statusSgh: fStatusSgh,
                    activeKipFilter: fKip,
                    allKipTotalForScale: sortedKips[0] ? sortedKips[0][1] : 1
                });

                window.KipComponents.SebaranKategori.render({
                    categoryTotalMap,
                    catBaseStats,
                    statusSgh: fStatusSgh,
                    baseCategories,
                    activeKatFilter: fKatL,
                    allCatMaxForScale: sortedCategories[0] ? sortedCategories[0][1] : 1
                });
            }

            const plainDetail = summarizeKipTexts(allDetails, 3);
            const plainNotes = summarizeKipTexts(allNotes, 3);
            lastKipExecutiveSummaryText = totalTickets === 0 ? '' : `RINGKASAN KIP INSIGHTS
Lingkup: ${document.getElementById('kipExecFilterLabel')?.innerText || 'Aktif'}
- Total temuan (${window.KipFormat.getBasisMeta(fStatusSgh).shortLabel}): ${totalTickets.toLocaleString('id-ID')} tiket
- Jumlah KIP terdampak: ${totalUniqueKips.toLocaleString('id-ID')} KIP
- KIP tertinggi: ${topKipEntry[0]} (${topKipEntry[1].toLocaleString('id-ID')} tiket, ${window.KipFormat.fmtIdPct(topKipEntry[1], totalTickets)})
- Kategori dominan: ${topKatDisplay} (${topKatEntry[1].toLocaleString('id-ID')} tiket, ${topKatPctText})

Detail kesalahan paling berulang:
${plainDetail.map(d => '- ' + d).join('\n')}

Catatan solver:
${plainNotes.map(n => '- ' + n).join('\n')}

Suggest tindakan korektif:
1. Review bersama agent khusus KIP ${topKipEntry[0]}
2. Verifikasi kelengkapan input kategori: ${topKatDisplay}
3. Sampling berkala oleh team leader pada KIP temuan tertinggi`;

            kipCurrentPage = 1;
            handleKipTableSearch();

            const emptyState = document.getElementById('kipEmptyState');
            const resultContainer = document.getElementById('kipResultContainer');
            if (emptyState) emptyState.style.display = 'none';
            if (resultContainer) resultContainer.style.display = 'block';
        }

        function copyKipExecutiveSummary() {
            if (!lastKipExecutiveSummaryText) {
                alert('Tidak ada rangkuman yang tersedia untuk disalin.');
                return;
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(lastKipExecutiveSummaryText).then(() => {
                    alert('Rangkuman KIP Insights berhasil disalin.');
                }).catch(() => {
                    fallbackCopyText(lastKipExecutiveSummaryText);
                });
            } else {
                fallbackCopyText(lastKipExecutiveSummaryText);
            }
        }

        function fallbackCopyText(text) {
            const tempTextArea = document.createElement('textarea');
            tempTextArea.value = text;
            document.body.appendChild(tempTextArea);
            tempTextArea.select();
            document.execCommand('copy');
            document.body.removeChild(tempTextArea);
            alert('Rangkuman KIP Insights berhasil disalin.');
        }

        function handleKipTableSearch() {
            const searchVal = (document.getElementById('searchKipTable')?.value || '').trim().toLowerCase();
            if (!searchVal) {
                kipDisplayedData = [...kipAggregatedData];
            } else {
                kipDisplayedData = kipAggregatedData.filter(item => {
                    const kipMatch = item.kip.toLowerCase().includes(searchVal);
                    const katMatch = item.kategoriL.toLowerCase().includes(searchVal);
                    const detilMatch = item.details.some(d => d.toLowerCase().includes(searchVal));
                    const notesMatch = item.notes.some(n => n.toLowerCase().includes(searchVal));
                    return kipMatch || katMatch || detilMatch || notesMatch;
                });
            }
            kipCurrentPage = 1;
            renderKipTable();
        }

        function handleKipPageSizeChange() {
            const el = document.getElementById('kipTablePageSize');
            if (el) {
                kipPageSize = parseInt(el.value, 10) || 25;
            }
            kipCurrentPage = 1;
            renderKipTable();
        }

        function renderKipTable() {
            if (window.KipComponents && window.KipComponents.TabelKipKategori) {
                window.KipComponents.TabelKipKategori.render({
                    displayedData: kipDisplayedData,
                    allAggregatedData: kipAggregatedData,
                    totalFilteredTickets: kipCurrentFilteredRecords.length,
                    currentPage: kipCurrentPage,
                    pageSize: kipPageSize,
                    statusSgh: window.kipCurrentStatusSgh || 'all',
                    summarizeEntriesFn: summarizeKipEntries
                });
            }
        }

        function goToKipPage(pageNumber) {
            const totalPages = Math.ceil(kipDisplayedData.length / kipPageSize) || 1;
            if (pageNumber < 1 || pageNumber > totalPages) return;
            kipCurrentPage = pageNumber;
            renderKipTable();
        }

        function showKipPopupDetail(kipName, kategoriName) {
            const titleEl = document.getElementById('modalAgentTitle');
            if (titleEl) {
                titleEl.innerText = `Detail temuan KIP: ${kipName} (${formatCategoryDisplay(kategoriName)})`;
            }

            const matchedTickets = kipCurrentFilteredRecords.filter(r => {
                const rKip = (r[10] && String(r[10]).trim() !== '') ? String(r[10]).trim() : '(Tanpa KIP)';
                const rKat = (r[11] && String(r[11]).trim() !== '') ? String(r[11]).trim() : '(Tanpa kategori)';
                return rKip === kipName && rKat === kategoriName;
            });

            const countEl = document.getElementById('modalTotalCount');
            if (countEl) countEl.innerText = `Total: ${matchedTickets.length.toLocaleString('id-ID')} tiket`;

            const tbody = document.getElementById('modalTableBody');
            if (tbody) {
                tbody.innerHTML = '';
                matchedTickets.forEach(row => {
                    const isSgh = isSanggahanDiterima(row);
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="tabular" style="color:var(--muted); white-space:nowrap;">${escapeHtml(row[3]) || '-'}</td>
                        <td class="tabular" style="color:var(--muted);">${escapeHtml(row[5]) || '-'}</td>
                        <td style="font-weight:500;">${escapeHtml(row[6]) || '-'}</td>
                        <td style="color:var(--muted);">${escapeHtml(row[7]) || '-'}</td>
                        <td style="color:var(--muted);">${escapeHtml(row[8]) || '-'}</td>
                        <td style="color:var(--muted);">${escapeHtml(row[9]) || '-'}</td>
                        <td class="tabular" style="font-weight:500; white-space:nowrap;">${escapeHtml(row[4]) || '-'}</td>
                        <td>${escapeHtml(row[10]) || '-'}</td>
                        <td style="color:var(--bad); font-weight:500;">${escapeHtml(formatCategoryDisplay(row[11] || '-'))}</td>
                        <td class="col-detil-m">${escapeHtml(row[12]) || '-'}</td>
                        <td class="col-notes-n" style="color:var(--muted);">${escapeHtml(maskNotesKolomN(row[13])) || '-'}</td>
                        <td>${isSgh ? '<span class="bd-status-ok">Sanggahan diterima</span>' : '<span style="color:var(--muted);">' + (escapeHtml(row[14]) || '-') + '</span>'}</td>
                        <td style="color:var(--muted);">${escapeHtml(row[15]) || '-'}</td>
                    `;
                    tbody.appendChild(tr);
                });
            }

            applyAgentDetailColumnVisibility();
            agentModalBootstrap.show();
        }

        function downloadKipBreakdownExcel() {
            if (!kipDisplayedData || kipDisplayedData.length === 0) {
                alert('Tidak ada data KIP yang tersedia untuk diunduh.');
                return;
            }

            ensureXLSXLibrary(function () {
                const headers = [
                    'No',
                    'KIP (Kolom K)',
                    'Kategori Bad Tiket (Kolom L)',
                    'Jumlah Tiket',
                    'Persentase Kontribusi (%)',
                    'Ringkasan Detail Bad Tiket (Kolom M)',
                    'Ringkasan Notes by Solver (Kolom N)'
                ];

                const totalFiltered = kipCurrentFilteredRecords.length || 1;
                const rows = kipDisplayedData.map((row, idx) => {
                    const pct = ((row.count / totalFiltered) * 100).toFixed(1).replace('.', ',') + '%';
                    const detilPlain = summarizeKipTexts(row.details, 3).join('; ');
                    const notesPlain = summarizeKipTexts(row.notes, 3).join('; ');

                    return [
                        idx + 1,
                        row.kip,
                        row.kategoriL,
                        row.count,
                        pct,
                        detilPlain,
                        notesPlain
                    ];
                });

                const worksheet = XLSX.utils.aoa_to_sheet([headers, ...rows]);
                worksheet['!cols'] = [
                    { wch: 6 },
                    { wch: 32 },
                    { wch: 28 },
                    { wch: 14 },
                    { wch: 24 },
                    { wch: 45 },
                    { wch: 45 }
                ];

                const workbook = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Breakdown KIP');

                const tz = new Date();
                const stamp = `${tz.getFullYear()}${String(tz.getMonth() + 1).padStart(2, '0')}${String(tz.getDate()).padStart(2, '0')}_${String(tz.getHours()).padStart(2, '0')}${String(tz.getMinutes()).padStart(2, '0')}`;
                XLSX.writeFile(workbook, `Breakdown_KIP_${stamp}.xlsx`);
            });
        }

    </script>
</body>

</html>