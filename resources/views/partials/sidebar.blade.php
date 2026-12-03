
<aside class="sidebar">

    {{-- LOGO --}}
    <div class="brand">
        <div class="brand-icon">📁</div>
        QUẢN LÝ HỒ SƠ
    </div>

    @php
        $roleName = auth()->user()->role?->role_name;
    @endphp

    {{-- MENU CHỨC NĂNG --}}
    <nav class="menu">

        {{-- Trang chủ: cả 3 vai trò --}}
        <a href="{{ route('dashboard') }}"
            class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            🏠 &nbsp; Trang chủ
        </a>

        {{-- Quản lý hồ sơ: cả 3 vai trò --}}
        <a href="{{ route('records.index') }}"
            class="{{ request()->routeIs('records.*') ? 'active' : '' }}">
            📁 &nbsp; Quản lý hồ sơ
        </a>

        {{-- Quản lý tài liệu: cả 3 vai trò --}}
        <a href="{{ route('documents.index') }}"
            class="{{ request()->routeIs('documents.*') ? 'active' : '' }}">
            📄 &nbsp; Quản lý tài liệu
        </a>

        {{-- Danh mục hồ sơ: cả 3 vai trò --}}
        <a href="{{ route('categories.index') }}"
            class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            🗂️ &nbsp; Danh mục hồ sơ
        </a>

        {{-- Lịch sử cập nhật: quản trị viên và quản lý tài liệu --}}
        @if (in_array($roleName, ['administrator', 'archive_manager']))
            <a href="{{ route('activity-logs.index') }}"
                class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                🕒 &nbsp; Lịch sử cập nhật
            </a>
        @endif

        {{-- Quản lý người dùng: chỉ quản trị viên --}}
        @if ($roleName === 'administrator')
            <a href="{{ route('users.index') }}"
                class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                👥 &nbsp; Quản lý người dùng
            </a>
        @endif

    </nav>

    {{-- THÔNG TIN TÀI KHOẢN --}}
    <div class="sidebar-user">

        <div class="sidebar-user-info" tabindex="0">

            <div class="avatar">👤</div>

            <div class="user-details">
                <strong>{{ auth()->user()->full_name }}</strong>

                <span class="user-role">
                    @switch($roleName)
                        @case('administrator')
                            Quản trị viên
                            @break

                        @case('archive_manager')
                            Quản lý tài liệu
                            @break

                        @case('data_entry')
                            Nhân viên nhập liệu
                            @break

                        @default
                            {{ $roleName }}
                    @endswitch
                </span>
            </div>

            <span class="dropdown-arrow">▼</span>

        </div>

        {{-- MENU ĐĂNG XUẤT --}}
        <div class="user-dropdown">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-top">
                    ↪ &nbsp; Đăng xuất
                </button>
            </form>
        </div>

    </div>

</aside>
