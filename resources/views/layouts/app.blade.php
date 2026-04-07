<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AT10 - Cửa hàng thực phẩm sạch, hoa quả tươi, thực phẩm hữu cơ">
    <title>@yield('title', 'AT10 - Thực phẩm sạch')</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        /* Full height flex column so footer sticks to bottom */
        html, body {
            height: 100%;
        }
        body {
            font-family: 'Roboto', sans-serif;
            color: #333;
            background: #f8f8f8;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; height: auto; display: block; }

        /* ===== HEADER / NAV ===== */
        .site-header {
            background: #2d2d2d;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            /* stick to top of viewport */
            position: sticky;
            top: 0;
            z-index: 200;
            flex-shrink: 0; /* don't let it shrink */
            box-shadow: 0 2px 12px rgba(0,0,0,.35);
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: 2px;
        }
        .logo i { color: #6abf4b; }
        .main-nav { display: flex; gap: 30px; align-items: center; }
        .main-nav a {
            color: #ccc;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color .25s;
            padding: 4px 0;
            border-bottom: 2px solid transparent;
        }
        .main-nav a:hover,
        .main-nav a.active {
            color: #fff;
            border-bottom-color: #6abf4b;
        }
        .nav-search { color: #ccc; cursor: pointer; transition: color .25s; }
        .nav-search:hover { color: #fff; }

        /* ===== PAGE WRAPPER (grows to fill space) ===== */
        .page-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ===== MAIN CONTAINER ===== */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* ===== MAIN grows to push footer down ===== */
        main {
            flex: 1;
            padding-bottom: 40px;
        }

        /* ===== FOOTER always at bottom ===== */
        .site-footer {
            background: #2d2d2d;
            color: #aaa;
            text-align: center;
            padding: 22px 20px;
            font-size: 13px;
            flex-shrink: 0;
            letter-spacing: .3px;
        }
        .site-footer span { color: #6abf4b; }

        /* ===== SCROLL TOP BTN ===== */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #6abf4b;
            color: #fff;
            border: none;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(106,191,75,.4);
            transition: transform .25s, box-shadow .25s;
            z-index: 150;
        }
        .scroll-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(106,191,75,.5);
        }

        /* ===== SUCCESS FLASH ===== */
        .flash-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 0;
            padding: 13px 20px;
            font-size: 14px;
            text-align: center;
        }

        /* Allow page-specific overrides */
        @yield('extra-css')
    </style>
</head>
<body>

    <!-- HEADER: sticky top -->
    <header class="site-header">
        <div class="logo">
            <i class="fa-solid fa-leaf"></i>
            <span>AT10</span>
        </div>
        <nav class="main-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a>
            <a href="#">Giới thiệu</a>
            <a href="{{ route('foods.index') }}" class="{{ request()->routeIs('foods.*') ? 'active' : '' }}">Sản phẩm</a>
            <a href="{{ route('foods.create') }}">Thêm SP</a>
            <a href="#">Liên hệ</a>
            <a href="#">Hướng dẫn</a>
            <span class="nav-search"><i class="fa-solid fa-magnifying-glass"></i></span>
        </nav>
    </header>

    <!-- wrapper grows, pushes footer down -->
    <div class="page-wrapper">

        <!-- FLASH MESSAGE -->
        @if(session('success'))
            <div class="flash-success">
                <i class="fa-solid fa-circle-check" style="margin-right:6px;color:#28a745;"></i>{{ session('success') }}
            </div>
        @endif

        <!-- PAGE CONTENT -->
        <main>
            @yield('content')
        </main>

        <!-- FOOTER: always at bottom -->
        <footer class="site-footer">
            &copy; {{ date('Y') }} <span>AT10</span>. All rights reserved. Thực phẩm sạch cho sức khỏe của bạn.
        </footer>

    </div>

    <!-- SCROLL TOP -->
    <button class="scroll-top" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Lên đầu trang">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    @yield('scripts')

    <script>
        // Show/hide scroll-top based on scroll position
        const scrollBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', () => {
            scrollBtn.style.opacity = window.scrollY > 300 ? '1' : '0';
            scrollBtn.style.pointerEvents = window.scrollY > 300 ? 'auto' : 'none';
        });
        scrollBtn.style.opacity = '0';
        scrollBtn.style.pointerEvents = 'none';
        scrollBtn.style.transition = 'opacity .3s, transform .25s, box-shadow .25s';
    </script>
</body>
</html>
