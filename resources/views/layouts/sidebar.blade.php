<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="/dashboard" class="brand-link text-center">

        <span class="brand-text font-weight-bold">
            HMPSSI
        </span>

    </a>

    <div class="sidebar pt-3">

        <nav>

            <ul class="nav nav-pills nav-sidebar flex-column">

                {{-- DASHBOARD --}}
                <li class="nav-item">

                    <a href="/dashboard"
                       class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">

                        <i class="nav-icon fas fa-home"></i>

                        <p>Dashboard</p>

                    </a>

                </li>


                {{-- USER MANAGEMENT --}}
                <li class="nav-header">
                    PENGELOLAAN USER
                </li>

@can('index users')

<li class="nav-item">

    <a href="{{ route('users.index') }}"
       class="nav-link {{ request()->is('users*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-users"></i>

        <p>Data User</p>

    </a>

</li>

@endcan

@can('index roles')

<li class="nav-item">

    <a href="{{ route('roles.index') }}"
       class="nav-link {{ request()->is('roles*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-user-shield"></i>

        <p>Role</p>

    </a>

</li>

@endcan

                {{-- PERMISSION --}}
@can('index permissions')

<li class="nav-item">

    <a href="{{ route('permissions.index') }}"
       class="nav-link {{ request()->is('permissions*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-key"></i>

        <p>Permission Access</p>

    </a>

</li>

@endcan


                {{-- SURAT --}}
                <li class="nav-header">
                    MANAJEMEN SURAT
                </li>

                @can('index surat masuk')

<li class="nav-item">

    <a href="{{ route('surat-masuk.index') }}"
       class="nav-link {{ request()->is('surat-masuk*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-envelope"></i>

        <p>Surat Masuk</p>

    </a>

</li>

@endcan

@can('index surat keluar')

<li class="nav-item">

    <a href="{{ route('surat-keluar.index') }}"
       class="nav-link {{ request()->is('surat-keluar*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-paper-plane"></i>

        <p>Surat Keluar</p>

    </a>

</li>

@endcan

                @can('index arsip')

<li class="nav-item">

    <a href="{{ route('arsip.index') }}"
       class="nav-link {{ request()->is('arsip*') ? 'active' : '' }}">

        <i class="nav-icon fas fa-folder"></i>

        <p>Arsip</p>

    </a>

</li>

@endcan

            </ul>

        </nav>

    </div>

</aside>