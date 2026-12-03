<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Quản lý hồ sơ')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #F7FAFF;
            color: #334155;
        }

        /* SIDEBAR */
        .sidebar {
            width: 270px;
            height: 100vh;
            background: linear-gradient(180deg, #BBD7FA, #A9CCF5);
            color: #31577F;
            position: fixed;
            left: 0;
            top: 0;
            padding: 28px 18px;
            border-radius: 0 25px 25px 0;
            box-shadow: 5px 0 25px rgba(100, 149, 210, .10);
            z-index: 100;

            overflow: hidden;
            padding-bottom: 110px;
        }

        .brand {
            text-align: center;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.6;
            padding: 10px 0 28px;
            border-bottom: 1px solid rgba(255, 255, 255, .55);
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 12px;
            border-radius: 19px;
            background: rgba(255, 255, 255, .65);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 29px;
        }

        /* MENU */
        .menu {
            margin-top: 28px;
            padding-bottom: 100px;
        }

        .menu a {
            display: block;
            color: #31577F;
            text-decoration: none;
            padding: 15px 16px;
            border-radius: 14px;
            margin-bottom: 9px;
            font-size: 16px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255, 255, 255, .75);
            color: #2868AE;
            transform: translateX(3px);
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 270px;
            min-height: 100vh;
            width: calc(100% - 270px);
        }

        .content {
            padding: 32px 28px;
        }

        /* THÔNG TIN TÀI KHOẢN TRONG SIDEBAR */
        .sidebar-user {
            position: absolute;
            bottom: 18px;
            left: 18px;
            width: calc(100% - 36px);
            z-index: 110;
        }

        .sidebar-user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .55);
            cursor: pointer;
            transition: .2s;
        }

        .sidebar-user-info:hover {
            background: rgba(255, 255, 255, .85);
        }

        .sidebar-user .avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .8);
            color: #477FBF;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .user-details {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-user-info strong {
            font-size: 14px;
            color: #31577F;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-info .user-role {
            font-size: 12px;
            color: #58799D;
        }

        .sidebar-user .dropdown-arrow {
            margin-left: auto;
            color: #58799D;
            font-size: 12px;
            flex-shrink: 0;
        }

        /* DROPDOWN ĐĂNG XUẤT */
        .sidebar-user .user-dropdown {
            display: none;
            position: absolute;
            bottom: calc(100% + 8px);
            left: 0;
            width: 100%;
            background: white;
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 5px 20px rgba(65, 105, 180, .15);
            border: 1px solid #EDF2FA;
        }

        .sidebar-user:hover .user-dropdown,
        .sidebar-user:focus-within .user-dropdown {
            display: block;
        }

        .sidebar-user .logout-top {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 9px;
            background: white;
            color: #E05252;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
            transition: .2s;
        }

        .sidebar-user .logout-top:hover {
            background: #FFF1F1;
        }

        /* TIÊU ĐỀ TRANG */
        .page-title {
            font-size: 25px;
            color: #477FBF;
            margin-bottom: 10px;
        }

        .page-description {
            font-size: 16px;
            color: #71829D;
            margin-bottom: 25px;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #E3F0FF, #F2F7FF);
            padding: 32px;
            border-radius: 22px;
            margin-bottom: 30px;
            border: 1px solid #E1EDFC;
        }

        .welcome h2 {
            color: #477FBF;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #71829D;
            font-size: 17px;
            line-height: 1.7;
        }

        /* DASHBOARD */
        .section-title {
            color: #477FBF;
            font-size: 21px;
            margin-bottom: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 27px;
            border-radius: 22px;
            box-shadow: 0 5px 20px rgba(65, 105, 180, .06);
            border: 1px solid #EDF2FA;
            text-align: center;
            transition: .2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 25px rgba(65, 105, 180, .12);
        }

        .card-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            border-radius: 20px;
            background: #EAF3FF;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
        }

        .card h3 {
            color: #477FBF;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .card p {
            color: #8190A8;
            font-size: 15px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 190px;
                padding: 20px 12px;
                padding-bottom: 100px;
            }

            .main {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .sidebar-user {
                left: 12px;
                width: calc(100% - 24px);
            }

            .sidebar-user-info {
                gap: 7px;
                padding: 9px 7px;
            }

            .sidebar-user .avatar {
                width: 34px;
                height: 34px;
                font-size: 16px;
            }

            .sidebar-user-info strong {
                font-size: 12px;
            }

            .sidebar-user-info .user-role {
                font-size: 10px;
            }

            .content {
                padding: 15px;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- SIDEBAR --}}
    @include('partials.sidebar')

    {{-- NỘI DUNG CHÍNH --}}
    <main class="main">
        <section class="content">
            @yield('content')
        </section>
    </main>

    @stack('scripts')

</body>

</html>