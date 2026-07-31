<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_login_status']) || $_SESSION['user_login_status'] != 1) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USA IEA Admin - Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        :root {
            --usa-sidebar-open: 292px;
            --usa-sidebar-close: 82px;

            --usa-bg: #ffffff;
            --usa-bg-soft: #f8fafc;
            --usa-card: #ffffff;
            --usa-text: #111827;
            --usa-muted: #6b7280;
            --usa-border: #e5e7eb;
            --usa-active: #2563eb;
            --usa-active-dark: #1d4ed8;
            --usa-active-soft: rgba(37, 99, 235, 0.10);
            --usa-green: #22c55e;
            --usa-danger: #ef4444;
            --usa-purple: #7c3aed;
            --usa-orange: #f97316;

            --usa-shadow: 0 22px 60px rgba(15, 23, 42, 0.08);
            --usa-shadow-strong: 0 24px 70px rgba(15, 23, 42, 0.18);
            --usa-radius: 22px;
            --usa-speed: 0.28s;
            --usa-curve: cubic-bezier(.2,.8,.2,1);
        }

        html[data-usa-theme="dark"] {
            --usa-bg: #ffffff;
            --usa-bg-soft: #f8fafc;
            --usa-card: #ffffff;
            --usa-text: #111827;
            --usa-muted: #6b7280;
            --usa-border: #e5e7eb;
            --usa-active: #2563eb;
            --usa-active-soft: rgba(37, 99, 235, 0.10);
            --usa-shadow: 0 22px 60px rgba(15, 23, 42, 0.08);
            --usa-shadow-strong: 0 24px 70px rgba(15, 23, 42, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #ffffff !important;
            color: var(--usa-text);
            overflow-x: hidden;
        }

        body.usa-mobile-lock {
            overflow: hidden !important;
            height: 100vh;
        }

        a {
            text-decoration: none !important;
        }

        .wrapper {
            background: #ffffff !important;
        }

        .main-sidebar.usa-modern-sidebar {
            position: fixed !important;
            top: 28px !important;
            left: 28px !important;
            bottom: 28px !important;
            width: var(--usa-sidebar-open) !important;
            height: auto !important;
            min-height: auto !important;
            background: var(--usa-card) !important;
            border: 1px solid var(--usa-border) !important;
            border-radius: var(--usa-radius) !important;
            box-shadow: var(--usa-shadow) !important;
            overflow: visible !important;
            z-index: 1040 !important;
            transition:
                width var(--usa-speed) var(--usa-curve),
                transform var(--usa-speed) var(--usa-curve),
                background var(--usa-speed) ease,
                border-color var(--usa-speed) ease !important;
        }

        body.usa-sidebar-collapsed .main-sidebar.usa-modern-sidebar {
            width: var(--usa-sidebar-close) !important;
        }

        .usa-sidebar-inner {
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 22px 16px;
            overflow: hidden;
        }

        .usa-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 48px;
            margin-bottom: 34px;
            padding: 0 6px;
            flex-shrink: 0;
        }

        .usa-brand-logo {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--usa-active), var(--usa-purple));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            box-shadow: 0 12px 26px rgba(37, 99, 235, 0.25);
        }

        .usa-brand-info {
            min-width: 0;
            white-space: nowrap;
            transition:
                opacity var(--usa-speed) ease,
                transform var(--usa-speed) var(--usa-curve),
                width var(--usa-speed) var(--usa-curve);
        }

        .usa-brand-info strong {
            display: block;
            color: var(--usa-text);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.2;
        }

        .usa-brand-info span {
            display: block;
            margin-top: 4px;
            color: var(--usa-muted);
            font-size: 12px;
            font-weight: 500;
        }

        .usa-collapse-btn {
            margin-left: auto;
            width: 34px;
            height: 34px;
            min-width: 34px;
            border: 0;
            outline: 0;
            background: var(--usa-bg-soft);
            color: var(--usa-muted);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .usa-collapse-btn:hover {
            background: var(--usa-active-soft);
            color: var(--usa-active);
        }

        body.usa-sidebar-collapsed .usa-brand-info,
        body.usa-sidebar-collapsed .usa-collapse-btn {
            opacity: 0;
            width: 0;
            transform: translateX(-8px);
            pointer-events: none;
            overflow: hidden;
        }

        .usa-nav-wrap {
            flex: 1;
            overflow-y: auto;
            overflow-x: visible;
            padding-right: 2px;
            -webkit-overflow-scrolling: touch;
        }

        .usa-nav-wrap::-webkit-scrollbar {
            width: 4px;
        }

        .usa-nav-wrap::-webkit-scrollbar-thumb {
            background: rgba(120, 120, 120, 0.22);
            border-radius: 20px;
        }

        .usa-nav-list {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .usa-nav-divider {
            height: 1px;
            background: var(--usa-border);
            margin: 24px 12px;
            transition: margin var(--usa-speed) var(--usa-curve);
        }

        body.usa-sidebar-collapsed .usa-nav-divider {
            margin: 24px 10px;
        }

        .usa-nav-item {
            position: relative;
            margin: 7px 0;
        }

        .usa-nav-link {
            position: relative;
            min-height: 46px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 0 14px;
            border-radius: 15px;
            color: var(--usa-text) !important;
            font-size: 14px;
            font-weight: 700;
            transition:
                color 0.18s ease,
                background 0.18s ease,
                transform 0.18s ease;
        }

        .usa-nav-link i {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 16px;
            color: var(--usa-text);
            opacity: 0.82;
            transition: 0.18s ease;
        }

        .usa-nav-link span.usa-nav-text {
            white-space: nowrap;
            transition:
                opacity var(--usa-speed) ease,
                transform var(--usa-speed) var(--usa-curve);
        }

        .usa-nav-link:hover {
            background: var(--usa-bg-soft);
            color: var(--usa-active) !important;
            transform: translateX(2px);
        }

        .usa-nav-link:hover i {
            color: var(--usa-active);
            opacity: 1;
        }

        .usa-nav-link.active {
            color: var(--usa-active) !important;
            background: var(--usa-active-soft);
        }

        .usa-nav-link.active i {
            color: var(--usa-active);
            opacity: 1;
        }

        .usa-active-line {
            position: absolute;
            left: -16px;
            top: 9px;
            bottom: 9px;
            width: 4px;
            border-radius: 999px;
            background: var(--usa-active);
            opacity: 0;
            transition: 0.18s ease;
        }

        .usa-nav-link.active .usa-active-line {
            opacity: 1;
        }

        body.usa-sidebar-collapsed .usa-nav-link {
            justify-content: center;
            padding: 0;
            gap: 0;
        }

        body.usa-sidebar-collapsed .usa-nav-link .usa-nav-text {
            position: absolute;
            left: 62px;
            min-width: 132px;
            height: 44px;
            padding: 0 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            background: var(--usa-card);
            color: var(--usa-text);
            box-shadow: var(--usa-shadow);
            opacity: 0;
            transform: translateX(-8px);
            pointer-events: none;
            z-index: 20;
        }

        body.usa-sidebar-collapsed .usa-nav-link:hover .usa-nav-text,
        body.usa-sidebar-collapsed .usa-nav-link.active .usa-nav-text {
            opacity: 1;
            transform: translateX(0);
        }

        body.usa-sidebar-collapsed .usa-nav-link.active .usa-nav-text {
            color: var(--usa-active);
        }

        .usa-badge {
            margin-left: auto;
            width: 20px;
            height: 20px;
            min-width: 20px;
            border-radius: 50%;
            background: var(--usa-green);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        body.usa-sidebar-collapsed .usa-badge {
            position: absolute;
            right: 13px;
            top: 6px;
            width: 8px;
            height: 8px;
            min-width: 8px;
            font-size: 0;
        }

        .usa-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 6px 0;
            min-height: 60px;
            flex-shrink: 0;
        }

        .usa-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 16px;
            overflow: hidden;
            background: #eef2f7;
            border: 2px solid var(--usa-border);
        }

        .usa-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .usa-profile-info {
            min-width: 0;
            flex: 1;
            transition:
                opacity var(--usa-speed) ease,
                transform var(--usa-speed) var(--usa-curve),
                width var(--usa-speed) var(--usa-curve);
        }

        .usa-profile-info strong {
            display: block;
            color: var(--usa-text);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.2;
        }

        .usa-profile-info span {
            display: block;
            color: var(--usa-muted);
            font-size: 11.5px;
            margin-top: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .usa-profile-btn {
            width: 32px;
            height: 32px;
            border: 0;
            outline: 0;
            background: var(--usa-bg-soft);
            color: var(--usa-muted);
            border-radius: 12px;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .usa-profile-btn:hover {
            background: var(--usa-active-soft);
            color: var(--usa-active);
        }

        body.usa-sidebar-collapsed .usa-profile-info,
        body.usa-sidebar-collapsed .usa-profile-btn {
            opacity: 0;
            width: 0;
            transform: translateX(-8px);
            pointer-events: none;
            overflow: hidden;
        }

        .main-header.usa-modern-header {
            margin-left: calc(var(--usa-sidebar-open) + 56px) !important;
            margin-right: 28px !important;
            margin-top: 28px !important;
            height: auto !important;
            min-height: 74px !important;
            padding: 0 !important;
            border: 0 !important;
            background: transparent !important;
            transition:
                margin-left var(--usa-speed) var(--usa-curve),
                margin-right var(--usa-speed) var(--usa-curve) !important;
            z-index: 1030;
        }

        body.usa-sidebar-collapsed .main-header.usa-modern-header {
            margin-left: calc(var(--usa-sidebar-close) + 56px) !important;
        }

        .usa-topbar {
            width: 100%;
            min-height: 74px;
            background: rgba(255,255,255,0.86);
            border: 1px solid rgba(229,231,235,0.9);
            border-radius: 24px;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 16px 42px rgba(15, 23, 42, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            gap: 12px;
        }

        .usa-page-title {
            min-width: 0;
        }

        .usa-page-title h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: var(--usa-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .usa-page-title small {
            color: var(--usa-muted);
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .usa-top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .usa-top-btn {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 15px;
            border: 1px solid var(--usa-border);
            background: var(--usa-card);
            color: var(--usa-text);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .usa-top-btn:hover {
            transform: translateY(-1px);
            background: var(--usa-active-soft);
            color: var(--usa-active);
            border-color: transparent;
        }

        .usa-top-btn.usa-logout:hover {
            color: #ffffff;
            background: var(--usa-danger);
        }

        .usa-mobile-menu {
            display: none;
        }

        .content-wrapper {
            background: #ffffff !important;
            margin-left: calc(var(--usa-sidebar-open) + 56px) !important;
            padding: 8px 28px 28px 0 !important;
            transition:
                margin-left var(--usa-speed) var(--usa-curve),
                padding var(--usa-speed) var(--usa-curve) !important;
            min-height: auto !important;
        }

        body.usa-sidebar-collapsed .content-wrapper {
            margin-left: calc(var(--usa-sidebar-close) + 56px) !important;
        }

        .main-footer {
            background: #ffffff !important;
            margin-left: calc(var(--usa-sidebar-open) + 56px) !important;
            transition: margin-left var(--usa-speed) var(--usa-curve) !important;
        }

        body.usa-sidebar-collapsed .main-footer {
            margin-left: calc(var(--usa-sidebar-close) + 56px) !important;
        }

        .sidebar-overlay {
            display: none;
        }

        .usa-mobile-bottom-nav,
        .usa-mobile-fab-menu,
        .usa-mobile-fab-overlay {
            display: none;
        }

        @media (max-width: 991.98px) {
            body {
                overflow-x: hidden !important;
                padding-bottom: 98px;
                background:
                    radial-gradient(circle at top left, rgba(37, 99, 235, 0.06), transparent 34%),
                    radial-gradient(circle at top right, rgba(124, 58, 237, 0.05), transparent 30%),
                    #ffffff !important;
            }

            .wrapper {
                background: #ffffff !important;
            }

            .main-sidebar.usa-modern-sidebar {
                display: none !important;
            }

            .sidebar-overlay {
                display: none !important;
            }

            .main-header.usa-modern-header,
            body.usa-sidebar-collapsed .main-header.usa-modern-header {
                margin: 12px 12px 0 12px !important;
                min-height: 66px !important;
                width: auto !important;
                position: relative !important;
                z-index: 1030 !important;
            }

            .usa-topbar {
                min-height: 66px;
                border-radius: 22px;
                padding: 12px;
                gap: 10px;
                background: rgba(255, 255, 255, 0.92);
                border: 1px solid rgba(229, 231, 235, 0.95);
                box-shadow: 0 12px 34px rgba(15, 23, 42, 0.06);
            }

            .usa-mobile-menu {
                display: none !important;
            }

            .usa-page-title h4 {
                font-size: 17px;
                max-width: calc(100vw - 140px);
            }

            .usa-page-title small {
                display: none;
            }

            .usa-top-actions {
                gap: 8px;
            }

            .usa-top-btn {
                width: 40px;
                height: 40px;
                min-width: 40px;
                border-radius: 15px;
            }

            .content-wrapper,
            body.usa-sidebar-collapsed .content-wrapper {
                margin-left: 0 !important;
                background: #ffffff !important;
                padding: 6px 12px 116px 12px !important;
                min-height: auto !important;
                width: 100% !important;
            }

            .main-footer,
            body.usa-sidebar-collapsed .main-footer {
                margin-left: 0 !important;
                padding-bottom: 96px;
                background: #ffffff !important;
            }

            .usa-mobile-fab-overlay {
                position: fixed;
                inset: 0;
                background:
                    radial-gradient(circle at 50% 72%, rgba(37, 99, 235, 0.18), transparent 24%),
                    radial-gradient(circle at 50% 86%, rgba(124, 58, 237, 0.16), transparent 20%),
                    rgba(255, 255, 255, 0.74);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                z-index: 1997;
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: 0.25s ease;
            }

            body.usa-fab-open .usa-mobile-fab-overlay {
                display: block;
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            .usa-mobile-bottom-nav {
                position: fixed;
                left: 12px;
                right: 12px;
                bottom: 12px;
                height: 76px;
                background: rgba(255,255,255,0.97);
                border: 1px solid rgba(229, 231, 235, 0.95);
                border-radius: 28px;
                box-shadow: 0 18px 48px rgba(15, 23, 42, 0.15);
                backdrop-filter: blur(22px);
                -webkit-backdrop-filter: blur(22px);
                display: grid;
                grid-template-columns: 1fr 1fr 82px 1fr 1fr;
                align-items: center;
                z-index: 2000;
                padding: 0 8px;
            }

            .usa-mobile-nav-item {
                height: 60px;
                border-radius: 20px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                color: var(--usa-muted);
                font-size: 10.5px;
                font-weight: 800;
                letter-spacing: -0.2px;
                transition: 0.18s ease;
            }

            .usa-mobile-nav-item i {
                font-size: 18px;
            }

            .usa-mobile-nav-item.active,
            .usa-mobile-nav-item:hover {
                color: var(--usa-active);
                background: var(--usa-active-soft);
            }

            .usa-mobile-fab-slot {
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }

            .usa-mobile-fab-slot::before {
                content: "";
                position: absolute;
                width: 78px;
                height: 78px;
                border-radius: 28px;
                background: #ffffff;
                top: -38px;
                left: 50%;
                transform: translateX(-50%);
                box-shadow: 0 16px 34px rgba(15, 23, 42, 0.08);
                z-index: -1;
            }

            .usa-mobile-fab-btn {
                position: relative;
                width: 68px;
                height: 68px;
                margin: -36px auto 0;
                border: 0;
                border-radius: 24px;
                background:
                    radial-gradient(circle at 28% 22%, rgba(255,255,255,0.55), transparent 24%),
                    linear-gradient(145deg, #2563eb 0%, #4f46e5 45%, #7c3aed 100%);
                color: #ffffff;
                box-shadow:
                    0 20px 44px rgba(37, 99, 235, 0.38),
                    inset 0 1px 0 rgba(255,255,255,0.25);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 23px;
                cursor: pointer;
                transition:
                    transform 0.28s var(--usa-curve),
                    box-shadow 0.28s ease,
                    border-radius 0.28s var(--usa-curve);
                isolation: isolate;
            }

            .usa-mobile-fab-btn::before {
                content: "";
                position: absolute;
                inset: -8px;
                border-radius: 30px;
                background: linear-gradient(135deg, rgba(37,99,235,0.22), rgba(124,58,237,0.22));
                z-index: -1;
                opacity: 0.95;
                animation: usaFabPulse 1.9s ease-in-out infinite;
            }

            .usa-mobile-fab-btn::after {
                content: "";
                position: absolute;
                inset: 7px;
                border-radius: 18px;
                border: 1px solid rgba(255,255,255,0.18);
                pointer-events: none;
            }

            .usa-mobile-fab-btn i {
                transition: transform 0.28s var(--usa-curve);
            }

            body.usa-fab-open .usa-mobile-fab-btn {
                transform: rotate(45deg) scale(1.06);
                border-radius: 50%;
                box-shadow:
                    0 24px 56px rgba(124, 58, 237, 0.40),
                    inset 0 1px 0 rgba(255,255,255,0.25);
            }

            body.usa-fab-open .usa-mobile-fab-btn::before {
                animation: none;
                opacity: 0.72;
            }

            @keyframes usaFabPulse {
                0% {
                    transform: scale(0.96);
                    opacity: 0.70;
                }
                50% {
                    transform: scale(1.08);
                    opacity: 0.95;
                }
                100% {
                    transform: scale(0.96);
                    opacity: 0.70;
                }
            }

            .usa-mobile-fab-menu {
                position: fixed;
                left: 50%;
                bottom: 108px;
                transform: translateX(-50%);
                width: min(380px, calc(100vw - 24px));
                z-index: 1999;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                pointer-events: none;
            }

            .usa-mobile-fab-link {
                min-height: 112px;
                border-radius: 30px;
                background:
                    radial-gradient(circle at 88% 12%, rgba(37,99,235,0.08), transparent 25%),
                    linear-gradient(180deg, rgba(255,255,255,0.99), rgba(248,250,252,0.99));
                color: var(--usa-text);
                box-shadow: 0 22px 50px rgba(15, 23, 42, 0.15);
                border: 1px solid rgba(229,231,235,0.92);
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                justify-content: space-between;
                gap: 12px;
                padding: 16px;
                font-size: 14px;
                font-weight: 800;
                opacity: 0;
                transform: translateY(26px) scale(0.92);
                transition:
                    opacity 0.22s ease,
                    transform 0.34s var(--usa-curve),
                    box-shadow 0.20s ease,
                    border-color 0.20s ease;
                overflow: hidden;
                position: relative;
            }

            .usa-mobile-fab-link::after {
                content: "";
                position: absolute;
                right: -38px;
                top: -38px;
                width: 96px;
                height: 96px;
                border-radius: 50%;
                background: rgba(37, 99, 235, 0.08);
            }

            .usa-mobile-fab-link::before {
                content: "";
                position: absolute;
                left: 0;
                bottom: 0;
                width: 100%;
                height: 4px;
                background: linear-gradient(90deg, var(--usa-active), var(--usa-purple));
                opacity: 0;
                transition: 0.2s ease;
            }

            .usa-mobile-fab-link i {
                width: 44px;
                height: 44px;
                border-radius: 18px;
                background: linear-gradient(135deg, rgba(37,99,235,0.12), rgba(124,58,237,0.12));
                color: var(--usa-active);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                position: relative;
                z-index: 2;
                box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
            }

            .usa-mobile-fab-link span {
                position: relative;
                z-index: 2;
                color: var(--usa-text);
                line-height: 1.2;
            }

            .usa-mobile-fab-link small {
                display: block;
                margin-top: 4px;
                color: var(--usa-muted);
                font-size: 11px;
                font-weight: 700;
                line-height: 1.3;
            }

            .usa-mobile-fab-link:hover {
                transform: translateY(-2px) scale(1);
                border-color: rgba(37, 99, 235, 0.30);
                box-shadow: 0 26px 60px rgba(37, 99, 235, 0.18);
            }

            .usa-mobile-fab-link:hover::before {
                opacity: 1;
            }

            body.usa-fab-open .usa-mobile-fab-menu {
                pointer-events: auto;
            }

            body.usa-fab-open .usa-mobile-fab-link {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            body.usa-fab-open .usa-mobile-fab-link:nth-child(1) { transition-delay: 0.03s; }
            body.usa-fab-open .usa-mobile-fab-link:nth-child(2) { transition-delay: 0.07s; }
            body.usa-fab-open .usa-mobile-fab-link:nth-child(3) { transition-delay: 0.11s; }
            body.usa-fab-open .usa-mobile-fab-link:nth-child(4) { transition-delay: 0.15s; }
            body.usa-fab-open .usa-mobile-fab-link:nth-child(5) { transition-delay: 0.19s; }
            body.usa-fab-open .usa-mobile-fab-link:nth-child(6) { transition-delay: 0.23s; }
        }

        @media (max-width: 575.98px) {
            .main-header.usa-modern-header,
            body.usa-sidebar-collapsed .main-header.usa-modern-header {
                margin: 10px 10px 0 10px !important;
            }

            .usa-topbar {
                min-height: 62px;
                padding: 10px;
                border-radius: 20px;
            }

            .usa-page-title h4 {
                font-size: 15.5px;
                max-width: calc(100vw - 132px);
            }

            .usa-top-btn {
                width: 38px;
                height: 38px;
                min-width: 38px;
                border-radius: 14px;
            }

            .content-wrapper,
            body.usa-sidebar-collapsed .content-wrapper {
                padding: 6px 10px 116px 10px !important;
            }

            .usa-mobile-bottom-nav {
                left: 10px;
                right: 10px;
                bottom: 10px;
                height: 74px;
                border-radius: 26px;
            }

            .usa-mobile-nav-item {
                font-size: 10px;
            }

            .usa-mobile-nav-item i {
                font-size: 17px;
            }

            .usa-mobile-fab-slot::before {
                width: 76px;
                height: 76px;
                border-radius: 28px;
                top: -37px;
            }

            .usa-mobile-fab-btn {
                width: 66px;
                height: 66px;
                border-radius: 24px;
            }

            .usa-mobile-fab-menu {
                bottom: 102px;
                width: calc(100vw - 22px);
                gap: 10px;
            }

            .usa-mobile-fab-link {
                min-height: 102px;
                border-radius: 26px;
                padding: 14px;
            }

            .usa-mobile-fab-link i {
                width: 41px;
                height: 41px;
                border-radius: 17px;
            }
        }

        @media (max-width: 430px) {
            .usa-mobile-fab-menu {
                grid-template-columns: 1fr 1fr;
            }

            .usa-mobile-fab-link {
                min-height: 98px;
            }

            .usa-mobile-fab-link span {
                font-size: 13px;
            }

            .usa-mobile-fab-link small {
                font-size: 10.2px;
            }
        }

        @media (max-width: 390px) {
            .usa-page-title h4 {
                max-width: calc(100vw - 124px);
                font-size: 14.5px;
            }

            .usa-top-actions {
                gap: 6px;
            }

            .usa-top-btn {
                width: 36px;
                height: 36px;
                min-width: 36px;
            }

            .usa-mobile-nav-item span {
                display: none;
            }

            .usa-mobile-nav-item i {
                font-size: 19px;
            }

            .usa-mobile-fab-menu {
                grid-template-columns: 1fr;
                width: calc(100vw - 28px);
                bottom: 100px;
            }

            .usa-mobile-fab-link {
                min-height: 70px;
                border-radius: 23px;
                flex-direction: row;
                align-items: center;
                justify-content: flex-start;
            }

            .usa-mobile-fab-link small {
                display: none;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">

<div class="sidebar-overlay" id="usaSidebarOverlay"></div>

<div class="usa-mobile-fab-overlay" id="usaFabOverlay"></div>

<div class="wrapper">

    <nav class="main-header navbar usa-modern-header">
        <div class="usa-topbar">

            <div class="d-flex align-items-center" style="gap: 12px; min-width: 0;">
                <button type="button" class="usa-top-btn usa-mobile-menu" id="usaOpenMenu" title="Open Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="usa-page-title">
                    <h4>Dashboard</h4>
                    <small>Welcome back, system administrator</small>
                </div>
            </div>

            <div class="usa-top-actions">
                <button type="button" class="usa-top-btn" id="usaThemeSwitcher" title="Light / Dark">
                    <i class="fa-solid fa-moon" id="usaThemeIcon"></i>
                </button>

                <a href="?logout" class="usa-top-btn usa-logout" title="Logout">
                    <i class="fa-solid fa-power-off"></i>
                </a>
            </div>

        </div>
    </nav>

    <aside class="main-sidebar usa-modern-sidebar">
        <div class="usa-sidebar-inner">

            <div class="usa-brand">
                <div class="usa-brand-logo">
                    <i class="fa-regular fa-star"></i>
                </div>

                <div class="usa-brand-info">
                    <strong>USA IEA</strong>
                    <span>Official Management</span>
                </div>

                <button type="button" class="usa-collapse-btn" id="usaCollapseSidebar" title="Collapse / Expand Menu">
                    <i class="fa-solid fa-chevron-left" id="usaCollapseIcon"></i>
                </button>
            </div>

            <div class="usa-nav-wrap">
                <ul class="usa-nav-list">

                    <li class="usa-nav-item">
                        <a href="dashboard_home.php" class="usa-nav-link <?= $current_page=='dashboard_home.php'?'active':'' ?>">
                            <span class="usa-active-line"></span>
                            <i class="fa-solid fa-table-cells-large"></i>
                            <span class="usa-nav-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="usa-nav-item">
                        <a href="certificates.php" class="usa-nav-link <?= $current_page=='certificates.php'?'active':'' ?>">
                            <span class="usa-active-line"></span>
                            <i class="fa-regular fa-square-check"></i>
                            <span class="usa-nav-text">Certificates</span>
                        </a>
                    </li>

                    <li class="usa-nav-item">
                        <a href="instructors.php" class="usa-nav-link <?= $current_page=='instructors.php'?'active':'' ?>">
                            <span class="usa-active-line"></span>
                            <i class="fa-solid fa-user-tie"></i>
                            <span class="usa-nav-text">Instructors</span>
                        </a>
                    </li>

                    <li class="usa-nav-item">
                        <a href="blog.php" class="usa-nav-link <?= $current_page=='blog.php'?'active':'' ?>">
                            <span class="usa-active-line"></span>
                            <i class="fa-regular fa-newspaper"></i>
                            <span class="usa-nav-text">Blogs</span>
                        </a>
                    </li>

                    <li class="usa-nav-item">
                        <a href="alumni.php" class="usa-nav-link <?= $current_page=='alumni.php'?'active':'' ?>">
                            <span class="usa-active-line"></span>
                            <i class="fa-solid fa-users"></i>
                            <span class="usa-nav-text">Alumni</span>
                        </a>
                    </li>

                    <div class="usa-nav-divider"></div>

                    <li class="usa-nav-item">
                        <a href="contact_admin.php" class="usa-nav-link <?= $current_page=='contact_admin.php'?'active':'' ?>">
                            <span class="usa-active-line"></span>
                            <i class="fa-regular fa-bell"></i>
                            <span class="usa-nav-text">Messages</span>
                            <b class="usa-badge">5</b>
                        </a>
                    </li>

                    <li class="usa-nav-item">
                        <a href="users.php" class="usa-nav-link <?= $current_page=='users.php'?'active':'' ?>">
                            <span class="usa-active-line"></span>
                            <i class="fa-regular fa-user"></i>
                            <span class="usa-nav-text">Admins</span>
                        </a>
                    </li>

                    <li class="usa-nav-item">
                        <a href="#" class="usa-nav-link">
                            <span class="usa-active-line"></span>
                            <i class="fa-regular fa-circle-question"></i>
                            <span class="usa-nav-text">Help</span>
                        </a>
                    </li>

                </ul>
            </div>

            <div class="usa-profile">
                <div class="usa-avatar">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=eef2f7&color=2563eb&bold=true" alt="Admin">
                </div>

                <div class="usa-profile-info">
                    <strong>Administrator</strong>
                    <span>admin@usaiea.org</span>
                </div>

                <button type="button" class="usa-profile-btn" title="Settings">
                    <i class="fa-solid fa-gear"></i>
                </button>
            </div>

        </div>
    </aside>

</div>

<div class="usa-mobile-fab-menu">
    <a href="certificates.php" class="usa-mobile-fab-link">
        <i class="fa-regular fa-square-check"></i>
        <span>
            Certificates
            <small>Manage certificate registry</small>
        </span>
    </a>

    <a href="instructors.php" class="usa-mobile-fab-link">
        <i class="fa-solid fa-user-tie"></i>
        <span>
            Instructors
            <small>Manage instructor profiles</small>
        </span>
    </a>

    <a href="blog.php" class="usa-mobile-fab-link">
        <i class="fa-regular fa-newspaper"></i>
        <span>
            Blogs
            <small>Manage articles and news</small>
        </span>
    </a>

    <a href="email-send.php" class="usa-mobile-fab-link">
        <i class="fa-solid fa-users"></i>
        <span>
            Email send
            <small>Manage email send</small>
        </span>
    </a>

    <a href="contact_admin.php" class="usa-mobile-fab-link">
        <i class="fa-regular fa-bell"></i>
        <span>
            Messages
            <small>View contact requests</small>
        </span>
    </a>

    <a href="users.php" class="usa-mobile-fab-link">
        <i class="fa-regular fa-user"></i>
        <span>
            Admins
            <small>Manage system users</small>
        </span>
    </a>
</div>

<nav class="usa-mobile-bottom-nav">
    <a href="dashboard_home.php" class="usa-mobile-nav-item <?= $current_page=='dashboard_home.php'?'active':'' ?>">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
    </a>

    <a href="contact_admin.php" class="usa-mobile-nav-item <?= $current_page=='contact_admin.php'?'active':'' ?>">
        <i class="fa-regular fa-bell"></i>
        <span>Messages</span>
    </a>

    <div class="usa-mobile-fab-slot">
        <button type="button" class="usa-mobile-fab-btn" id="usaFabBtn" aria-label="Open quick menu">
            <i class="fa-solid fa-plus"></i>
        </button>
    </div>

    <a href="users.php" class="usa-mobile-nav-item <?= $current_page=='users.php'?'active':'' ?>">
        <i class="fa-regular fa-user"></i>
        <span>Admins</span>
    </a>

    <a href="?logout" class="usa-mobile-nav-item">
        <i class="fa-solid fa-power-off"></i>
        <span>Logout</span>
    </a>
</nav>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    (function () {
        const body = document.body;
        const html = document.documentElement;

        const collapseBtn = document.getElementById('usaCollapseSidebar');
        const collapseIcon = document.getElementById('usaCollapseIcon');

        const themeBtn = document.getElementById('usaThemeSwitcher');
        const themeIcon = document.getElementById('usaThemeIcon');

        const fabBtn = document.getElementById('usaFabBtn');
        const fabOverlay = document.getElementById('usaFabOverlay');

        function isMobile() {
            return window.innerWidth <= 991.98;
        }

        function closeFabMenu() {
            body.classList.remove('usa-fab-open');
            body.classList.remove('usa-mobile-lock');
        }

        function toggleFabMenu() {
            body.classList.toggle('usa-fab-open');

            if (body.classList.contains('usa-fab-open')) {
                body.classList.add('usa-mobile-lock');
            } else {
                body.classList.remove('usa-mobile-lock');
            }
        }

        function setTheme(theme) {
            html.setAttribute('data-usa-theme', theme);
            localStorage.setItem('usa_admin_theme', theme);

            if (themeIcon) {
                themeIcon.className = theme === 'dark'
                    ? 'fa-solid fa-sun'
                    : 'fa-solid fa-moon';
            }
        }

        function setSidebarCollapsed(status) {
            if (isMobile()) {
                body.classList.remove('usa-sidebar-collapsed');

                if (collapseIcon) {
                    collapseIcon.className = 'fa-solid fa-chevron-left';
                }

                return;
            }

            if (status) {
                body.classList.add('usa-sidebar-collapsed');
                localStorage.setItem('usa_sidebar_collapsed', '1');

                if (collapseIcon) {
                    collapseIcon.className = 'fa-solid fa-chevron-right';
                }
            } else {
                body.classList.remove('usa-sidebar-collapsed');
                localStorage.setItem('usa_sidebar_collapsed', '0');

                if (collapseIcon) {
                    collapseIcon.className = 'fa-solid fa-chevron-left';
                }
            }
        }

        if (collapseBtn) {
            collapseBtn.addEventListener('click', function () {
                setSidebarCollapsed(!body.classList.contains('usa-sidebar-collapsed'));
            });
        }

        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                const current = html.getAttribute('data-usa-theme') || 'light';
                setTheme(current === 'dark' ? 'light' : 'dark');
            });
        }

        if (fabBtn) {
            fabBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                toggleFabMenu();
            });
        }

        if (fabOverlay) {
            fabOverlay.addEventListener('click', function () {
                closeFabMenu();
            });
        }

        document.querySelectorAll('.usa-mobile-fab-link, .usa-mobile-nav-item').forEach(function (link) {
            link.addEventListener('click', function () {
                closeFabMenu();
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeFabMenu();
            }
        });

        window.addEventListener('resize', function () {
            if (isMobile()) {
                body.classList.remove('usa-sidebar-collapsed');
            } else {
                closeFabMenu();
                const savedSidebar = localStorage.getItem('usa_sidebar_collapsed');
                setSidebarCollapsed(savedSidebar === '1');
            }
        });

        const savedTheme = localStorage.getItem('usa_admin_theme') || 'light';
        setTheme(savedTheme);

        const savedSidebar = localStorage.getItem('usa_sidebar_collapsed');
        setSidebarCollapsed(savedSidebar === '1');
    })();
</script>

</body>
</html>